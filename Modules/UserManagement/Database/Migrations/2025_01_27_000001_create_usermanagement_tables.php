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
        // 創建用戶擴展表（如果需要額外的用戶相關欄位）
        if (!Schema::hasTable('user_profiles')) {
            Schema::create('user_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('student_id')->nullable()->unique(); // 學員編號
                $table->string('teacher_id')->nullable()->unique(); // 教師編號
                $table->date('birth_date')->nullable(); // 生日
                $table->enum('gender', ['male', 'female', 'other'])->nullable(); // 性別
                $table->text('address')->nullable(); // 地址
                $table->string('emergency_contact')->nullable(); // 緊急聯絡人
                $table->string('emergency_phone')->nullable(); // 緊急聯絡電話
                $table->text('medical_notes')->nullable(); // 醫療備註
                $table->text('dance_experience')->nullable(); // 舞蹈經驗
                $table->json('preferences')->nullable(); // 偏好設定
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // 創建用戶登入記錄表
        if (!Schema::hasTable('user_login_logs')) {
            Schema::create('user_login_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent')->nullable();
                $table->string('device_type')->nullable(); // desktop, mobile, tablet
                $table->string('browser')->nullable();
                $table->string('platform')->nullable();
                $table->string('location')->nullable(); // 登入地點
                $table->enum('status', ['success', 'failed'])->default('success');
                $table->text('failure_reason')->nullable(); // 失敗原因
                $table->timestamp('login_at');
                $table->timestamp('logout_at')->nullable();
                $table->timestamps();
            });
        }

        // 創建用戶活動記錄表
        if (!Schema::hasTable('user_activity_logs')) {
            Schema::create('user_activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('action'); // 執行的動作
                $table->string('module'); // 模組名稱
                $table->string('resource_type')->nullable(); // 資源類型
                $table->unsignedBigInteger('resource_id')->nullable(); // 資源ID
                $table->json('old_values')->nullable(); // 修改前的值
                $table->json('new_values')->nullable(); // 修改後的值
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent')->nullable();
                $table->timestamps();
            });
        }

        // 創建用戶通知設定表
        if (!Schema::hasTable('user_notification_settings')) {
            Schema::create('user_notification_settings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->boolean('email_notifications')->default(true);
                $table->boolean('sms_notifications')->default(false);
                $table->boolean('push_notifications')->default(true);
                $table->json('notification_types')->nullable(); // 通知類型設定
                $table->time('quiet_hours_start')->nullable(); // 安靜時間開始
                $table->time('quiet_hours_end')->nullable(); // 安靜時間結束
                $table->timestamps();
            });
        }

        // 創建用戶偏好設定表
        if (!Schema::hasTable('user_preferences')) {
            Schema::create('user_preferences', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('preference_key');
                $table->text('preference_value');
                $table->timestamps();
                
                $table->unique(['user_id', 'preference_key']);
            });
        }

        // 創建用戶校區關聯表（支援多校區）
        if (!Schema::hasTable('user_campus_assignments')) {
            Schema::create('user_campus_assignments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->unsignedBigInteger('campus_id'); // 暫時不使用外鍵約束，等 CampusManagement 模組完成後再添加
                $table->enum('role', ['student', 'teacher', 'admin'])->default('student');
                $table->date('start_date');
                $table->date('end_date')->nullable();
                $table->boolean('is_active')->default(true);
                $table->text('notes')->nullable();
                $table->timestamps();
                
                $table->unique(['user_id', 'campus_id']);
            });
        }

        // 創建用戶群組表
        if (!Schema::hasTable('user_groups')) {
            Schema::create('user_groups', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->text('description')->nullable();
                $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // 創建用戶群組成員表
        if (!Schema::hasTable('user_group_members')) {
            Schema::create('user_group_members', function (Blueprint $table) {
                $table->id();
                $table->foreignId('group_id')->constrained('user_groups')->onDelete('cascade');
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->enum('role', ['member', 'moderator', 'admin'])->default('member');
                $table->date('joined_at');
                $table->date('left_at')->nullable();
                $table->timestamps();
                
                $table->unique(['group_id', 'user_id']);
            });
        }

        // 創建索引以提升查詢效能
        if (Schema::hasTable('user_profiles')) {
            Schema::table('user_profiles', function (Blueprint $table) {
                if (!Schema::hasColumn('user_profiles', 'student_id_index')) {
                    $table->index(['student_id']);
                }
                if (!Schema::hasColumn('user_profiles', 'teacher_id_index')) {
                    $table->index(['teacher_id']);
                }
            });
        }

        if (Schema::hasTable('user_login_logs')) {
            Schema::table('user_login_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('user_login_logs', 'user_login_index')) {
                    $table->index(['user_id', 'login_at']);
                }
                if (!Schema::hasColumn('user_login_logs', 'ip_address_index')) {
                    $table->index(['ip_address']);
                }
                if (!Schema::hasColumn('user_login_logs', 'status_index')) {
                    $table->index(['status']);
                }
            });
        }

        if (Schema::hasTable('user_activity_logs')) {
            Schema::table('user_activity_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('user_activity_logs', 'user_activity_index')) {
                    $table->index(['user_id', 'created_at']);
                }
                if (!Schema::hasColumn('user_activity_logs', 'action_index')) {
                    $table->index(['action']);
                }
                if (!Schema::hasColumn('user_activity_logs', 'module_index')) {
                    $table->index(['module']);
                }
                if (!Schema::hasColumn('user_activity_logs', 'resource_index')) {
                    $table->index(['resource_type', 'resource_id']);
                }
            });
        }

        if (Schema::hasTable('user_campus_assignments')) {
            Schema::table('user_campus_assignments', function (Blueprint $table) {
                if (!Schema::hasColumn('user_campus_assignments', 'campus_role_index')) {
                    $table->index(['campus_id', 'role']);
                }
                if (!Schema::hasColumn('user_campus_assignments', 'user_active_index')) {
                    $table->index(['user_id', 'is_active']);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_group_members');
        Schema::dropIfExists('user_groups');
        Schema::dropIfExists('user_campus_assignments');
        Schema::dropIfExists('user_preferences');
        Schema::dropIfExists('user_notification_settings');
        Schema::dropIfExists('user_activity_logs');
        Schema::dropIfExists('user_login_logs');
        Schema::dropIfExists('user_profiles');
    }
};
