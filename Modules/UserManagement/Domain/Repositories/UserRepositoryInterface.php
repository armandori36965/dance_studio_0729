<?php

namespace Modules\UserManagement\Domain\Repositories;

use Modules\UserManagement\Domain\Entities\User;
use Modules\Shared\Domain\ValueObjects\UserId;
use Modules\UserManagement\Domain\ValueObjects\Email;
use Modules\UserManagement\Domain\ValueObjects\RoleId;
use Modules\Shared\Domain\Enums\UserStatus;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * 用戶儲存庫介面
 * 定義用戶資料存取的契約
 */
interface UserRepositoryInterface
{
    /**
     * 根據 ID 查找用戶
     */
    public function findById($id): ?User;

    /**
     * 根據 Email 查找用戶
     */
    public function findByEmail(Email $email): ?User;

    /**
     * 根據角色查找用戶列表
     */
    public function findByRole(RoleId $roleId, int $limit = 100, int $offset = 0): array;

    /**
     * 根據角色查找用戶列表（分頁）
     */
    public function findByRolePaginated(RoleId $roleId, int $perPage = 15): LengthAwarePaginator;

    /**
     * 根據狀態查找用戶列表
     */
    public function findByStatus(UserStatus $status, int $limit = 100, int $offset = 0): array;

    /**
     * 根據狀態查找用戶列表（分頁）
     */
    public function findByStatusPaginated(UserStatus $status, int $perPage = 15): LengthAwarePaginator;

    /**
     * 查找所有用戶
     */
    public function findAll(int $limit = 100, int $offset = 0): array;

    /**
     * 查找所有用戶（分頁）
     */
    public function findAllPaginated(int $perPage = 15): LengthAwarePaginator;

    /**
     * 查找活躍用戶
     */
    public function findActiveUsers(int $limit = 100, int $offset = 0): array;

    /**
     * 查找管理員用戶
     */
    public function findAdminUsers(int $limit = 100, int $offset = 0): array;

    /**
     * 查找教師用戶
     */
    public function findTeacherUsers(int $limit = 100, int $offset = 0): array;

    /**
     * 查找學生用戶
     */
    public function findStudentUsers(int $limit = 100, int $offset = 0): array;

    /**
     * 搜尋用戶
     */
    public function search(string $keyword, int $limit = 100, int $offset = 0): array;

    /**
     * 搜尋用戶（分頁）
     */
    public function searchPaginated(string $keyword, int $perPage = 15): LengthAwarePaginator;

    /**
     * 檢查 Email 是否已存在
     */
    public function emailExists(Email $email): bool;

    /**
     * 檢查 Email 是否已存在（排除指定用戶）
     */
    public function emailExistsExcludingUser(Email $email, UserId $excludeUserId): bool;

    /**
     * 統計用戶數量
     */
    public function count(): int;

    /**
     * 根據狀態統計用戶數量
     */
    public function countByStatus(UserStatus $status): int;

    /**
     * 根據角色統計用戶數量
     */
    public function countByRole(RoleId $roleId): int;

    /**
     * 獲取用戶統計資訊
     */
    public function getStatistics(): array;

    /**
     * 批量保存用戶
     */
    public function saveMany(array $users): void;

    /**
     * 批量刪除用戶
     */
    public function deleteMany(array $userIds): void;

    /**
     * 軟刪除用戶
     */
    public function softDelete(UserId $userId): void;

    /**
     * 恢復已刪除的用戶
     */
    public function restore(UserId $userId): void;

    /**
     * 永久刪除用戶
     */
    public function permanentlyDelete(UserId $userId): void;

    /**
     * 更新用戶最後登入時間
     */
    public function updateLastLoginAt(UserId $userId): void;

    /**
     * 更新用戶 Email 驗證時間
     */
    public function updateEmailVerifiedAt(UserId $userId): void;

    /**
     * 查找最近登入的用戶
     */
    public function findRecentlyLoggedInUsers(int $days = 7, int $limit = 100): array;

    /**
     * 查找未驗證 Email 的用戶
     */
    public function findUnverifiedEmailUsers(int $limit = 100, int $offset = 0): array;

    /**
     * 查找長期未登入的用戶
     */
    public function findInactiveUsers(int $days = 30, int $limit = 100): array;
}
