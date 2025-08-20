<?php

namespace Modules\Shared\Application\CommandHandlers;

use Modules\Shared\Application\Commands\SendNotificationCommand;
use Modules\Shared\Infrastructure\Services\NotificationService;

/**
 * 發送通知命令處理器
 */
class SendNotificationCommandHandler
{
    public function __construct(
        private readonly NotificationService $notificationService
    ) {}

    public function handle(SendNotificationCommand $command): void
    {
        switch ($command->type) {
            case 'success':
                $this->notificationService->success($command->message, $command->title);
                break;
            case 'error':
                $this->notificationService->error($command->message, $command->title);
                break;
            case 'warning':
                $this->notificationService->warning($command->message, $command->title);
                break;
            case 'info':
                $this->notificationService->info($command->message, $command->title);
                break;
            default:
                $this->notificationService->info($command->message, $command->title);
        }

        // 如果有 Email，發送 Email 通知
        if ($command->email) {
            $this->notificationService->sendEmail(
                $command->email,
                $command->title ?: '系統通知',
                $command->message,
                $command->data
            );
        }
    }
}
