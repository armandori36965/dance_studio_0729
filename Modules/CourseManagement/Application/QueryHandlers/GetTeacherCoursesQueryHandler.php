<?php

namespace Modules\CourseManagement\Application\QueryHandlers;

use Modules\CourseManagement\Application\Queries\GetTeacherCoursesQuery;
use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Modules\CourseManagement\Application\DTOs\CourseDTO;
use Modules\Shared\Application\Exceptions\ApplicationException;
use Illuminate\Support\Facades\Log;

/**
 * 取得教師課程查詢處理器
 */
class GetTeacherCoursesQueryHandler
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository
    ) {}

    /**
     * 處理取得教師課程查詢
     * 
     * @param GetTeacherCoursesQuery $query 查詢物件
     * @return array 課程資料列表
     * @throws ApplicationException 當查詢失敗時
     */
    public function handle(GetTeacherCoursesQuery $query): array
    {
        try {
            $courses = $this->courseRepository->findByTeacherIdWithFilters(
                teacherId: $query->teacherId,
                status: $query->status,
                level: $query->level,
                perPage: $query->perPage
            );

            return array_map(
                fn($course) => CourseDTO::fromEntity($course),
                $courses
            );

        } catch (\Exception $e) {
            Log::error('取得教師課程失敗', [
                'teacher_id' => $query->teacherId->value(),
                'status' => $query->status,
                'level' => $query->level,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw new ApplicationException(
                '取得教師課程失敗: ' . $e->getMessage(),
                'TEACHER_COURSES_RETRIEVAL_FAILED',
                [
                    'teacher_id' => $query->teacherId->value(),
                    'status' => $query->status,
                    'level' => $query->level
                ],
                500
            );
        }
    }
}
