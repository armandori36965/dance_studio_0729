<?php

namespace Modules\CampusManagement\Domain\Entities;

use Modules\Shared\Domain\Entities\AggregateRoot;
use Modules\CampusManagement\Domain\ValueObjects\CampusId;
use Modules\CampusManagement\Domain\ValueObjects\CampusName;
use Modules\CampusManagement\Domain\ValueObjects\Address;
use Modules\CampusManagement\Domain\ValueObjects\PhoneNumber;
use Modules\CampusManagement\Domain\ValueObjects\Email;
use Modules\CampusManagement\Domain\Events\CampusCreated;
use Modules\CampusManagement\Domain\Events\CampusUpdated;
use Modules\CampusManagement\Domain\Events\CampusDeleted;
use Modules\CampusManagement\Domain\Exceptions\CampusCannotBeDeletedException;
use Modules\CampusManagement\Domain\Exceptions\CampusCannotBeUpdatedException;

/**
 * 校區聚合根
 * 封裝校區的業務邏輯和狀態管理
 */
class Campus extends AggregateRoot
{
    private CampusName $name;
    private Address $address;
    private PhoneNumber $phone;
    private Email $email;
    private ?string $description;
    private string $status;
    private \DateTimeImmutable $createdAt;
    private \DateTimeImmutable $updatedAt;

    private function __construct(
        CampusId $id,
        CampusName $name,
        Address $address,
        PhoneNumber $phone,
        Email $email,
        ?string $description = null
    ) {
        $this->setId($id);
        $this->name = $name;
        $this->address = $address;
        $this->phone = $phone;
        $this->email = $email;
        $this->description = $description;
        $this->status = 'active';
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * 創建新校區
     */
    public static function create(
        CampusName $name,
        Address $address,
        PhoneNumber $phone,
        Email $email,
        ?string $description = null
    ): self {
        $campus = new self(
            CampusId::generate(),
            $name,
            $address,
            $phone,
            $email,
            $description
        );

        $campus->recordEvent(new CampusCreated($campus->getId()));
        return $campus;
    }

    /**
     * 更新校區資訊
     */
    public function update(
        CampusName $name,
        Address $address,
        PhoneNumber $phone,
        Email $email,
        ?string $description = null
    ): void {
        if ($this->status === 'deleted') {
            throw new CampusCannotBeUpdatedException($this->getId());
        }

        $this->name = $name;
        $this->address = $address;
        $this->phone = $phone;
        $this->email = $email;
        $this->description = $description;
        $this->updatedAt = new \DateTimeImmutable();

        $this->recordEvent(new CampusUpdated($this->getId()));
    }

    /**
     * 刪除校區
     */
    public function delete(): void
    {
        if ($this->status === 'deleted') {
            throw new CampusCannotBeDeletedException($this->id);
        }

        $this->status = 'deleted';
        $this->updatedAt = new \DateTimeImmutable();

        $this->recordEvent(new CampusDeleted($this->id));
    }

    /**
     * 啟用校區
     */
    public function activate(): void
    {
        if ($this->status === 'deleted') {
            throw new CampusCannotBeUpdatedException($this->id);
        }

        $this->status = 'active';
        $this->updatedAt = new \DateTimeImmutable();

        $this->recordEvent(new CampusUpdated($this->id));
    }

    /**
     * 停用校區
     */
    public function deactivate(): void
    {
        if ($this->status === 'deleted') {
            throw new CampusCannotBeUpdatedException($this->id);
        }

        $this->status = 'inactive';
        $this->updatedAt = new \DateTimeImmutable();

        $this->recordEvent(new CampusUpdated($this->id));
    }

    /**
     * 檢查校區是否為活躍狀態
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * 檢查校區是否已被刪除
     */
    public function isDeleted(): bool
    {
        return $this->status === 'deleted';
    }

    // Getters
    public function id(): CampusId
    {
        return $this->id;
    }

    public function name(): CampusName
    {
        return $this->name;
    }

    public function address(): Address
    {
        return $this->address;
    }

    public function phone(): PhoneNumber
    {
        return $this->phone;
    }

    public function email(): Email
    {
        return $this->email;
    }

    public function description(): ?string
    {
        return $this->description;
    }

    public function status(): string
    {
        return $this->status;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    /**
     * 獲取記錄的事件
     */
    public function recordedEvents(): array
    {
        return $this->getDomainEvents();
    }

    /**
     * 清除記錄的事件
     */
    public function clearRecordedEvents(): void
    {
        $this->clearDomainEvents();
    }
}
