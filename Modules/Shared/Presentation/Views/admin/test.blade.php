@extends('shared::layouts.admin')

@section('title', 'AdminLTE 功能測試')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">AdminLTE 功能測試</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">測試結果</h3>
                        </div>
                        <div class="card-body">
                            <p>✅ 如果你看到這個頁面，表示 AdminLTE 佈局已正確載入</p>
                            <p>✅ 所有 CSS 和 JavaScript 資源都已正確連結</p>
                            <p>✅ Laravel Blade 模板系統正常運作</p>

                            <h4>可用的頁面：</h4>
                            <ul>
                                <li><a href="{{ route('admin.dashboard') }}">管理後台儀表板</a></li>
                                <li><a href="{{ route('admin.overview') }}">系統概覽</a></li>
                            </ul>

                            <h4>測試功能：</h4>
                            <button type="button" class="btn btn-primary" onclick="testSweetAlert()">
                                測試 SweetAlert2
                            </button>

                            <button type="button" class="btn btn-success" onclick="testSidebar()">
                                測試側邊欄
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        function testSweetAlert() {
            Swal.fire({
                title: '測試成功！',
                text: 'SweetAlert2 功能正常',
                icon: 'success',
                confirmButtonText: '確定'
            });
        }

        function testSidebar() {
            // 測試側邊欄切換
            $('[data-widget="pushmenu"]').click();
            setTimeout(function() {
                $('[data-widget="pushmenu"]').click();
            }, 1000);
        }

        $(function() {
            console.log('AdminLTE 測試頁面已載入');
            console.log('jQuery 版本:', $.fn.jquery);
            console.log('Bootstrap 版本:', typeof bootstrap !== 'undefined' ? '已載入' : '未載入');
        });
    </script>
@endpush
