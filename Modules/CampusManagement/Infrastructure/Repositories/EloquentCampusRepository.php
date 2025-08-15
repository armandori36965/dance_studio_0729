<?php

namespace Modules\CampusManagement\Infrastructure\Repositories;

use Modules\CampusManagement\Domain\Repositories\CampusRepositoryInterface;
use Modules\CampusManagement\Domain\Entities\Campus;
use Modules\CampusManagement\Infrastructure\Models\Campus as CampusModel;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;
use Modules\CampusManagement\Domain\ValueObjects\Address;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\ValueObjects\Email;

/**
 * Eloquent校區儲存庫實現
 */
class EloquentCampusRepository implements CampusRepositoryInterface
{
    public function findById(CampusId $id): ?Campus
    {
        $model = CampusModel::find($id->value());
        return $model ? $this->toEntity($model) : null;
    }

    public function findByName(CampusName $name): ?Campus
    {
        $model = CampusModel::where('name', $name->value())->first();
        return $model ? $this->toEntity($model) : null;
    }

    public function findAllActive(): array
    {
        $models = CampusModel::withoutTrashed()->where('status', '!=', 'deleted')->get();
        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    public function findAll(): array
    {
        $models = CampusModel::withTrashed()->get();
        return $models->map(fn($model) => $this->toEntity($model))->toArray();
    }

    public function save(Campus $campus): void
    {
        $model = CampusModel::find($campus->id()->value());
        
        if ($model) {
            // 更新現有記錄
            $model->name = $campus->name()->value();
            $model->address = $campus->address()->value();
            $model->phone = $campus->phone()->value();
            $model->email = $campus->email()->value();
            $model->description = $campus->description();
            $model->status = $campus->status();
            $model->updated_at = $campus->updatedAt();
            $model->save();
        } else {
            // 創建新記錄
            $model = $this->toModel($campus);
            $model->save();
        }
    }

    public function delete(CampusId $id): void
    {
        $model = CampusModel::find($id->value());
        if ($model) {
            $model->delete();
        }
    }

    public function existsByName(CampusName $name, ?CampusId $excludeId = null): bool
    {
        $query = CampusModel::where('name', $name->value());
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId->value());
        }
        
        return $query->exists();
    }

    /**
     * 將Eloquent模型轉換為領域實體
     */
    private function toEntity(CampusModel $model): Campus
    {
        $campus = Campus::create(
            new CampusName($model->name),
            new Address($model->address),
            new PhoneNumber($model->phone),
            new Email($model->email),
            $model->description
        );
        
        // 使用反射設置ID和其他屬性
        $reflection = new \ReflectionClass($campus);
        
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $idProperty->setValue($campus, new CampusId($model->id));
        
        $statusProperty = $reflection->getProperty('status');
        $statusProperty->setAccessible(true);
        $statusProperty->setValue($campus, $model->status);
        
        $createdAtProperty = $reflection->getProperty('createdAt');
        $createdAtProperty->setAccessible(true);
        $createdAtProperty->setValue($campus, \DateTimeImmutable::createFromInterface($model->created_at));
        
        $updatedAtProperty = $reflection->getProperty('updatedAt');
        $updatedAtProperty->setAccessible(true);
        $updatedAtProperty->setValue($campus, \DateTimeImmutable::createFromInterface($model->updated_at));
        
        return $campus;
    }

    /**
     * 將領域實體轉換為Eloquent模型
     */
    private function toModel(Campus $campus): CampusModel
    {
        $model = new CampusModel();
        $model->id = $campus->id()->value();
        $model->name = $campus->name()->value();
        $model->address = $campus->address()->value();
        $model->phone = $campus->phone()->value();
        $model->email = $campus->email()->value();
        $model->description = $campus->description();
        $model->status = $campus->status();
        $model->created_at = $campus->createdAt();
        $model->updated_at = $campus->updatedAt();
        
        return $model;
    }
}
