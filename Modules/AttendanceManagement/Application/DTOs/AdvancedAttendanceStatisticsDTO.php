<?php

namespace Modules\AttendanceManagement\Application\DTOs;

/**
 * 進階出勤統計 DTO
 */
class AdvancedAttendanceStatisticsDTO
{
    public function __construct(
        public readonly array $basicStats,
        public readonly array $trends,
        public readonly array $comparisons,
        public readonly array $detailedData,
        public readonly string $timeRange,
        public readonly string $groupBy
    ) {}

    /**
     * 獲取基本統計資料
     */
    public function getBasicStats(): array
    {
        return $this->basicStats;
    }

    /**
     * 獲取趨勢資料
     */
    public function getTrends(): array
    {
        return $this->trends;
    }

    /**
     * 獲取比較資料
     */
    public function getComparisons(): array
    {
        return $this->comparisons;
    }

    /**
     * 獲取詳細資料
     */
    public function getDetailedData(): array
    {
        return $this->detailedData;
    }

    /**
     * 獲取時間範圍
     */
    public function getTimeRange(): string
    {
        return $this->timeRange;
    }

    /**
     * 獲取分組方式
     */
    public function getGroupBy(): string
    {
        return $this->groupBy;
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'basic_stats' => $this->basicStats,
            'trends' => $this->trends,
            'comparisons' => $this->comparisons,
            'detailed_data' => $this->detailedData,
            'time_range' => $this->timeRange,
            'group_by' => $this->groupBy
        ];
    }
}
