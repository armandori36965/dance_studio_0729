@extends('shared::layouts.admin')

@section('title', '系統設定')

@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">系統設定</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">儀表板</a></li>
                        <li class="breadcrumb-item active">系統設定</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">基本設定</h3>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="form-group">
                                    <label for="site_name">網站名稱</label>
                                    <input type="text" class="form-control" id="site_name" value="舞蹈工作室管理系統">
                                </div>
                                <div class="form-group">
                                    <label for="site_description">網站描述</label>
                                    <textarea class="form-control" id="site_description" rows="3">專業的舞蹈工作室管理系統</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="timezone">時區設定</label>
                                    <select class="form-control" id="timezone">
                                        <option value="Asia/Taipei" selected>台北 (UTC+8)</option>
                                        <option value="Asia/Tokyo">東京 (UTC+9)</option>
                                        <option value="America/New_York">紐約 (UTC-5)</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">儲存設定</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">系統資訊</h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-striped">
                                <tr>
                                    <td><strong>Laravel 版本</strong></td>
                                    <td>{{ app()->version() }}</td>
                                </tr>
                                <tr>
                                    <td><strong>PHP 版本</strong></td>
                                    <td>{{ PHP_VERSION }}</td>
                                </tr>
                                <tr>
                                    <td><strong>環境</strong></td>
                                    <td>{{ config('app.env') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>時區</strong></td>
                                    <td>{{ config('app.timezone') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>語言</strong></td>
                                    <td>{{ config('app.locale') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(function() {
            // 設定頁面相關的 JavaScript
            console.log('系統設定頁面已載入');
        });
    </script>
@endpush
