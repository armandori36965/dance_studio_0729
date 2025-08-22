@extends('shared::layouts.admin')

@section('page_title', '課程管理')

@section('breadcrumb')
    <li class="breadcrumb-item active">課程管理</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">課程管理模組</h3>
                </div>
                <div class="card-body">
                    <h1>歡迎使用課程管理模組</h1>
                    <p>模組名稱: {!! config('coursemanagement.name') !!}</p>
                    <p>這裡是課程管理的統一介面，提供課程設計、排課管理、教師管理、課程模板等功能。</p>

                    <div class="mt-4">
                        <h4>快速操作</h4>
                        <div class="btn-group">
                            <a href="{{ route('coursemanagement.courses.index') }}" class="btn btn-primary">
                                <i class="fas fa-book"></i> 課程列表
                            </a>
                            <a href="{{ route('coursemanagement.courses.create') }}" class="btn btn-success">
                                <i class="fas fa-plus"></i> 新增課程
                            </a>
                            <a href="{{ route('coursemanagement.schedule') }}" class="btn btn-warning">
                                <i class="fas fa-calendar"></i> 課程排程
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
