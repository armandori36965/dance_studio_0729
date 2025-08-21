<?php

namespace Modules\SystemAdministration\Infrastructure\Repositories;

use Modules\SystemAdministration\Domain\Entities\Configuration;
use Modules\SystemAdministration\Domain\Repositories\ConfigurationRepositoryInterface;
use Modules\SystemAdministration\Infrastructure\Models\Configuration as ConfigurationModel;
use Modules\Shared\Domain\ValueObjects\UserId;
use Illuminate\Support\Facades\DB;

/**
 * Eloquent 配置儲存庫實作
 */
class EloquentConfigurationRepository implements ConfigurationRepositoryInterface
{
    public function __construct(
        private readonly ConfigurationModel $model
    ) {}

    /**
     * 儲存配置
     */
    public function save(Configuration $configuration): void
    {
        DB::transaction(function () use ($configuration) {
            $this->model->updateOrCreate(
                ['key' => $configuration->getKey()],
                [
                    'value' => $configuration->getValue(),
                    'type' => $configuration->getType(),
                    'description' => $configuration->getDescription(),
                    'is_encrypted' => $configuration->isEncrypted(),
                    'updated_by' => $configuration->getUpdatedBy()->value(),
                    'updated_at' => $configuration->getUpdatedAt()
                ]
            );
        });
    }

    /**
     * 根據鍵查找配置
     */
    public function findByKey(string $key): ?Configuration
    {
        $model = $this->model->where('key', $key)->first();

        if (!$model) {
            return null;
        }

        return $this->toEntity($model);
    }

    /**
     * 查找所有配置
     */
    public function findAll(): array
    {
        $models = $this->model->all();

        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    /**
     * 根據類型查找配置
     */
    public function findByType(string $type): array
    {
        $models = $this->model->where('type', $type)->get();

        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    /**
     * 更新配置值
     */
    public function updateValue(string $key, string $value): void
    {
        $this->model->where('key', $key)->update([
            'value' => $value,
            'updated_at' => now()
        ]);
    }

    /**
     * 刪除配置
     */
    public function delete(string $key): void
    {
        $this->model->where('key', $key)->delete();
    }

    /**
     * 檢查配置是否存在
     */
    public function exists(string $key): bool
    {
        return $this->model->where('key', $key)->exists();
    }

    /**
     * 將模型轉換為實體
     */
    private function toEntity(ConfigurationModel $model): Configuration
    {
        return new Configuration(
            key: $model->key,
            value: $model->value,
            type: $model->type,
            description: $model->description,
            isEncrypted: $model->is_encrypted,
            updatedBy: new UserId($model->updated_by)
        );
    }
}


