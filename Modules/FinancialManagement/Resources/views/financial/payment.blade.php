@extends('shared::layouts.admin')

@section('title', '處理付款')

@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>處理付款</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/">首頁</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('financialmanagement.financial.index') }}">財務管理</a>
                            </li>
                            <li class="breadcrumb-item active">處理付款</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">新增付款記錄</h3>
                            </div>
                            <form id="processPaymentForm">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="student_id">學生 <span class="text-danger">*</span></label>
                                                <select class="form-control" id="student_id" name="student_id" required>
                                                    <option value="">請選擇學生</option>
                                                    <!-- 學生選項將由 JavaScript 動態載入 -->
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="amount">金額 <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <input type="number" class="form-control" id="amount" name="amount"
                                                        step="0.01" min="0" required>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">TWD</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="payment_method">付款方式 <span class="text-danger">*</span></label>
                                                <select class="form-control" id="payment_method" name="payment_method"
                                                    required>
                                                    <option value="">請選擇付款方式</option>
                                                    <option value="cash">現金</option>
                                                    <option value="credit_card">信用卡</option>
                                                    <option value="bank_transfer">銀行轉帳</option>
                                                    <option value="online_payment">線上付款</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="currency">貨幣</label>
                                                <select class="form-control" id="currency" name="currency">
                                                    <option value="TWD" selected>新台幣 (TWD)</option>
                                                    <option value="USD">美元 (USD)</option>
                                                    <option value="EUR">歐元 (EUR)</option>
                                                    <option value="JPY">日圓 (JPY)</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="description">描述 <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="description" name="description"
                                            placeholder="請輸入付款描述..." required>
                                    </div>
                                    <div class="form-group">
                                        <label for="reference">參考號碼</label>
                                        <input type="text" class="form-control" id="reference" name="reference"
                                            placeholder="請輸入參考號碼...">
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> 處理付款
                                    </button>
                                    <a href="{{ route('financialmanagement.financial.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> 返回
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // 載入學生列表
            loadStudents();

            // 表單提交
            $('#processPaymentForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: '{{ route('financialmanagement.financial.process-payment') }}',
                    method: 'POST',
                    data: $(this).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: '成功',
                                text: response.message
                            }).then(() => {
                                window.location.href =
                                    '{{ route('financialmanagement.financial.index') }}';
                            });
                        }
                    },
                    error: function(xhr) {
                        let message = '系統錯誤';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: '錯誤',
                            text: message
                        });
                    }
                });
            });

            function loadStudents() {
                // 這裡應該從 UserManagement 模組載入學生列表
                // 暫時使用靜態資料
                $('#student_id').html('<option value="">請選擇學生</option>');
            }
        });
    </script>
@endpush
