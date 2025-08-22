<?php

namespace Modules\UserManagement\Infrastructure\Repositories;

use Modules\UserManagement\Domain\Repositories\UserRepositoryInterface;
use Modules\UserManagement\Domain\Entities\User;
use Modules\UserManagement\Infrastructure\Models\User as UserModel;

use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\UserManagement\Domain\ValueObjects\Email;
use Modules\UserManagement\Domain\ValueObjects\Password;
use Modules\UserManagement\Domain\ValueObjects\RoleId;
use Modules\Shared\Domain\Enums\UserStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Eloquent 用戶儲存庫實現
 */
class EloquentUserRepository implements UserRepositoryInterface
{
    public function __construct(
        private readonly UserModel $model
    ) {}

    public function save(User $entity): void
    {

        $data = [
            'email' => $entity->getEmail()->toString(),
            'password' => $entity->getPassword()->toString(),
            'name' => $entity->getName(),
            'phone' => $entity->getPhone(),
            'status' => $this->mapStatusToDatabase($entity->getStatus()),
            'role' => $entity->getRoleId()->toString(), // 使用 role 欄位而不是 role_id
            'avatar' => $entity->getAvatar(),
            'email_verified_at' => $entity->getEmailVerifiedAt()?->format('Y-m-d H:i:s'),
            'last_login_at' => $entity->getLastLoginAt()?->format('Y-m-d H:i:s'),
            'updated_at' => $entity->getUpdatedAt()->format('Y-m-d H:i:s'),
        ];

        // 檢查是否為新用戶（ID 為空或為臨時 ID）
        $userId = $entity->id();

        // 檢查是否為新用戶：如果 ID 為空，或者用戶不存在於資料庫中
        $isNewUser = $userId === null || !$this->exists($userId);

        if ($isNewUser) {
            // 創建新用戶
            $data['created_at'] = $entity->getCreatedAt()->format('Y-m-d H:i:s');

            $userModel = $this->model->create($data);

            // 注意：無法直接設置 ID，因為 User 實體沒有 setId 方法
            // 新創建的實體應該已經有正確的 ID
        } else {
            // 更新現有用戶
            $this->model->where('id', $userId->toString())->update($data);
        }
    }

    public function delete(User $entity): void
    {
        $this->model->where('id', $entity->id()->toString())->delete();
    }

    public function exists($id): bool
    {
        return $this->model->where('id', $id instanceof UserId ? $id->toString() : $id)->exists();
    }

    public function findById($id): ?User
    {
        // 處理 UserId 物件或原始值
        $idValue = $id instanceof UserId ? $id->toString() : (string)$id;

        $userModel = $this->model->find($idValue);
        if (!$userModel) {
            return null;
        }

        return $this->toEntity($userModel);
    }

    public function findByEmail(Email $email): ?User
    {
        $userModel = $this->model->where('email', $email->toString())->first();

        if (!$userModel) {
            return null;
        }

        return $this->toEntity($userModel);
    }

    public function findByRole(RoleId $roleId, int $limit = 100, int $offset = 0): array
    {
        $userModels = $this->model
            ->where('role', $roleId->toString())
            ->limit($limit)
            ->offset($offset)
            ->get();

        return $userModels->map(fn($model) => $this->toEntity($model))->toArray();
    }

    public function findByRolePaginated(RoleId $roleId, int $perPage = 15): \Illuminate\Pagination\LengthAwarePaginator
    {
        $userModels = $this->model
            ->where('role', $roleId->toString())
            ->paginate($perPage);

        return $userModels->through(fn($model) => $this->toEntity($model));
    }

    public function findByStatus(UserStatus $status, int $limit = 100, int $offset = 0): array
    {
        $userModels = $this->model
            ->where('status', $status->value)
            ->limit($limit)
            ->offset($offset)
            ->get();

        return $userModels->map(fn($model) => $this->toEntity($model))->toArray();
    }

    public function findByStatusPaginated(UserStatus $status, int $perPage = 15): \Illuminate\Pagination\LengthAwarePaginator
    {
        $userModels = $this->model
            ->where('status', $status->value)
            ->paginate($perPage);

        return $userModels->through(fn($model) => $this->toEntity($model));
    }

    public function findAll(int $limit = 100, int $offset = 0): array
    {
        $userModels = $this->model
            ->limit($limit)
            ->offset($offset)
            ->get();

        return $userModels->map(fn($model) => $this->toEntity($model))->toArray();
    }

    public function findAllPaginated(int $perPage = 15): \Illuminate\Pagination\LengthAwarePaginator
    {
        $userModels = $this->model->paginate($perPage);

        return $userModels->through(fn($model) => $this->toEntity($model));
    }

    public function findActiveUsers(int $limit = 100, int $offset = 0): array
    {
        return $this->findByStatus(UserStatus::ACTIVE, $limit, $offset);
    }

    public function findAdminUsers(int $limit = 100, int $offset = 0): array
    {
        // 使用管理員角色名稱
        return $this->findByRole(new RoleId('admin'), $limit, $offset);
    }

    public function findTeacherUsers(int $limit = 100, int $offset = 0): array
    {
        // 使用教師角色名稱
        return $this->findByRole(new RoleId('teacher'), $limit, $offset);
    }

    public function findStudentUsers(int $limit = 100, int $offset = 0): array
    {
        // 使用學生角色名稱
        return $this->findByRole(new RoleId('student'), $limit, $offset);
    }

