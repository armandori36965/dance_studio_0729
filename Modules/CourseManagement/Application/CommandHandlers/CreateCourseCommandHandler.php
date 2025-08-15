<?php

namespace Modules\CourseManagement\Application\CommandHandlers;

use Modules\CourseManagement\Application\Commands\CreateCourseCommand;
use Modules\CourseManagement\Domain\Entities\Course;
use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Modules\CourseManagement\Application\DTOs\CourseDTO;
use Modules\CourseManagement\Domain\ValueObjects\CourseName;
use Modules\Shared\Infrastructure\Bus\EventBus;
use Modules\Shared\Infrastructure\Security\PermissionService;
use Modules\Shared\Application\Exceptions\ApplicationException;
use Modules\CourseManagement\Domain\Events\CourseCreated;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

/**
 * 創建課程 Command Handler
 * 實現完整的 DDD 架構，包含權限檢查、Repository Pattern 和領域事件
 */
class CreateCourseCommandHandler
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository,
        private readonly EventBus $eventBus,
        private readonly PermissionService $permissionService
    ) {}

    /**
     * 處理創建課程命令
     * 
     * @param CreateCourseCommand $command 創建課程命令
     * @return CourseDTO 課程資料傳輸物件
     * @throws ApplicationException 當權限不足或創建失敗時
     */
    public function handle(CreateCourseCommand $command): CourseDTO
    {
        try {
            // 1. 權限檢查
            $this->checkPermissions();

            // 2. 業務邏輯驗證
            $this->validateBusinessRules($command);

            // 3. 創建課程實體
            $courseName = new CourseName($command->name);
            $course = Course::create(
                $courseName,
                $command->description,
                $command->teacherId,
                $command->campusId,
                $command->maxStudents,
                $command->price,
                $command->durationMinutes,
                $command->level
            );

            // 4. 使用 Repository 儲存
            $this->courseRepository->save($course);

            // 5. 分派領域事件
            $this->dispatchDomainEvents($course);

            // 6. 記錄操作日誌
            $this->logOperation($course);

            // 7. 返回 DTO
            return CourseDTO::fromEntity($course);

        } catch (\Exception $e) {
            // 記錄錯誤並重新拋出應用層異常
            Log::error('創建課程失敗', [
                'command' => $command,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw new ApplicationException(
                '課程創建失敗: ' . $e->getMessage(),
                'COURSE_CREATION_FAILED',
                ['command' => $command],
                400
            );
        }
    }

    /**
     * 檢查權限
     * 
     * @throws ApplicationException 當權限不足時
     */
    private function checkPermissions(): void
    {
        if (!$this->permissionService->hasPermission('coursemanagement.create')) {
            throw new ApplicationException(
                '您沒有創建課程的權限',
                'INSUFFICIENT_PERMISSIONS',
                ['required_permission' => 'coursemanagement.create'],
                403
            );
        }
    }

    /**
     * 驗證業務規則
     * 
     * @param CreateCourseCommand $command 創建課程命令
     * @throws ApplicationException 當業務規則驗證失敗時
     */
    private function validateBusinessRules(CreateCourseCommand $command): void
    {
        // 檢查課程名稱是否已存在
        $courseName = new CourseName($command->name);
        if ($this->courseRepository->findByName($courseName)) {
            throw new ApplicationException(
                '課程名稱已存在',
                'COURSE_NAME_EXISTS',
                ['name' => $command->name],
                422
            );
        }

        // 檢查課程容量是否合理
        if ($command->maxStudents <= 0 || $command->maxStudents > 100) {
            throw new ApplicationException(
                '課程容量必須在 1-100 人之間',
                'INVALID_CAPACITY',
                ['max_students' => $command->maxStudents],
                422
            );
        }

        // 檢查課程時長是否合理
        if ($command->durationMinutes <= 0 || $command->durationMinutes > 480) {
            throw new ApplicationException(
                '課程時長必須在 1-480 分鐘之間',
                'INVALID_DURATION',
                ['duration_minutes' => $command->durationMinutes],
                422
            );
        }

        // 檢查課程價格是否合理
        if ($command->price < 0) {
            throw new ApplicationException(
                '課程價格不能為負數',
                'INVALID_PRICE',
                ['price' => $command->price],
                422
            );
        }

        // 檢查課程等級是否有效
        if (!in_array($command->level, ['beginner', 'intermediate', 'advanced'])) {
            throw new ApplicationException(
                '課程等級必須是 beginner、intermediate 或 advanced',
                'INVALID_LEVEL',
                ['level' => $command->level],
                422
            );
        }
    }

    /**
     * 分派領域事件
     * 
     * @param Course $course 課程實體
     */
    private function dispatchDomainEvents(Course $course): void
    {
        // 分派課程實體記錄的所有事件
        $this->eventBus->dispatch($course->getDomainEvents());
    }

    /**
     * 記錄操作日誌
     * 
     * @param Course $course 課程實體
     */
    private function logOperation(Course $course): void
    {
        Log::info('課程創建成功', [
            'course_id' => $course->getId()->toString(),
            'course_name' => $course->getName()->value(),
            'teacher_id' => $course->getTeacherId()->value(),
            'campus_id' => $course->getCampusId()->value(),
            'created_by' => Auth::id(),
            'created_at' => now()->toISOString()
        ]);
    }
}
