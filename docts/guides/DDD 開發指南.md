DDD 開發指南
版本: 1.0日期: 2025-08-13適用範圍: 舞蹈工作室管理系統架構:  DDD 模組化架構
概述
本指南基於領域驅動設計 (Domain-Driven Design, DDD) 原則，為舞蹈工作室管理系統提供開發規範，遵循「黃金之路」架構的核心原則：模組即限界上下文、嚴格四層架構（Domain、Application、Infrastructure、Presentation）、應用層唯一模式 CQRS、強大共享核心（Modules/Shared）、依賴倒置。系統使用 nwidart/laravel-modules v12.0（支援 Laravel 12.0），整合 AdminLTE（v3.2 或最新版）、SweetAlert2（v11.10 或最新版），並實現資安（JWT、RBAC、AES-256 加密）、CQRS 和 Event Sourcing + uft8。
核心概念
1. 領域 (Domain)
舞蹈工作室的核心業務領域包括：

用戶管理 (UserManagement)：學員、教師、管理員、角色、權限。
校區管理 (CampusManagement)：校區、場地、設備。
課程管理 (CourseManagement)：課程、排課、課程模板。
考勤管理 (AttendanceManagement)：出勤記錄、統計分析、補課。
財務管理 (FinancialManagement)：收費、付款、發票、退款。
報表 (Reporting)：跨模組報表生成、排程。
系統管理 (SystemAdministration)：系統設定、備份、審計日誌。

2. 限界上下文 (Bounded Context)
每個模組作為獨立的限界上下文，封裝於 Modules/<ModuleName>，使用 nwidart/laravel-modules 組織：

UserManagement：用戶身份、角色、權限管理。
CampusManagement：校區配置、場地管理。
CourseManagement：課程設計、排課邏輯。
AttendanceManagement：出勤記錄、統計分析。
FinancialManagement：財務處理、收費管理。
Reporting：報表生成、分析。
SystemAdministration：系統配置、監控、備份。

3. 原則

模組即限界上下文：每個模組獨立，自動載入路由（Routes/web.php、Routes/api.php）、視圖（Presentation/Views）和提供者（Providers/<Module>ServiceProvider.php）。
嚴格四層架構：
Domain：純業務邏輯（Entities、ValueObjects、Aggregates、Repositories 介面、Domain Services、Specifications、Events）。
Application：僅使用 CQRS（Commands/Queries + Handlers），移除 Actions、Services 和 Traits。
Infrastructure：技術實現（Eloquent 儲存庫、模型、事件監聽器）。
Presentation：控制器（輕薄，僅分派 Command/Query）、視圖（AdminLTE + SweetAlert2）、請求驗證、API 資源。


CQRS 唯一模式：應用層所有操作通過 Commands（寫入）、Queries（讀取）和 Handlers 驅動。
共享核心：Modules/Shared 提供跨模組基礎設施（CommandBus、QueryBus、EventBus、Security、Cache、Queue、Monitoring、EventSourcing）。
依賴倒置：Domain/Application 定義介面，Infrastructure 提供實現，與 Laravel 解耦。
資安：JWT（Shared/Infrastructure/Security/JwtService）、RBAC（PermissionService）、AES-256 加密（DataEncryptionService）。
前端：AdminLTE 佈局，SweetAlert2 提示。

架構層次
1. 應用層 (Application Layer)
應用層僅使用 CQRS，通過 Commands（寫入操作）、Queries（讀取操作）和對應的 Handlers 處理業務邏輯，無 Actions、Services 或 Traits。所有操作通過 CommandBus 或 QueryBus 分派，驗證邏輯由 CommandHandlers 或 Presentation/Requests 處理。
範例：創建課程
// Modules/CourseManagement/Application/Commands/CreateCourseCommand.php
namespace Modules\CourseManagement\Application\Commands;

use Modules\Shared\Application\Command;
use Modules\CourseManagement\Domain\ValueObjects\CourseName;
use Modules\CourseManagement\Domain\ValueObjects\CourseDescription;
use Modules\Shared\Domain\ValueObjects\TeacherId;
use Modules\Shared\Domain\ValueObjects\CampusId;

class CreateCourseCommand implements Command
{
    public function __construct(
        public readonly CourseName $name,
        public readonly CourseDescription $description,
        public readonly TeacherId $teacherId,
        public readonly CampusId $campusId
    ) {}
}

// Modules/CourseManagement/Application/CommandHandlers/CreateCourseCommandHandler.php
namespace Modules\CourseManagement\Application\CommandHandlers;

