<?php

namespace Modules\Shared\Infrastructure\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Modules\Shared\Domain\Exceptions\NotificationException;

/**
 * 通知服務
 * 提供 SweetAlert2 提示和 Email 通知功能
 */
class NotificationService
{
    /**
     * 發送 SweetAlert2 成功提示
     */
    public function success(string $message, string $title = '成功'): array
    {
        return [
            'type' => 'success',
            'title' => $title,
            'message' => $message,
            'icon' => 'success',
            'timer' => 3000,
            'timerProgressBar' => true,
        ];
    }

    /**
     * 發送 SweetAlert2 錯誤提示
     */
    public function error(string $message, string $title = '錯誤'): array
    {
        return [
            'type' => 'error',
            'title' => $title,
            'message' => $message,
            'icon' => 'error',
            'timer' => 5000,
            'timerProgressBar' => true,
        ];
    }

    /**
     * 發送 SweetAlert2 警告提示
     */
    public function warning(string $message, string $title = '警告'): array
    {
        return [
            'type' => 'warning',
            'title' => $title,
            'message' => $message,
            'icon' => 'warning',
            'timer' => 4000,
            'timerProgressBar' => true,
        ];
    }

    /**
     * 發送 SweetAlert2 資訊提示
     */
    public function info(string $message, string $title = '資訊'): array
    {
        return [
            'type' => 'info',
            'title' => $title,
            'message' => $message,
            'icon' => 'info',
            'timer' => 3000,
            'timerProgressBar' => true,
        ];
    }

    /**
     * 發送確認對話框
     */
    public function confirm(string $message, string $title = '確認'): array
    {
        return [
            'type' => 'question',
            'title' => $title,
            'message' => $message,
            'icon' => 'question',
            'showCancelButton' => true,
            'confirmButtonText' => '確定',
            'cancelButtonText' => '取消',
            'reverseButtons' => true,
        ];
    }

    /**
     * 發送 Email 通知
     */
    public function sendEmail(string $to, string $subject, string $content, array $data = []): bool
    {
        try {
            Mail::send('emails.notification', [
                'content' => $content,
                'data' => $data
            ], function ($message) use ($to, $subject) {
                $message->to($to)
                        ->subject($subject);
            });

            Log::info('Email 發送成功', [
                'to' => $to,
                'subject' => $subject
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Email 發送失敗', [
                'to' => $to,
                'subject' => $subject,
                'error' => $e->getMessage()
            ]);

            throw new NotificationException(
                'Email 發送失敗',
                'EMAIL_SEND_FAILED',
                ['error' => $e->getMessage()],
                500
            );
        }
    }

    /**
     * 發送系統通知
     */
    public function sendSystemNotification(string $message, string $type = 'info'): void
    {
        Log::info('系統通知', [
            'message' => $message,
            'type' => $type
        ]);
    }

    /**
     * 發送用戶通知
     */
    public function sendUserNotification(int $userId, string $message, string $type = 'info'): void
    {
        // 這裡可以整合到資料庫通知系統
        Log::info('用戶通知', [
            'user_id' => $userId,
            'message' => $message,
            'type' => $type
        ]);
    }

    /**
     * 發送課程相關通知
     */
    public function sendCourseNotification(int $courseId, string $message, array $recipients = []): void
    {
        foreach ($recipients as $recipient) {
            $this->sendUserNotification($recipient['user_id'], $message, 'course');
        }
    }

    /**
     * 發送出勤通知
     */
    public function sendAttendanceNotification(int $userId, string $message): void
    {
        $this->sendUserNotification($userId, $message, 'attendance');
    }

    /**
     * 發送財務通知
     */
    public function sendFinancialNotification(int $userId, string $message): void
    {
        $this->sendUserNotification($userId, $message, 'financial');
    }
}
