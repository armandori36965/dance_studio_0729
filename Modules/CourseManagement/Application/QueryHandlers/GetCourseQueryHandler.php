<?php

namespace Modules\CourseManagement\Application\QueryHandlers;

use Modules\CourseManagement\Application\Queries\GetCourseQuery;
use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Modules\CourseManagement\Application\DTOs\CourseDTO;
use Modules\CourseManagement\Domain\Exceptions\CourseNotFoundException;
use Modules\Shared\Application\Exceptions\ApplicationException;
use Illuminate\Support\Facades\Log;

/**
 * 取得單一課程查詢處理器
 */
class GetCourseQueryHandler
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository
    ) {}

    /**
     * 處理取得單一課程查詢
     * 
     * @param GetCourseQuery $query 查詢物件
     * @return CourseDTO 課程資料傳輸物件
     * @throws ApplicationException 當課程不存在時
     */
    public function handle(GetCourseQuery $query): CourseDTO
    {
        try {
            $course = $this->courseRepository->findById($query->courseId);
            
            if (!$course) {
                throw new CourseNotFoundException($query->courseId);
            }

            return CourseDTO::fromEntity($course);

        } catch (CourseNotFoundException $e) {
            Log::warning('課程不存在', [
                'course_id' => $query->courseId->value(),
                'error' => $e->getMessage()
            ]);
            throw $e;
        } catch (\Exception $e) {
            Log::error('取得課程失敗', [
                'course_id' => $query->courseId->value(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw new ApplicationException(
                '取得課程失敗: ' . $e->getMessage(),
                'COURSE_RETRIEVAL_FAILED',
                ['course_id' => $query->courseId->value()],
                500
            );
        }
    }
}
