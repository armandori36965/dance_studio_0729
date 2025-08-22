@extends('shared::layouts.admin')

@section('page_title', '系統管理')

@section('breadcrumb')
    <li class="breadcrumb-item active">系統管理</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">系統管理儀表板</h3>
                </div>
                <div class="card-body">
                    <h1>歡迎使用系統管理模組</h1>
                    <p>模組名稱: {!! config('systemadministration.name') !!}</p>
                    <p>這裡是系統管理的統一介面，提供系統配置、監控、備份等功能。</p>
                </div>
            </div>
        </div>
    </div>
@endsection