use Modules\CourseManagement\Application\Commands\CreateCourseCommand;
use Modules\CourseManagement\Domain\Entities\Course;
use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Modules\CourseManagement\Application\DTOs\CourseDTO;
use Modules\Shared\Infrastructure\Bus\EventBus;

class CreateCourseCommandHandler
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository,
        private readonly EventBus $eventBus
    ) {}

    public function handle(CreateCourseCommand $command): CourseDTO
    {
        $course = Course::create(
            $command->name,
            $command->description,
            $command->teacherId,
            $command->campusId
        );

        $this->courseRepository->save($course);
        $this->eventBus->dispatch($course->recordedEvents());

        return CourseDTO::fromEntity($course);
    }
}

2. 領域層 (Domain Layer)
領域層封裝純粹業務邏輯，包含實體（Entities）、值物件（ValueObjects）、聚合（Aggregates）、儲存庫介面（Repositories）、領域服務（Domain Services）、規格（Specifications）和領域事件（Events）。
範例：課程實體
// Modules/CourseManagement/Domain/Entities/Course.php
namespace Modules\CourseManagement\Domain\Entities;

use Modules\Shared\Domain\AggregateRoot;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\CourseName;
use Modules\CourseManagement\Domain\ValueObjects\CourseDescription;
use Modules\Shared\Domain\ValueObjects\TeacherId;
use Modules\Shared\Domain\ValueObjects\CampusId;
use Modules\CourseManagement\Domain\ValueObjects\CourseStatus;
use Modules\CourseManagement\Domain\ValueObjects\Schedule;
use Modules\CourseManagement\Domain\Events\CourseCreated;
use Modules\CourseManagement\Domain\Events\CourseScheduled;
use Modules\CourseManagement\Domain\Exceptions\CourseCannotBeScheduledException;

class Course extends AggregateRoot
{
    private CourseId $id;
    private CourseName $name;
    private CourseDescription $description;
    private CourseStatus $status;
    private ?Schedule $schedule;
    private TeacherId $teacherId;
    private CampusId $campusId;

    private function __construct(
        CourseId $id,
        CourseName $name,
        CourseDescription $description,
        TeacherId $teacherId,
        CampusId $campusId
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->teacherId = $teacherId;
        $this->campusId = $campusId;
        $this->status = CourseStatus::DRAFT;
        $this->schedule = null;
    }

    public static function create(
        CourseName $name,
        CourseDescription $description,
        TeacherId $teacherId,
        CampusId $campusId
    ): self {
        $course = new self(
            CourseId::generate(),
            $name,
            $description,
            $teacherId,
            $campusId
        );
        $course->recordEvent(new CourseCreated($course->id));
        return $course;
    }

    public function schedule(Schedule $schedule): void
    {
        if (!$this->canBeScheduled()) {
            throw new CourseCannotBeScheduledException($this->id);
        }
        $this->schedule = $schedule;
        $this->status = CourseStatus::SCHEDULED;
        $this->recordEvent(new CourseScheduled($this->id, $schedule));
    }

    private function canBeScheduled(): bool
    {
        return $this->status === CourseStatus::DRAFT;
    }

    public function id(): CourseId
    {
        return $this->id;
    }
}

範例：值物件
// Modules/CourseManagement/Domain/ValueObjects/CourseName.php
namespace Modules\CourseManagement\Domain\ValueObjects;

use Modules\CourseManagement\Domain\Exceptions\InvalidCourseNameException;

class CourseName
{
    private string $value;

    public function __construct(string $value)
    {
        $value = trim($value);
        if (empty($value)) {
            throw new InvalidCourseNameException('課程名稱不能為空');
        }
        if (strlen($value) > 100) {
            throw new InvalidCourseNameException('課程名稱不能超過100個字符');
        }
        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(CourseName $other): bool
    {
        return $this->value === $other->value;
    }
}

3. 基礎設施層 (Infrastructure Layer)
基礎設施層實現技術細節，遵循 Domain/Application 定義的介面（如 CourseRepositoryInterface），提供 Eloquent 儲存庫、模型、事件監聽器等。
範例：儲存庫實現
// Modules/CourseManagement/Infrastructure/Repositories/EloquentCourseRepository.php
namespace Modules\CourseManagement\Infrastructure\Repositories;

use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Modules\CourseManagement\Domain\Entities\Course;
use Modules\CourseManagement\Infrastructure\Models\Course as CourseModel;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;

class EloquentCourseRepository implements CourseRepositoryInterface
{
    public function findById(CourseId $id): ?Course
    {
        $model = CourseModel::find($id->value());
        return $model ? $this->toEntity($model) : null;
    }

