<?php

namespace Modules\Shared\Application\CommandHandlers;

use Modules\Shared\Application\Commands\SendNotificationCommand;
use Modules\Shared\Application\DTOs\NotificationDTO;
use Modules\Shared\Infrastructure\Services\NotificationService;
use Modules\Shared\Infrastructure\Queue\Jobs\SendNotificationJob;
use Illuminate\Support\Facades\Queue;

/**
 * 發送通知命令處理器
 */
class SendNotificationCommandHandler
{
    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    /**
     * 處理發送通知命令
     */
    public function handle(SendNotificationCommand $command): NotificationDTO
    {
        // 如果是立即發送，直接處理
        if ($command->isImmediate) {
            return $this->sendImmediateNotification($command);
        }

        // 否則加入佇列
        return $this->queueNotification($command);
    }

    /**
     * 立即發送通知
     */
    private function sendImmediateNotification(SendNotificationCommand $command): NotificationDTO
    {
        $notificationData = match ($command->type) {
            'success' => $this->notificationService->success($command->message, $command->title),
            'error' => $this->notificationService->error($command->message, $command->title),
            'warning' => $this->notificationService->warning($command->message, $command->title),
            'info' => $this->notificationService->info($command->message, $command->title),
            default => $this->notificationService->info($command->message, $command->title),
        };

        // 如果有 Email，發送 Email 通知
        if ($command->email) {
            $this->notificationService->sendEmail(
                $command->email,
                $command->title ?: '系統通知',
                $command->message,
                $command->data
            );
        }

        return NotificationDTO::fromArray([
            'type' => $command->type,
            'message' => $command->message,
            'title' => $command->title,
            'user_id' => $command->userId,
            'email' => $command->email,
            'data' => $command->data,
            'sent_at' => now()->toISOString(),
            'status' => 'sent'
        ]);
    }

    /**
     * 加入佇列發送通知
     */
    private function queueNotification(SendNotificationCommand $command): NotificationDTO
    {
        // 加入佇列
        Queue::push(new SendNotificationJob([
            'type' => $command->type,
            'message' => $command->message,
            'title' => $command->title,
            'user_id' => $command->userId,
            'email' => $command->email,
            'data' => $command->data,
        ]));

        return NotificationDTO::fromArray([
            'type' => $command->type,
            'message' => $command->message,
            'title' => $command->title,
            'user_id' => $command->userId,
            'email' => $command->email,
            'data' => $command->data,
            'queued_at' => now()->toISOString(),
            'status' => 'queued'
        ]);
    }
}
