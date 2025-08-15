<?php

namespace Modules\UserManagement\Domain\Entities;

use Modules\Shared\Domain\Entities\AggregateRoot;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\UserManagement\Domain\ValueObjects\Email;
use Modules\UserManagement\Domain\ValueObjects\Password;
use Modules\UserManagement\Domain\ValueObjects\RoleId;
use Modules\UserManagement\Domain\Events\UserCreated;
use Modules\UserManagement\Domain\Events\UserUpdated;
use Modules\UserManagement\Domain\Events\UserDeleted;
use Modules\UserManagement\Domain\Events\RoleAssigned;
use Modules\Shared\Domain\Enums\UserStatus;
use Modules\Shared\Domain\Exceptions\InvalidOperationException;
use Modules\Shared\Domain\Exceptions\BusinessRuleViolationException;

/**
 * 用戶聚合根
 * 負責用戶相關的業務邏輯和狀態管理
 */
class User extends AggregateRoot
{
    private Email $email;
    private Password $password;
    private string $name;
    private string $phone;
    private UserStatus $status;
    private RoleId $roleId;
    private ?string $avatar;
    private \DateTimeImmutable $createdAt;
    private \DateTimeImmutable $updatedAt;
    private ?\DateTimeImmutable $lastLoginAt;
    private ?\DateTimeImmutable $emailVerifiedAt;

    /**
     * 私有建構函數，強制使用工廠方法
     */
    private function __construct() {}

    /**
     * 創建新用戶
     */
    public static function create(
        Email $email,
        Password $password,
        string $name,
        string $phone,
        RoleId $roleId,
        ?string $avatar = null
    ): self {
        $user = new self();
        $user->setId(UserId::generate());
        $user->email = $email;
        $user->password = $password;
        $user->name = $name;
        $user->phone = $phone;
        $user->status = UserStatus::ACTIVE;
        $user->roleId = $roleId;
        $user->avatar = $avatar;
        $user->createdAt = new \DateTimeImmutable();
        $user->updatedAt = new \DateTimeImmutable();
        $user->lastLoginAt = null;
        $user->emailVerifiedAt = null;

        // 記錄領域事件
        $user->recordEvent(new UserCreated(
            $user->getId(),
            $user->email,
            $user->name,
            $user->roleId
        ));

        return $user;
    }

    /**
     * 從現有資料重建用戶
     */
    public static function reconstruct(
        UserId $id,
        Email $email,
        Password $password,
        string $name,
        string $phone,
        UserStatus $status,
        RoleId $roleId,
        ?string $avatar,
        \DateTimeImmutable $createdAt,
        \DateTimeImmutable $updatedAt,
        ?\DateTimeImmutable $lastLoginAt = null,
        ?\DateTimeImmutable $emailVerifiedAt = null
    ): self {
        $user = new self();
        $user->setId($id);
        $user->email = $email;
        $user->password = $password;
        $user->name = $name;
        $user->phone = $phone;
        $user->status = $status;
        $user->roleId = $roleId;
        $user->avatar = $avatar;
        $user->createdAt = $createdAt;
        $user->updatedAt = $updatedAt;
        $user->lastLoginAt = $lastLoginAt;
        $user->emailVerifiedAt = $emailVerifiedAt;

        return $user;
    }

    /**
     * 更新用戶資訊
     */
    public function update(
        string $name,
        string $phone,
        ?string $avatar = null
    ): void {
        $this->validateUserCanBeUpdated();

        $oldName = $this->name;
        $oldPhone = $this->phone;
        $oldAvatar = $this->avatar;

        $this->name = $name;
        $this->phone = $phone;
        $this->avatar = $avatar;
        $this->updatedAt = new \DateTimeImmutable();

        // 記錄領域事件
        $this->recordEvent(new UserUpdated(
            $this->getId(),
            [
                'name' => ['old' => $oldName, 'new' => $name],
                'phone' => ['old' => $oldPhone, 'new' => $phone],
                'avatar' => ['old' => $oldAvatar, 'new' => $avatar]
            ]
        ));
    }

    /**
     * 更新密碼
     */
    public function updatePassword(Password $newPassword): void
    {
        $this->validateUserCanBeUpdated();

        $this->password = $newPassword;
        $this->updatedAt = new \DateTimeImmutable();

        // 記錄領域事件
        $this->recordEvent(new UserUpdated(
            $this->getId(),
            ['password' => 'updated']
        ));
    }

    /**
     * 分配角色
     */
    public function assignRole(RoleId $newRoleId): void
    {
        $this->validateUserCanBeUpdated();

        $oldRoleId = $this->roleId;
        $this->roleId = $newRoleId;
        $this->updatedAt = new \DateTimeImmutable();

        // 記錄領域事件
        $this->recordEvent(new RoleAssigned(
            $this->getId(),
            $oldRoleId,
            $newRoleId
        ));
    }

