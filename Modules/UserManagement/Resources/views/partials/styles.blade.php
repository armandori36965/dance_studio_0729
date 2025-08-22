@push('styles')
    <style>
        /* 用戶管理系統專用樣式 */

        /* 卡片樣式優化 */
        .card {
            box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
            margin-bottom: 1rem;
        }

        .card-header {
            background-color: rgba(0, 0, 0, .03);
            border-bottom: 1px solid rgba(0, 0, 0, .125);
        }

        /* 用戶卡片樣式 */
        .user-card .card {
            transition: all 0.3s ease;
        }

        .user-card .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, .1);
        }

        /* 頭像圓圈樣式 */
        .avatar-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(45deg, #007bff, #0056b3);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }

        .avatar-text {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* 角色和權限圖標樣式 */
        .role-icon,
        .permission-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(0, 123, 255, .1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }

        .permission-icon {
            background: rgba(220, 53, 69, .1);
        }

        /* 批量操作區域樣式 */
        #batchActions .alert {
            border-radius: 0.375rem;
            border: 1px solid #bee5eb;
        }

        /* 搜尋框樣式 */
        .input-group .form-control {
            border-right: 0;
        }

        .input-group-append .btn {
            border-left: 0;
            background-color: #fff;
        }

        /* 響應式優化 */
        @media (max-width: 768px) {
            .btn-group {
                flex-direction: column;
            }

            .btn-group .btn {
                border-radius: 0.375rem !important;
                margin-bottom: 0.25rem;
            }

            .col-lg-4 {
                margin-bottom: 1rem;
            }
        }

        /* 載入動畫 */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        /* 表格響應式優化 */
        .table-responsive {
            border: 0;
        }

        /* 徽章樣式優化 */
        .badge {
            font-size: 0.75em;
            padding: 0.375em 0.75em;
        }

        /* 下拉選單樣式 */
        .dropdown-menu {
            border: 1px solid rgba(0, 0, 0, .15);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, .175);
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        /* 表單控制項樣式 */
        .form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
        }

        /* 按鈕組樣式 */
        .btn-group .btn:not(:last-child) {
            border-right: 1px solid rgba(255, 255, 255, .2);
        }

        /* 統計卡片懸停效果 */
        .small-box:hover {
            transform: translateY(-2px);
            transition: transform 0.3s ease;
        }

        /* 標籤頁樣式優化 */
        .nav-tabs .nav-link {
            border: 1px solid transparent;
            border-top-left-radius: 0.375rem;
            border-top-right-radius: 0.375rem;
        }

        .nav-tabs .nav-link:hover {
            border-color: #e9ecef #e9ecef #dee2e6;
        }

        .nav-tabs .nav-link.active {
            color: #495057;
            background-color: #fff;
            border-color: #dee2e6 #dee2e6 #fff;
        }

        /* 空狀態樣式 */
        .text-muted {
            color: #6c757d !important;
        }

        /* 動畫效果 */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* 性能優化 */
        .user-card,
        .role-card,
        .permission-card {
            will-change: transform;
        }

        /* 無障礙優化 */
        .btn:focus,
        .form-control:focus {
            outline: 2px solid #007bff;
            outline-offset: 2px;
        }

        /* 深色模式支援 */
        @media (prefers-color-scheme: dark) {
            .card {
                background-color: #343a40;
                border-color: #454d55;
            }

            .card-header {
                background-color: rgba(255, 255, 255, .05);
                border-bottom-color: #454d55;
            }

            .text-muted {
                color: #adb5bd !important;
            }
        }
    </style>
@endpush
