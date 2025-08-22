@extends('shared::layouts.admin')

@section('page_title', '財務管理')

@section('breadcrumb')
    <li class="breadcrumb-item active">財務管理</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">財務管理模組</h3>
                </div>
                <div class="card-body">
                    <h1>歡迎使用財務管理模組</h1>
                    <p>模組名稱: {!! config('financialmanagement.name') !!}</p>
                    <p>這裡是財務管理的統一介面，提供收費管理、付款處理、發票管理、退款處理等功能。</p>

                    <div class="mt-4">
                        <h4>快速操作</h4>
                        <div class="btn-group">
                            <a href="{{ route('financialmanagement.payments.index') }}" class="btn btn-primary">
                                <i class="fas fa-credit-card"></i> 付款管理
                            </a>
                            <a href="{{ route('financialmanagement.invoices.index') }}" class="btn btn-success">
                                <i class="fas fa-file-invoice"></i> 發票管理
                            </a>
                            <a href="{{ route('financialmanagement.reports') }}" class="btn btn-info">
                                <i class="fas fa-chart-pie"></i> 財務報表
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