    public function save(Course $course): void
    {
        $model = $this->toModel($course);
        $model->save();
    }

    private function toEntity(CourseModel $model): Course
    {
        // 將 Eloquent 模型轉為領域實體
        return Course::create(
            new CourseName($model->name),
            new CourseDescription($model->description),
            new TeacherId($model->teacher_id),
            new CampusId($model->campus_id)
        );
    }

    private function toModel(Course $course): CourseModel
    {
        $model = new CourseModel();
        $model->id = $course->id()->value();
        $model->name = $course->name()->value();
        $model->description = $course->description()->value();
        $model->teacher_id = $course->teacherId()->value();
        $model->campus_id = $course->campusId()->value();
        return $model;
    }
}

4. 表現層 (Presentation Layer)
表現層處理與外界交互，包含控制器（僅分派 Command/Query）、視圖（AdminLTE + SweetAlert2）、請求驗證和 API 資源。
範例：控制器
// Modules/CourseManagement/Presentation/Controllers/CourseController.php
namespace Modules\CourseManagement\Presentation\Controllers;

use Modules\Shared\Presentation\Controllers\BaseController;
use Modules\CourseManagement\Application\Commands\CreateCourseCommand;
use Modules\CourseManagement\Application\Queries\GetCourseQuery;
use Modules\CourseManagement\Presentation\Requests\CreateCourseRequest;
use Modules\CourseManagement\Presentation\Resources\CourseResource;
use Modules\Shared\Infrastructure\Bus\CommandBus;
use Modules\Shared\Infrastructure\Bus\QueryBus;

class CourseController extends BaseController
{
    public function __construct(
        private readonly CommandBus $commandBus,
        private readonly QueryBus $queryBus
    ) {}

    public function index()
    {
        $query = new ListCoursesQuery();
        $courses = $this->queryBus->handle($query);
        return view('coursemanagement::courses.index', compact('courses'));
    }

    public function store(CreateCourseRequest $request)
    {
        $command = new CreateCourseCommand(
            new CourseName($request->name),
            new CourseDescription($request->description),
            new TeacherId($request->teacher_id),
            new CampusId($request->campus_id)
        );
        $courseDTO = $this->commandBus->handle($command);
        return response()->json([
            'message' => '課程創建成功',
            'data' => new CourseResource($courseDTO)
        ])->with('success', '課程創建成功');
    }
}

開發規範
1. 命名規範

實體：使用名詞，如 Course、User。
值物件：描述性名詞，如 CourseName、Email。
領域服務：動詞+名詞，如 CourseSchedulingService（僅在 Domain 層）。
儲存庫介面：實體名+RepositoryInterface，如 CourseRepositoryInterface。
命令：動詞+實體+Command，如 CreateCourseCommand。
查詢：動詞+實體+Query，如 GetCourseQuery。
處理器：命令/查詢名+Handler，如 CreateCourseCommandHandler。

2. 目錄結構
基於 nwidart/laravel-modules，每個模組位於 Modules/<ModuleName>：
Modules/
├── Shared/
│   ├── Domain/
│   ├── Application/
│   ├── Infrastructure/
│   └── Presentation/
├── UserManagement/
│   ├── Domain/
│   │   ├── Entities/
│   │   ├── ValueObjects/
│   │   ├── Aggregates/
│   │   ├── Repositories/
│   │   ├── Services/
│   │   ├── Specifications/
│   │   ├── Events/
│   │   └── Exceptions/
│   ├── Application/
│   │   ├── Commands/
│   │   ├── Queries/
│   │   ├── CommandHandlers/
│   │   ├── QueryHandlers/
│   │   ├── DTOs/
│   │   └── Listeners/
│   ├── Infrastructure/
│   │   ├── Repositories/
│   │   ├── Models/
│   │   └── EventListeners/
│   ├── Presentation/
│   │   ├── Controllers/
│   │   ├── Requests/
│   │   ├── Resources/
│   │   ├── Views/
│   │   └── Routes/
│   ├── Providers/
│   └── Config/
├── CourseManagement/
├── AttendanceManagement/
├── FinancialManagement/
├── CampusManagement/
├── Reporting/
└── SystemAdministration/

3. 代碼示例
領域服務
// Modules/CourseManagement/Domain/Services/CourseSchedulingService.php
namespace Modules\CourseManagement\Domain\Services;

use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Modules\UserManagement\Domain\Repositories\TeacherRepositoryInterface;
use Modules\CampusManagement\Domain\Repositories\CampusRepositoryInterface;
use Modules\CourseManagement\Domain\Entities\Course;
use Modules\CourseManagement\Domain\ValueObjects\CourseId;
use Modules\CourseManagement\Domain\ValueObjects\Schedule;
use Modules\CourseManagement\Domain\Exceptions\CourseNotFoundException;
use Modules\CourseManagement\Domain\Exceptions\InvalidScheduleException;

class CourseSchedulingService
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository,
        private readonly TeacherRepositoryInterface $teacherRepository,
        private readonly CampusRepositoryInterface $campusRepository
    ) {}

    public function scheduleCourse(CourseId $courseId, Schedule $schedule): void
    {
        $course = $this->courseRepository->findById($courseId);
        if (!$course) {
            throw new CourseNotFoundException($courseId);
        }

        $teacher = $this->teacherRepository->findById($course->teacherId());
        $campus = $this->campusRepository->findById($course->campusId());

        if (!$this->isScheduleValid($schedule, $teacher, $campus)) {
            throw new InvalidScheduleException();
        }

        $course->schedule($schedule);
        $this->courseRepository->save($course);
    }

    private function isScheduleValid(Schedule $schedule, $teacher, $campus): bool
    {
        // 檢查教師時間衝突、場地可用性和課程時間合理性
        return true; // 簡化示例
    }
}

