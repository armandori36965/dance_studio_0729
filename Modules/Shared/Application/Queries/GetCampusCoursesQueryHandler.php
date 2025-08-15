<?php

namespace Modules\Shared\Application\Queries;

use Modules\CampusManagement\Domain\Entities\Campus;
use Modules\CourseManagement\Domain\Entities\Course;
use Modules\Shared\Domain\Entities\User;

class GetCampusCoursesQueryHandler
{
    public function handle(GetCampusCoursesQuery $query): array
    {
        $queryBuilder = Course::with(['teacher', 'campus']);

        if ($query->campusId) {
            $queryBuilder->where('campus_id', $query->campusId);
        }

        $courses = $queryBuilder->latest()->take($query->limit)->get();

        return $courses->map(function ($course) {
            return [
                'id' => $course->id,
                'name' => $course->name,
                'description' => $course->description,
                'status' => $course->status,
                'teacher' => $course->teacher ? [
                    'id' => $course->teacher->id,
                    'name' => $course->teacher->name
                ] : null,
                'campus' => $course->campus ? [
                    'id' => $course->campus->id,
                    'name' => $course->campus->name
                ] : null,
                'created_at' => $course->created_at->format('Y-m-d H:i:s')
            ];
        })->toArray();
    }
}
