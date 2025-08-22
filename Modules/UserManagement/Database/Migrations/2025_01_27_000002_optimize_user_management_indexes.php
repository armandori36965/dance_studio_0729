<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 優化用戶表索引
        Schema::table('users', function (Blueprint $table) {
            // 複合索引：Email + 狀態（用於登入和搜尋）
            try {
                $table->index(['email', 'status'], 'email_status_index');
            } catch (Exception $e) {
                // 索引可能已存在，忽略錯誤
            }

            // 複合索引：姓名 + 狀態（用於搜尋）
            try {
                $table->index(['name', 'status'], 'name_status_index');
            } catch (Exception $e) {
                // 索引可能已存在，忽略錯誤
            }

            // 索引：更新時間（用於最近更新查詢）
            try {
                $table->index(['updated_at'], 'updated_at_index');
            } catch (Exception $e) {
                // 索引可能已存在，忽略錯誤
            }
        });

        // 優化角色表索引
        Schema::table('roles', function (Blueprint $table) {
            // 複合索引：名稱 + 創建時間（用於角色搜尋和排序）
            try {
                $table->index(['name', 'created_at'], 'name_created_at_index');
            } catch (Exception $e) {
                // 索引可能已存在，忽略錯誤
            }
        });

        // 優化權限表索引
        Schema::table('permissions', function (Blueprint $table) {
            // 複合索引：名稱 + 創建時間（用於權限搜尋和排序）
            try {
                $table->index(['name', 'created_at'], 'name_created_at_index');
            } catch (Exception $e) {
                // 索引可能已存在，忽略錯誤
            }
        });

        // 優化模型角色關聯表索引
        Schema::table('model_has_roles', function (Blueprint $table) {
            // 複合索引：模型類型 + 模型ID（用於用戶角色查詢）
            try {
                $table->index(['model_type', 'model_id'], 'model_type_model_id_index');
            } catch (Exception $e) {
                // 索引可能已存在，忽略錯誤
            }

            // 複合索引：角色ID + 模型類型（用於角色用戶查詢）
            try {
                $table->index(['role_id', 'model_type'], 'role_id_model_type_index');
            } catch (Exception $e) {
                // 索引可能已存在，忽略錯誤
            }
        });

        // 優化角色權限關聯表索引
        Schema::table('role_has_permissions', function (Blueprint $table) {
            // 複合索引：角色ID + 權限ID（用於角色權限查詢）
            try {
                $table->index(['role_id', 'permission_id'], 'role_id_permission_id_index');
            } catch (Exception $e) {
                // 索引可能已存在，忽略錯誤
            }

            // 複合索引：權限ID + 角色ID（用於權限角色查詢）
            try {
                $table->index(['permission_id', 'role_id'], 'permission_id_role_id_index');
            } catch (Exception $e) {
                // 索引可能已存在，忽略錯誤
            }
        });

        // 優化模型權限關聯表索引
        Schema::table('model_has_permissions', function (Blueprint $table) {
            // 複合索引：模型類型 + 模型ID（用於用戶權限查詢）
            try {
                $table->index(['model_type', 'model_id'], 'model_type_model_id_index');
            } catch (Exception $e) {
                // 索引可能已存在，忽略錯誤
            }

            // 複合索引：權限ID + 模型類型（用於權限用戶查詢）
            try {
                $table->index(['permission_id', 'model_type'], 'permission_id_model_type_index');
            } catch (Exception $e) {
                // 索引可能已存在，忽略錯誤
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 移除用戶表索引
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('status_created_at_index');
            $table->dropIndex('email_status_index');
            $table->dropIndex('name_status_index');
            $table->dropIndex('updated_at_index');
        });

        // 移除角色表索引
        Schema::table('roles', function (Blueprint $table) {
            $table->dropIndex('name_created_at_index');
        });

        // 移除權限表索引
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropIndex('name_created_at_index');
        });

        // 移除模型角色關聯表索引
        Schema::table('model_has_roles', function (Blueprint $table) {
            $table->dropIndex('model_type_model_id_index');
            $table->dropIndex('role_id_model_type_index');
        });

        // 移除角色權限關聯表索引
        Schema::table('role_has_permissions', function (Blueprint $table) {
            $table->dropIndex('role_id_permission_id_index');
            $table->dropIndex('permission_id_role_id_index');
        });

        // 移除模型權限關聯表索引
        Schema::table('model_has_permissions', function (Blueprint $table) {
            $table->dropIndex('model_type_model_id_index');
            $table->dropIndex('permission_id_model_type_index');
        });
    }
};
