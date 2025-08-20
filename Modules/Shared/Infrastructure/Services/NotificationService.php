<?php

namespace Modules\Shared\Infrastructure\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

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
     * 發送 Email 通知
     */
    public function sendEmail(string $to, string $subject, string $content, array $data = []): bool
    {
        try {
            Mail::send('emails.notification', [
                'content' => $content,
                'data' => $data
            ], function ($message) use ($to, $subject) {
                $message->to($to)->subject($subject);
            });

            return true;
        } catch (\Exception $e) {
            Log::error('Email 發送失敗', [
                'to' => $to,
                'subject' => $subject,
                'error' => $e->getMessage()
            ]);

            return false;
        }
    }
}
