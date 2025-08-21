<?php

namespace Modules\SystemAdministration\Infrastructure\Repositories;

use Modules\SystemAdministration\Domain\Entities\Backup;
use Modules\SystemAdministration\Domain\Repositories\BackupRepositoryInterface;
use Modules\SystemAdministration\Infrastructure\Models\Backup as BackupModel;
use Modules\Shared\Domain\ValueObjects\UserId;
use Illuminate\Support\Facades\DB;

/**
 * Eloquent 備份儲存庫實作
 */
class EloquentBackupRepository implements BackupRepositoryInterface
{
    public function __construct(
        private readonly BackupModel $model
    ) {}

    /**
     * 儲存備份
     */
    public function save(Backup $backup): void
    {
        DB::transaction(function () use ($backup) {
            $this->model->create([
                'id' => $backup->getId(),
                'name' => $backup->getName(),
                'type' => $backup->getType(),
                'file_path' => $backup->getFilePath(),
                'file_size' => $backup->getFileSize(),
                'status' => $backup->getStatus(),
                'created_by' => $backup->getCreatedBy()->value(),
                'created_at' => $backup->getCreatedAt(),
                'completed_at' => $backup->getCompletedAt()
            ]);
        });
    }

    /**
     * 根據 ID 查找備份
     */
    public function findById(string $id): ?Backup
    {
        $model = $this->model->find($id);

        if (!$model) {
            return null;
        }

        return $this->toEntity($model);
    }

    /**
     * 查找所有備份
     */
    public function findAll(): array
    {
        $models = $this->model->orderBy('created_at', 'desc')->get();

        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    /**
     * 根據類型查找備份
     */
    public function findByType(string $type): array
    {
        $models = $this->model->where('type', $type)->orderBy('created_at', 'desc')->get();

        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    /**
     * 根據狀態查找備份
     */
    public function findByStatus(string $status): array
    {
        $models = $this->model->where('status', $status)->orderBy('created_at', 'desc')->get();

        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    /**
     * 更新備份狀態
     */
    public function updateStatus(string $id, string $status, ?string $filePath = null, ?int $fileSize = null): void
    {
        $updateData = ['status' => $status];

        if ($filePath !== null) {
            $updateData['file_path'] = $filePath;
        }

        if ($fileSize !== null) {
            $updateData['file_size'] = $fileSize;
        }

        if ($status === 'completed' || $status === 'failed') {
            $updateData['completed_at'] = now();
        }

        $this->model->where('id', $id)->update($updateData);
    }

    /**
     * 刪除備份
     */
    public function delete(string $id): void
    {
        $this->model->where('id', $id)->delete();
    }

    /**
     * 獲取最近的備份
     */
    public function getLatestBackup(string $type = null): ?Backup
    {
        $query = $this->model->orderBy('created_at', 'desc');

        if ($type) {
            $query->where('type', $type);
        }

        $model = $query->first();

        if (!$model) {
            return null;
        }

        return $this->toEntity($model);
    }

    /**
     * 將模型轉換為實體
     */
    private function toEntity(BackupModel $model): Backup
    {
        return new Backup(
            id: $model->id,
            name: $model->name,
            type: $model->type,
            createdBy: new UserId($model->created_by)
        );
    }
}


