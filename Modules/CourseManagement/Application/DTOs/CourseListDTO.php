<?php

namespace Modules\CourseManagement\Application\DTOs;

use Modules\Shared\Application\DTOs\BaseDTO;
use Modules\Shared\Application\DTOs\PaginationDTO;

/**
 * 課程列表 DTO
 * 用於課程列表查詢的資料傳輸
 */
class CourseListDTO extends BaseDTO
{
    public function __construct(
        public readonly array $courses,
        public readonly PaginationDTO $pagination,
        public readonly array $filters,
        public readonly array $statistics
    ) {}

    /**
     * 從陣列創建 DTO
     */
    public static function fromArray(array $data): static
    {
        return new static(
            courses: $data['courses'] ?? [],
            pagination: PaginationDTO::fromArray($data['pagination'] ?? []),
            filters: $data['filters'] ?? [],
            statistics: $data['statistics'] ?? []
        );
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'courses' => $this->courses,
            'pagination' => $this->pagination->toArray(),
            'filters' => $this->filters,
            'statistics' => $this->statistics
        ];
    }

    /**
     * 創建空的課程列表 DTO
     */
    public static function empty(): static
    {
        return new static(
            courses: [],
            pagination: PaginationDTO::fromArray([]),
            filters: [],
            statistics: []
        );
    }

    /**
     * 獲取課程總數
     */
    public function getTotalCount(): int
    {
        return $this->pagination->total;
    }

    /**
     * 檢查是否有課程
     */
    public function hasCourses(): bool
    {
        return !empty($this->courses);
    }

    /**
     * 獲取課程數量
     */
    public function getCourseCount(): int
    {
        return count($this->courses);
    }
}