    /**
     * 啟用用戶
     */
    public function activate(): void
    {
        if ($this->status === UserStatus::ACTIVE) {
            throw new InvalidOperationException('用戶已經是啟用狀態');
        }

        $this->status = UserStatus::ACTIVE;
        $this->updatedAt = new \DateTimeImmutable();

        // 記錄領域事件
        $this->recordEvent(new UserUpdated(
            $this->getId(),
            ['status' => ['old' => $this->status->value, 'new' => UserStatus::ACTIVE->value]]
        ));
    }

    /**
     * 停用用戶
     */
    public function deactivate(): void
    {
        if ($this->status === UserStatus::INACTIVE) {
            throw new InvalidOperationException('用戶已經是停用狀態');
        }

        $this->status = UserStatus::INACTIVE;
        $this->updatedAt = new \DateTimeImmutable();

        // 記錄領域事件
        $this->recordEvent(new UserUpdated(
            $this->getId(),
            ['status' => ['old' => $this->status->value, 'new' => UserStatus::INACTIVE->value]]
        ));
    }

    /**
     * 記錄登入
     */
    public function recordLogin(): void
    {
        $this->lastLoginAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * 驗證 Email
     */
    public function verifyEmail(): void
    {
        if ($this->emailVerifiedAt !== null) {
            throw new InvalidOperationException('Email 已經驗證過了');
        }

        $this->emailVerifiedAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();

        // 記錄領域事件
        $this->recordEvent(new UserUpdated(
            $this->id,
            ['email_verified_at' => $this->emailVerifiedAt->format('Y-m-d H:i:s')]
        ));
    }

    /**
     * 刪除用戶
     */
    public function delete(): void
    {
        if ($this->status === UserStatus::DELETED) {
            throw new InvalidOperationException('用戶已經被刪除');
        }

        $this->status = UserStatus::DELETED;
        $this->updatedAt = new \DateTimeImmutable();

        // 記錄領域事件
        $this->recordEvent(new UserDeleted($this->getId()));
    }

    /**
     * 永久刪除用戶
     */
    public function deletePermanently(): void
    {
        if ($this->status === UserStatus::DELETED) {
            throw new InvalidOperationException('用戶已經被刪除');
        }

        $this->status = UserStatus::DELETED;
        $this->updatedAt = new \DateTimeImmutable();

        // 記錄領域事件
        $this->recordEvent(new UserDeleted($this->getId()));
    }

    /**
     * 驗證用戶是否可以更新
     */
    private function validateUserCanBeUpdated(): void
    {
        if ($this->status === UserStatus::DELETED) {
            throw new InvalidOperationException('無法更新已刪除的用戶');
        }

        if ($this->status === UserStatus::INACTIVE) {
            throw new InvalidOperationException('無法更新已停用的用戶');
        }
    }

    /**
     * 檢查用戶是否可以登入
     */
    public function canLogin(): bool
    {
        return $this->status->canLogin();
    }

    /**
     * 檢查用戶是否為活躍狀態
     */
    public function isActive(): bool
    {
        return $this->status->isActive();
    }

    /**
     * 檢查 Email 是否已驗證
     */
    public function isEmailVerified(): bool
    {
        return $this->emailVerifiedAt !== null;
    }

    // Getters
    public function getId(): UserId
    {
        return parent::getId();
    }

    public function getEmail(): Email
    {
        return $this->email;
    }

    public function getPassword(): Password
    {
        return $this->password;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function getStatus(): UserStatus
    {
        return $this->status;
    }

    public function getRoleId(): RoleId
    {
        return $this->roleId;
    }

    public function getAvatar(): ?string
    {
        return $this->avatar;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getLastLoginAt(): ?\DateTimeImmutable
    {
        return $this->lastLoginAt;
    }

    public function getEmailVerifiedAt(): ?\DateTimeImmutable
    {
        return $this->emailVerifiedAt;
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'id' => $this->getId()->toString(),
            'email' => $this->email->toString(),
            'name' => $this->name,
            'phone' => $this->phone,
            'status' => $this->status->value,
            'role_id' => $this->roleId->toString(),
            'avatar' => $this->avatar,
            'created_at' => $this->createdAt->format('Y-m-d H:i:s'),
            'updated_at' => $this->updatedAt->format('Y-m-d H:i:s'),
            'last_login_at' => $this->lastLoginAt?->format('Y-m-d H:i:s'),
            'email_verified_at' => $this->emailVerifiedAt?->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * 設置 ID（用於重建實體時）
     */
    public function setId($id): void
    {
        parent::setId($id);
    }

    /**
     * 獲取記錄的事件
     */
    public function recordedEvents(): array
    {
        return $this->getDomainEvents();
    }
}