事件監聽器
// Modules/CourseManagement/Application/Listeners/CourseScheduledListener.php
namespace Modules\CourseManagement\Application\Listeners;

use Modules\CourseManagement\Domain\Events\CourseScheduled;
use Modules\Shared\Application\Services\NotificationService;

class CourseScheduledListener
{
    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    public function handle(CourseScheduled $event): void
    {
        $this->notificationService->send(
            to: $event->courseId->teacherId()->value(),
            message: "課程 {$event->courseId->value()} 已排課：{$event->schedule->startTime()}"
        );
    }
}

最佳實踐
1. 聚合設計

保持聚合邊界清晰，僅包含需一致性的實體和值物件。
避免跨聚合直接引用，使用 ID（如 TeacherId、CampusId）。
每個聚合根對應一個儲存庫（如 CourseRepository）。

2. 事件設計

事件不可變，使用過去時命名（如 CourseCreated、CourseScheduled）。
事件包含足夠上下文（如 CourseId、Schedule）。
使用 EventBus 分派，EventStore 儲存事件。

3. 儲存庫設計

僅處理聚合根（如 Course），不直接操作內部實體。
使用規格模式（Specifications）處理複雜查詢。
介面定義於 Domain/Repositories，實現於 Infrastructure/Repositories。

4. 測試策略

單元測試：覆蓋 Domain 層邏輯（Entities、ValueObjects、Domain Services）。
整合測試：驗證 Infrastructure 層（如 EloquentCourseRepository）。
功能測試：測試 CQRS 流程（Command -> Handler -> Repository）。

5. 資安

使用 Shared/Infrastructure/Security/JwtService 驗證 JWT。
在 CommandHandlers 和 QueryHandlers 中調用 PermissionService 檢查權限。
使用 DataEncryptionService 加密敏感資料（如 User.email）。

6. 前端

使用 AdminLTE（resources/views/layouts/admin.blade.php）作為主佈局。
控制器返回 JSON，觸發 SweetAlert2 提示（如 with('success', '課程創建成功')）。
視圖位於 Modules/<ModuleName>/Presentation/Views。

常見陷阱
1. 貧血模型
避免僅包含 getter/setter 的實體，應內嵌業務邏輯（如 Course::schedule）。
2. 跨邊界依賴
Domain 層不得依賴 Infrastructure 層，使用介面（CourseRepositoryInterface）解耦。
3. 過度設計
簡單 CRUD 操作可直接使用 CommandHandler，避免過多領域服務。
4. CQRS 誤用
確保每個操作對應一個 Command 或 Query，避免在控制器中實現業務邏輯。
參考資料

Domain-Driven Design by Eric Evans
Implementing Domain-Driven Design by Vaughn Vernon
Laravel Modular Development with nwidart/laravel-modules
OWASP Security Guidelines 2025
AdminLTE and SweetAlert2 Documentation