    public function search(string $keyword, int $limit = 100, int $offset = 0): array
    {
        $userModels = $this->model
            ->where('name', 'like', "%{$keyword}%")
            ->orWhere('email', 'like', "%{$keyword}%")
            ->orWhere('phone', 'like', "%{$keyword}%")
            ->limit($limit)
            ->offset($offset)
            ->get();

        return $userModels->map(fn($model) => $this->toEntity($model))->toArray();
    }

    public function searchPaginated(string $keyword, int $perPage = 15): \Illuminate\Pagination\LengthAwarePaginator
    {
        $userModels = $this->model
            ->where('name', 'like', "%{$keyword}%")
            ->orWhere('email', 'like', "%{$keyword}%")
            ->orWhere('phone', 'like', "%{$keyword}%")
            ->paginate($perPage);

        return $userModels->through(fn($model) => $this->toEntity($model));
    }

    public function emailExists(Email $email): bool
    {
        return $this->model->where('email', $email->toString())->exists();
    }

    public function emailExistsExcludingUser(Email $email, UserId $excludeUserId): bool
    {
        return $this->model
            ->where('email', $email->toString())
            ->where('id', '!=', $excludeUserId->toString())
            ->exists();
    }

    public function count(): int
    {
        return $this->model->count();
    }

    public function countByStatus(UserStatus $status): int
    {
        return $this->model->where('status', $status->value)->count();
    }

    public function countByRole(RoleId $roleId): int
    {
        return $this->model->where('role', $roleId->toString())->count();
    }

    public function getStatistics(): array
    {
        return [
            'total' => $this->count(),
            'active' => $this->countByStatus(UserStatus::ACTIVE),
            'inactive' => $this->countByStatus(UserStatus::INACTIVE),
            'suspended' => $this->countByStatus(UserStatus::SUSPENDED),
            'pending' => $this->countByStatus(UserStatus::PENDING),
        ];
    }

    public function saveMany(array $users): void
    {
        DB::transaction(function () use ($users) {
            foreach ($users as $user) {
                $this->save($user);
            }
        });
    }

    public function deleteMany(array $userIds): void
    {
        $this->model->whereIn('id', $userIds)->delete();
    }

    public function softDelete(UserId $userId): void
    {
        $this->model->where('id', $userId->toString())->delete();
    }

    public function restore(UserId $userId): void
    {
        $this->model->withTrashed()->where('id', $userId->toString())->restore();
    }

    public function permanentlyDelete(UserId $userId): void
    {
        $this->model->where('id', $userId->toString())->forceDelete();
    }

    public function updateLastLoginAt(UserId $userId): void
    {
        $this->model->where('id', $userId->toString())->update([
            'last_login_at' => now()
        ]);
    }

    public function updateEmailVerifiedAt(UserId $userId): void
    {
        $this->model->where('id', $userId->toString())->update([
            'email_verified_at' => now()
        ]);
    }

    public function findRecentlyLoggedInUsers(int $days = 7, int $limit = 100): array
    {
        $userModels = $this->model
            ->where('last_login_at', '>=', now()->subDays($days))
            ->limit($limit)
            ->get();

        return $userModels->map(fn($model) => $this->toEntity($model))->toArray();
    }

    public function findUnverifiedEmailUsers(int $limit = 100, int $offset = 0): array
    {
        $userModels = $this->model
            ->whereNull('email_verified_at')
            ->limit($limit)
            ->offset($offset)
            ->get();

        return $userModels->map(fn($model) => $this->toEntity($model))->toArray();
    }

    public function findInactiveUsers(int $days = 30, int $limit = 100): array
    {
        $userModels = $this->model
            ->where('last_login_at', '<', now()->subDays($days))
            ->orWhereNull('last_login_at')
            ->limit($limit)
            ->get();

        return $userModels->map(fn($model) => $this->toEntity($model))->toArray();
    }

    /**
     * 將 Eloquent 模型轉換為領域實體
     */
    private function toEntity(UserModel $userModel): User
    {
        return User::reconstruct(
            id: new UserId((int)$userModel->id),
            email: new Email($userModel->email),
            password: Password::fromHash($userModel->password),
            name: $userModel->name,
            phone: $userModel->phone ?? '',
            status: $this->mapStatusFromDatabase($userModel->status),
            roleId: new RoleId($userModel->role ?? 'student'), // 使用資料庫中的角色欄位
            avatar: $userModel->avatar,
            createdAt: $userModel->created_at ? \DateTimeImmutable::createFromInterface($userModel->created_at) : new \DateTimeImmutable(),
            updatedAt: $userModel->updated_at ? \DateTimeImmutable::createFromInterface($userModel->updated_at) : new \DateTimeImmutable(),
            lastLoginAt: $userModel->last_login_at ? \DateTimeImmutable::createFromInterface($userModel->last_login_at) : null,
            emailVerifiedAt: $userModel->email_verified_at ? \DateTimeImmutable::createFromInterface($userModel->email_verified_at) : null
        );
    }

    /**
     * 將領域狀態映射到資料庫狀態
     */
    private function mapStatusToDatabase(UserStatus $status): string
    {
        return match($status) {
            UserStatus::ACTIVE => 'active',
            UserStatus::INACTIVE => 'inactive',
            UserStatus::SUSPENDED => 'suspended',
            UserStatus::PENDING => 'active', // 資料庫不支援 pending，映射為 active
        };
    }

    /**
     * 將資料庫狀態映射到領域狀態
     */
    private function mapStatusFromDatabase($status): UserStatus
    {
        return match($status) {
            'active' => UserStatus::ACTIVE,
            'inactive' => UserStatus::INACTIVE,
            'suspended' => UserStatus::SUSPENDED,
            default => UserStatus::ACTIVE,
        };
    }
}
