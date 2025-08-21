<?php

namespace Modules\Reporting\Infrastructure\Repositories;

use Modules\Reporting\Domain\Entities\Report;
use Modules\Reporting\Domain\Repositories\ReportRepositoryInterface;
use Modules\Reporting\Domain\ValueObjects\ReportId;
use Modules\Reporting\Infrastructure\Models\Report as ReportModel;
use Modules\Shared\Domain\ValueObjects\UserId;
use Illuminate\Support\Facades\DB;

/**
 * Eloquent 報表儲存庫實作
 */
class EloquentReportRepository implements ReportRepositoryInterface
{
    public function __construct(
        private readonly ReportModel $model
    ) {}

    /**
     * 儲存報表
     */
    public function save(Report $report): void
    {
        DB::transaction(function () use ($report) {
            $this->model->create([
                'id' => $report->getId()->value(),
                'name' => $report->getName(),
                'type' => $report->getType(),
                'parameters' => $report->getParameters(),
                'status' => $report->getStatus(),
                'file_path' => $report->getFilePath(),
                'generated_by' => $report->getGeneratedBy()->value(),
                'generated_at' => $report->getGeneratedAt(),
                'completed_at' => $report->getCompletedAt()
            ]);
        });
    }

    /**
     * 根據 ID 查找報表
     */
    public function findById(ReportId $id): ?Report
    {
        $model = $this->model->find($id->value());

        if (!$model) {
            return null;
        }

        return $this->toEntity($model);
    }

    /**
     * 根據生成者查找報表
     */
    public function findByGeneratedBy(UserId $userId): array
    {
        $models = $this->model->where('generated_by', $userId->value())->get();

        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    /**
     * 根據類型查找報表
     */
    public function findByType(string $type): array
    {
        $models = $this->model->where('type', $type)->get();

        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    /**
     * 根據狀態查找報表
     */
    public function findByStatus(string $status): array
    {
        $models = $this->model->where('status', $status)->get();

        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    /**
     * 查找所有報表
     */
    public function findAll(): array
    {
        $models = $this->model->all();

        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    /**
     * 刪除報表
     */
    public function delete(ReportId $id): void
    {
        $this->model->where('id', $id->value())->delete();
    }

    /**
     * 更新報表狀態
     */
    public function updateStatus(ReportId $id, string $status, ?string $filePath = null): void
    {
        $updateData = ['status' => $status];

        if ($filePath !== null) {
            $updateData['file_path'] = $filePath;
        }

        if ($status === 'completed' || $status === 'failed') {
            $updateData['completed_at'] = now();
        }

        $this->model->where('id', $id->value())->update($updateData);
    }

    /**
     * 將模型轉換為實體
     */
    private function toEntity(ReportModel $model): Report
    {
        return new Report(
            id: new ReportId($model->id),
            name: $model->name,
            type: $model->type,
            parameters: $model->parameters,
            generatedBy: new UserId($model->generated_by)
        );
    }
}


