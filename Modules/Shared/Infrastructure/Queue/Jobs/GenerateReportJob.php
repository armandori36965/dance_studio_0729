<?php

namespace Modules\Shared\Infrastructure\Queue\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\Shared\Infrastructure\Services\NotificationService;

/**
 * 報表生成任務
 * 處理非同步報表生成
 */
class GenerateReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 2;
    public $timeout = 600; // 10 分鐘
    public $maxExceptions = 2;

    private array $reportData;
    private NotificationService $notificationService;

    public function __construct(array $reportData)
    {
        $this->reportData = $reportData;
        $this->notificationService = app(NotificationService::class);
    }

    /**
     * 執行任務
     */
    public function handle(): void
    {
        try {
            Log::info('開始生成報表', $this->reportData);

            $reportType = $this->reportData['type'] ?? 'general';
            $format = $this->reportData['format'] ?? 'pdf';
            
            // 生成報表
            $reportPath = $this->generateReport($reportType, $format);

            // 儲存報表
            $this->saveReport($reportPath, $format);

            // 發送完成通知
            $this->sendCompletionNotification($reportPath);

            Log::info('報表生成完成', [
                'type' => $reportType,
                'format' => $format,
                'path' => $reportPath
            ]);

        } catch (\Exception $e) {
            Log::error('報表生成失敗', [
                'report_data' => $this->reportData,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // 發送失敗通知
            $this->sendFailureNotification($e->getMessage());

            throw $e;
        }
    }

    /**
     * 生成報表
     */
    private function generateReport(string $type, string $format): string
    {
        // 模擬報表生成時間
        sleep(5);

        // 根據報表類型和格式生成報表
        switch ($type) {
            case 'financial':
                return $this->generateFinancialReport($format);
            case 'attendance':
                return $this->generateAttendanceReport($format);
            case 'course':
                return $this->generateCourseReport($format);
            default:
                return $this->generateGeneralReport($format);
        }
    }

    /**
     * 生成財務報表
     */
    private function generateFinancialReport(string $format): string
    {
        $filename = "financial_report_" . date('Y-m-d_H-i-s') . ".{$format}";
        $content = $this->getFinancialReportContent();
        
        return $this->createReportFile($filename, $content);
    }

    /**
     * 生成考勤報表
     */
    private function generateAttendanceReport(string $format): string
    {
        $filename = "attendance_report_" . date('Y-m-d_H-i-s') . ".{$format}";
        $content = $this->getAttendanceReportContent();
        
        return $this->createReportFile($filename, $content);
    }

    /**
     * 生成課程報表
     */
    private function generateCourseReport(string $format): string
    {
        $filename = "course_report_" . date('Y-m-d_H-i-s') . ".{$format}";
        $content = $this->getCourseReportContent();
        
        return $this->createReportFile($filename, $content);
    }

    /**
     * 生成一般報表
     */
    private function generateGeneralReport(string $format): string
    {
        $filename = "general_report_" . date('Y-m-d_H-i-s') . ".{$format}";
        $content = $this->getGeneralReportContent();
        
        return $this->createReportFile($filename, $content);
    }

    /**
     * 創建報表檔案
     */
    private function createReportFile(string $filename, string $content): string
    {
        $path = "reports/{$filename}";
        
        // 儲存到檔案系統
        Storage::disk('local')->put($path, $content);
        
        return $path;
    }

    /**
     * 儲存報表
     */
    private function saveReport(string $path, string $format): void
    {
        // 這裡可以將報表資訊儲存到資料庫
        // 例如：記錄報表路徑、生成時間、格式等
        
        Log::info('報表已儲存', [
            'path' => $path,
            'format' => $format,
            'size' => Storage::disk('local')->size($path)
        ]);
    }

    /**
     * 發送完成通知
     */
    private function sendCompletionNotification(string $reportPath): void
    {
        $notification = $this->notificationService->success(
            "報表生成完成，檔案路徑：{$reportPath}",
            '報表生成通知'
        );

        Log::info('報表完成通知已發送', $notification);
    }

    /**
     * 發送失敗通知
     */
    private function sendFailureNotification(string $error): void
    {
        $notification = $this->notificationService->error(
            "報表生成失敗：{$error}",
            '報表生成錯誤'
        );

        Log::error('報表失敗通知已發送', $notification);
    }

    /**
     * 獲取財務報表內容
     */
    private function getFinancialReportContent(): string
    {
        return "財務報表內容\n生成時間：" . date('Y-m-d H:i:s') . "\n";
    }

    /**
     * 獲取考勤報表內容
     */
    private function getAttendanceReportContent(): string
    {
        return "考勤報表內容\n生成時間：" . date('Y-m-d H:i:s') . "\n";
    }

    /**
     * 獲取課程報表內容
     */
    private function getCourseReportContent(): string
    {
        return "課程報表內容\n生成時間：" . date('Y-m-d H:i:s') . "\n";
    }

    /**
     * 獲取一般報表內容
     */
    private function getGeneralReportContent(): string
    {
        return "一般報表內容\n生成時間：" . date('Y-m-d H:i:s') . "\n";
    }

    /**
     * 任務失敗處理
     */
    public function failed(\Throwable $exception): void
    {
        Log::critical('報表任務最終失敗', [
            'report_data' => $this->reportData,
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts()
        ]);

        // 發送最終失敗通知
        $this->sendFailureNotification($exception->getMessage());
    }

    /**
     * 計算重試延遲
     */
    public function retryAfter(): int
    {
        return $this->attempts() * 120; // 每次重試延遲 2 分鐘
    }
}
