<?php

namespace Modules\CourseManagement\Application\QueryHandlers;

use Modules\CourseManagement\Application\Queries\GetEnrollmentsQuery;
use Modules\CourseManagement\Domain\Repositories\EnrollmentRepositoryInterface;
use Modules\CourseManagement\Application\DTOs\EnrollmentDTO;
use Modules\Shared\Application\Exceptions\ApplicationException;
use Illuminate\Support\Facades\Log;

/**
 * 取得課程報名查詢處理器
 */
class GetEnrollmentsQueryHandler
{
    public function __construct(
        private readonly EnrollmentRepositoryInterface $enrollmentRepository
    ) {}

    /**
     * 處理取得課程報名查詢
     * 
     * @param GetEnrollmentsQuery $query 查詢物件
     * @return array 報名資料列表
     * @throws ApplicationException 當查詢失敗時
     */
    public function handle(GetEnrollmentsQuery $query): array
    {
        try {
            $enrollments = $this->enrollmentRepository->findByCriteria(
                courseId: $query->courseId,
                studentId: $query->studentId,
                status: $query->status,
                perPage: $query->perPage
            );

            return array_map(
                fn($enrollment) => EnrollmentDTO::fromEntity($enrollment),
                $enrollments
            );

        } catch (\Exception $e) {
            Log::error('取得報名列表失敗', [
                'course_id' => $query->courseId?->value(),
                'student_id' => $query->studentId?->value(),
                'status' => $query->status,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw new ApplicationException(
                '取得報名列表失敗: ' . $e->getMessage(),
                'ENROLLMENT_RETRIEVAL_FAILED',
                [
                    'course_id' => $query->courseId?->value(),
                    'student_id' => $query->studentId?->value(),
                    'status' => $query->status
                ],
                500
            );
        }
    }
}
