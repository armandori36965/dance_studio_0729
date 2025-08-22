<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 註冊常用組件到快取
        $this->registerCachedComponents();
    }

    /**
     * 註冊快取組件
     */
    private function registerCachedComponents(): void
    {
        // 高頻使用組件
        Blade::component('shared::components.sidebar.dashboard-nav', 'dashboard-nav');
        Blade::component('shared::components.navbar.search', 'navbar-search');
        Blade::component('shared::components.navbar.user-menu', 'navbar-user-menu');

        // 權限檢查組件
        Blade::component('shared::components.permissions.check', 'permission-check');
        Blade::component('shared::components.permissions.check-any', 'permission-check-any');
        Blade::component('shared::components.permissions.check-role', 'permission-check-role');

        // 腳本組件
        Blade::component('shared::components.scripts.sweetalert-init', 'sweetalert-init');
        Blade::component('shared::components.scripts.logout-handler', 'logout-handler');

        // AdminLTE 標準組件
        $this->registerAdminLTEComponents();
    }

    /**
     * 註冊 AdminLTE 標準組件
     */
    private function registerAdminLTEComponents(): void
    {
        // 卡片組件
        Blade::component('shared::components.adminlte.cards.info-box', 'adminlte-info-box');
        Blade::component('shared::components.adminlte.cards.small-box', 'adminlte-small-box');
        Blade::component('shared::components.adminlte.cards.card-widget', 'adminlte-card');
        Blade::component('shared::components.adminlte.cards.card-outline', 'adminlte-card-outline');
        Blade::component('shared::components.adminlte.cards.card-tabs', 'adminlte-card-tabs');

        // 表單組件
        Blade::component('shared::components.adminlte.forms.input-group', 'adminlte-input');
        Blade::component('shared::components.adminlte.forms.select-group', 'adminlte-select');
        Blade::component('shared::components.adminlte.forms.textarea-group', 'adminlte-textarea');
        Blade::component('shared::components.adminlte.forms.checkbox-group', 'adminlte-checkbox');
        Blade::component('shared::components.adminlte.forms.radio-group', 'adminlte-radio');
        Blade::component('shared::components.adminlte.forms.file-upload', 'adminlte-file-upload');
        Blade::component('shared::components.adminlte.forms.date-picker', 'adminlte-date-picker');

        // 表格組件
        Blade::component('shared::components.adminlte.tables.data-table', 'adminlte-datatable');

        // 按鈕組件
        Blade::component('shared::components.adminlte.buttons.action-buttons', 'adminlte-actions');

        // 彈跳視窗組件
        Blade::component('shared::components.adminlte.modals.modal', 'adminlte-modal');

        // 提示組件
        Blade::component('shared::components.adminlte.alerts.alert', 'adminlte-alert');
        Blade::component('shared::components.adminlte.alerts.callout', 'adminlte-callout');

        // 進度條組件
        Blade::component('shared::components.adminlte.progress.progress-bar', 'adminlte-progress');

        // 載入組件
        Blade::component('shared::components.adminlte.loading.overlay', 'adminlte-overlay');

        // 徽章組件
        Blade::component('shared::components.adminlte.badges.badge', 'adminlte-badge');

        // 分頁組件
        Blade::component('shared::components.adminlte.pagination.pagination', 'adminlte-pagination');
    }
}
