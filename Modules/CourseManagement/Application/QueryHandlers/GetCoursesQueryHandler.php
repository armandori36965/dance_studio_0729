<?php

namespace Modules\CourseManagement\Application\QueryHandlers;

use Modules\CourseManagement\Application\Queries\GetCoursesQuery;
use Modules\CourseManagement\Domain\Repositories\CourseRepositoryInterface;
use Modules\CourseManagement\Application\DTOs\CourseDTO;

/**
 * 查詢課程 Query Handler
 */
class GetCoursesQueryHandler
{
    public function __construct(
        private readonly CourseRepositoryInterface $courseRepository
    ) {}

    public function handle(GetCoursesQuery $query): array
    {
        $courses = $this->courseRepository->findPaginated(
            page: 1,
            perPage: $query->perPage,
            filters: [
                'status' => $query->status,
                'level' => $query->level,
                'teacher_id' => $query->teacherId?->value(),
                'campus_id' => $query->campusId?->value(),
            ]
        );

        return array_map(
            fn($course) => CourseDTO::fromEntity($course),
            $courses
        );
    }
}
