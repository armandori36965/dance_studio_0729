@extends('shared::layouts.admin')

@section('title', '系統概覽')
@section('page_title', '系統概覽')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">儀表板</a></li>
    <li class="breadcrumb-item active">系統概覽</li>
@endsection

@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">系統資訊</h3>
                        </div>
                        <div class="card-body">
                            <p>歡迎使用舞蹈工作室管理系統！</p>
                            <p>這是一個基於 DDD 架構的現代化管理系統。</p>
                            <ul>
                                <li>模組化架構</li>
                                <li>CQRS 模式</li>
                                <li>AdminLTE 介面</li>
                                <li>SweetAlert2 提示</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
