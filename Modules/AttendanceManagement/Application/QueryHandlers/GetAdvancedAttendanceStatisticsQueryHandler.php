<?php

namespace Modules\AttendanceManagement\Application\QueryHandlers;

use Modules\AttendanceManagement\Application\Queries\GetAdvancedAttendanceStatisticsQuery;
use Modules\AttendanceManagement\Domain\Repositories\AttendanceRepositoryInterface;
use Modules\AttendanceManagement\Application\DTOs\AdvancedAttendanceStatisticsDTO;
use Modules\Shared\Application\QueryHandler;
use Carbon\Carbon;

/**
 * 進階出勤統計查詢處理器
 */
class GetAdvancedAttendanceStatisticsQueryHandler implements QueryHandler
{
    public function __construct(
        private readonly AttendanceRepositoryInterface $attendanceRepository
    ) {}

    public function handle(GetAdvancedAttendanceStatisticsQuery $query): AdvancedAttendanceStatisticsDTO
    {
        // 獲取基本統計資料
        $basicStats = $this->attendanceRepository->getStatistics(
            $query->courseId,
            $query->studentId,
            $query->startDate,
            $query->endDate
        );

        // 獲取趨勢資料
        $trends = $query->includeTrends ? $this->getTrends($query) : [];

        // 獲取比較資料
        $comparisons = $query->includeComparisons ? $this->getComparisons($query) : [];

        // 獲取詳細資料
        $detailedData = $this->getDetailedData($query);

        return new AdvancedAttendanceStatisticsDTO(
            basicStats: $basicStats,
            trends: $trends,
            comparisons: $comparisons,
            detailedData: $detailedData,
            timeRange: $query->timeRange,
            groupBy: $query->groupBy
        );
    }

    /**
     * 獲取趨勢資料
     */
    private function getTrends(GetAdvancedAttendanceStatisticsQuery $query): array
    {
        $trends = [];
        
        // 根據時間範圍獲取趨勢資料
        switch ($query->timeRange) {
            case 'day':
                $trends = $this->getDailyTrends($query);
                break;
            case 'week':
                $trends = $this->getWeeklyTrends($query);
                break;
            case 'month':
                $trends = $this->getMonthlyTrends($query);
                break;
            case 'quarter':
                $trends = $this->getQuarterlyTrends($query);
                break;
            case 'year':
                $trends = $this->getYearlyTrends($query);
                break;
        }

        return $trends;
    }

    /**
     * 獲取比較資料
     */
    private function getComparisons(GetAdvancedAttendanceStatisticsQuery $query): array
    {
        $comparisons = [];

        // 與上期比較
        $previousPeriod = $this->getPreviousPeriod($query->startDate, $query->endDate, $query->timeRange);
        $comparisons['previous_period'] = $this->attendanceRepository->getStatistics(
            $query->courseId,
            $query->studentId,
            $previousPeriod['start'],
            $previousPeriod['end']
        );

        // 與去年同期比較
        $lastYearPeriod = $this->getLastYearPeriod($query->startDate, $query->endDate);
        $comparisons['last_year'] = $this->attendanceRepository->getStatistics(
            $query->courseId,
            $query->studentId,
            $lastYearPeriod['start'],
            $lastYearPeriod['end']
        );

        return $comparisons;
    }

    /**
     * 獲取詳細資料
     */
    private function getDetailedData(GetAdvancedAttendanceStatisticsQuery $query): array
    {
        return $this->attendanceRepository->getDetailedData(
            $query->courseId,
            $query->studentId,
            $query->startDate,
            $query->endDate,
            $query->groupBy
        );
    }

    /**
     * 獲取日趨勢
     */
    private function getDailyTrends(GetAdvancedAttendanceStatisticsQuery $query): array
    {
        // 實作日趨勢邏輯
        return [];
    }

    /**
     * 獲取週趨勢
     */
    private function getWeeklyTrends(GetAdvancedAttendanceStatisticsQuery $query): array
    {
        // 實作週趨勢邏輯
        return [];
    }

    /**
     * 獲取月趨勢
     */
    private function getMonthlyTrends(GetAdvancedAttendanceStatisticsQuery $query): array
    {
        // 實作月趨勢邏輯
        return [];
    }

    /**
     * 獲取季趨勢
     */
    private function getQuarterlyTrends(GetAdvancedAttendanceStatisticsQuery $query): array
    {
        // 實作季趨勢邏輯
        return [];
    }

    /**
     * 獲取年趨勢
     */
    private function getYearlyTrends(GetAdvancedAttendanceStatisticsQuery $query): array
    {
        // 實作年趨勢邏輯
        return [];
    }

    /**
     * 獲取上期時間範圍
     */
    private function getPreviousPeriod(?Carbon $startDate, ?Carbon $endDate, string $timeRange): array
    {
        $duration = $endDate->diffInDays($startDate);
        
        return [
            'start' => $startDate->copy()->subDays($duration),
            'end' => $startDate->copy()->subDay()
        ];
    }

    /**
     * 獲取去年同期時間範圍
     */
    private function getLastYearPeriod(?Carbon $startDate, ?Carbon $endDate): array
    {
        return [
            'start' => $startDate->copy()->subYear(),
            'end' => $endDate->copy()->subYear()
        ];
    }
}
