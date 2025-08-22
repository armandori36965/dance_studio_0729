@extends('shared::layouts.admin')

@section('page_title', '登出功能測試')

@section('breadcrumb')
    <li class="breadcrumb-item active">登出功能測試</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">登出功能測試</h3>
                </div>
                <div class="card-body">
                    <p>當前用戶：<strong>{{ auth()->user()->name ?? '未登入' }}</strong></p>
                    <p>用戶郵箱：<strong>{{ auth()->user()->email ?? '未登入' }}</strong></p>

                    <div class="mt-4">
                        <h5>測試登出功能：</h5>
                        <button type="button" class="btn btn-danger" onclick="confirmLogout()">
                            <i class="fas fa-sign-out-alt"></i> 測試登出
                        </button>

                        <button type="button" class="btn btn-info ml-2" onclick="testLogoutRoute()">
                            <i class="fas fa-route"></i> 測試登出路由
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function testLogoutRoute() {
            // 獲取 CSRF Token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (!csrfToken) {
                showError('無法獲取安全令牌，請重新整理頁面後再試');
                return;
            }

            // 測試登出路由是否可訪問
            fetch('{{ route('logout') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    console.log('登出路由響應:', response);
                    if (response.ok) {
                        showSuccess('登出路由正常！');
                    } else {
                        showError('登出路由異常：' + response.status);
                    }
                })
                .catch(error => {
                    console.error('登出路由錯誤:', error);
                    showError('登出路由錯誤：' + error.message);
                });
        }
    </script>
@endpush
