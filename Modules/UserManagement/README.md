# 用戶管理模組 (UserManagement)

## 概述

用戶管理模組負責處理舞蹈工作室管理系統中的用戶相關功能，包括用戶的創建、更新、刪除、角色分配等操作。該模組採用領域驅動設計（DDD）和 CQRS 架構模式。

## 功能特性

-   ✅ 用戶 CRUD 操作
-   ✅ 角色分配管理
-   ✅ 用戶狀態管理（啟用/停用/刪除）
-   ✅ Email 驗證
-   ✅ 密碼管理
-   ✅ 權限檢查
-   ✅ 事件驅動架構
-   ✅ 完整的測試覆蓋
-   ✅ RBAC 權限系統整合
-   ✅ AdminLTE 美觀介面

## 架構設計

### Domain 層

-   **Entities**: User 聚合根
-   **ValueObjects**: Email, Password, RoleId
-   **Events**: UserCreated, UserUpdated, UserDeleted, RoleAssigned
-   **Repositories**: UserRepositoryInterface

### Application 層

-   **Commands**: CreateUserCommand, UpdateUserCommand, DeleteUserCommand, AssignRoleCommand
-   **CommandHandlers**: 對應的命令處理器
-   **Queries**: GetUserQuery, ListUsersQuery
-   **QueryHandlers**: 對應的查詢處理器
-   **DTOs**: UserDTO

### Infrastructure 層

-   **Models**: Eloquent User 模型
-   **Repositories**: EloquentUserRepository 實現
-   **Services**: 資料存取服務

### Presentation 層

-   **Controllers**: UserManagementController
-   **Views**: 完整的 AdminLTE 視圖
-   **Routes**: Web 和 API 路由

## 安裝與配置

### 1. 運行遷移

```bash
php artisan migrate
```

### 2. 填充測試資料

```bash
php artisan db:seed --class=Modules\\UserManagement\\Database\\Seeders\\UserManagementDatabaseSeeder
```

### 3. 運行測試

```bash
# 功能測試
php artisan test Modules/UserManagement/Tests/Feature

# 單元測試
php artisan test Modules/UserManagement/Tests/Unit
```

## 使用方式

### 創建用戶

```php
use Modules\UserManagement\Application\Commands\CreateUserCommand;
use Modules\UserManagement\Domain\ValueObjects\Email;
use Modules\UserManagement\Domain\ValueObjects\Password;
use Modules\UserManagement\Domain\ValueObjects\RoleId;

$command = new CreateUserCommand(
    email: new Email('user@example.com'),
    password: Password::fromPlainText('password123'),
    name: '測試用戶',
    phone: '0912345678',
    roleId: new RoleId(1),
    avatar: null
);

$user = $commandBus->dispatch($command);
```

### 查詢用戶

```php
use Modules\UserManagement\Application\Queries\GetUserQuery;
use Modules\Shared\Domain\ValueObjects\UserId;

$query = new GetUserQuery(new UserId(1));
$user = $queryBus->dispatch($query);
```

### 更新用戶

```php
use Modules\UserManagement\Application\Commands\UpdateUserCommand;
use Modules\Shared\Domain\ValueObjects\UserId;

$command = new UpdateUserCommand(
    userId: new UserId(1),
    name: '更新姓名',
    phone: '0987654321',
    avatar: 'new-avatar.jpg'
);

$user = $commandBus->dispatch($command);
```

## API 端點

### Web 路由

-   `GET /usermanagement` - 用戶列表
-   `GET /usermanagement/create` - 創建用戶表單
-   `POST /usermanagement` - 儲存用戶
-   `GET /usermanagement/{id}` - 用戶詳情
-   `GET /usermanagement/{id}/edit` - 編輯用戶表單
-   `PUT /usermanagement/{id}` - 更新用戶
-   `DELETE /usermanagement/{id}` - 刪除用戶

### API 路由

-   `GET /api/v1/usermanagement` - 獲取用戶列表
-   `GET /api/v1/usermanagement/{id}` - 獲取單一用戶
-   `POST /api/v1/usermanagement` - 創建用戶
-   `PUT /api/v1/usermanagement/{id}` - 更新用戶
-   `DELETE /api/v1/usermanagement/{id}` - 刪除用戶

## 權限配置

模組使用以下權限：

-   `usermanagement.create` - 創建用戶
-   `usermanagement.read` - 讀取用戶
-   `usermanagement.update` - 更新用戶
-   `usermanagement.delete` - 刪除用戶
-   `usermanagement.assign_role` - 分配角色

## RBAC 角色系統

### 角色定義

-   **super_admin**: 超級管理員（所有權限）
-   **admin**: 管理員（大部分權限）
-   **teacher**: 教師（教學相關權限）
-   **student**: 學生（基本查看權限）

### 權限分配

-   超級管理員：所有模組的所有權限
-   管理員：用戶管理、校區管理、課程管理、出勤管理、財務管理
-   教師：用戶查看、校區查看、課程管理、出勤管理、財務查看
-   學生：校區查看、課程查看、出勤查看、財務查看

## 測試資料

預設創建的測試用戶：

-   **超級管理員**: admin@dancestudio.com / password
-   **管理員**: manager@dancestudio.com / password
-   **教師**: teacher1@dancestudio.com / password
-   **學生**: student1@dancestudio.com / password

## 依賴關係

-   **Shared 模組**: 基礎設施、事件總線、權限服務
-   **Laravel**: 框架核心
-   **AdminLTE**: 前端 UI 框架
-   **SweetAlert2**: 提示訊息
-   **Spatie Permission**: 權限管理

## 開發指南

### 添加新功能

1. 在 Domain 層定義業務邏輯
2. 在 Application 層創建 Command/Query
3. 實現對應的 Handler
4. 在 Infrastructure 層實現資料存取
5. 在 Presentation 層添加控制器和視圖
6. 編寫測試

### 測試策略

-   **單元測試**: 測試 Domain 層業務邏輯
-   **功能測試**: 測試完整的 CQRS 流程
-   **整合測試**: 測試 Infrastructure 層

## 版本歷史

-   **v1.0.0** (2024-01-01): 初始版本，基本 CRUD 功能
-   **v1.1.0** (2024-01-02): 添加角色分配和狀態管理
-   **v1.2.0** (2024-01-03): 完善測試覆蓋和文檔
-   **v1.3.0** (2024-01-04): 整合 RBAC 權限系統和 AdminLTE 佈局

## 貢獻指南

1. Fork 專案
2. 創建功能分支
3. 提交變更
4. 推送到分支
5. 創建 Pull Request

## 授權

本模組遵循專案整體授權條款。
