@extends('shared::layouts.admin')

@section('page_title', '報表管理')

@section('breadcrumb')
    <li class="breadcrumb-item active">報表管理</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">報表管理模組</h3>
                </div>
                <div class="card-body">
                    <h1>歡迎使用報表管理模組</h1>
                    <p>模組名稱: {!! config('reporting.name') !!}</p>
                    <p>這裡是報表管理的統一介面，提供跨模組報表生成、數據分析、排程任務等功能。</p>

                    <div class="mt-4">
                        <h4>快速操作</h4>
                        <div class="btn-group">
                            <a href="{{ route('reporting.reports.index') }}" class="btn btn-primary">
                                <i class="fas fa-chart-bar"></i> 報表列表
                            </a>
                            <a href="{{ route('reporting.reports.generate') }}" class="btn btn-success">
                                <i class="fas fa-plus"></i> 生成報表
                            </a>
                            <a href="{{ route('reporting.analytics') }}" class="btn btn-info">
                                <i class="fas fa-chart-line"></i> 數據分析
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
