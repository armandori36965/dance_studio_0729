@extends('shared::layouts.admin')

@section('title', '權限測試')
@section('page_title', '權限測試')

@section('breadcrumb')
    <li class="breadcrumb-item active">權限測試</li>
@endsection

@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">權限測試結果</h3>
                        </div>
                        <div class="card-body">
                            <h4>當前用戶資訊</h4>
                            <ul>
                                <li><strong>用戶名稱：</strong>{{ auth()->user()->name ?? '未登入' }}</li>
                                <li><strong>用戶 ID：</strong>{{ auth()->id() ?? '未登入' }}</li>
                                <li><strong>角色：</strong>{{ auth()->user()->roles->pluck('name')->implode(', ') ?? '無角色' }}
                                </li>
                                <li><strong>權限：</strong>{{ auth()->user()->permissions->pluck('name')->implode(', ') ?? '無權限' }}
                                </li>
                            </ul>

                            <h4>權限檢查測試</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>權限名稱</th>
                                            <th>檢查結果</th>
                                            <th>說明</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>usermanagement.view</td>
                                            <td>
                                                @if (auth()->user()->can('usermanagement.view'))
                                                    <span class="badge badge-success">有權限</span>
                                                @else
                                                    <span class="badge badge-danger">無權限</span>
                                                @endif
                                            </td>
                                            <td>查看用戶管理</td>
                                        </tr>
                                        <tr>
                                            <td>coursemanagement.view</td>
                                            <td>
                                                @if (auth()->user()->can('coursemanagement.view'))
                                                    <span class="badge badge-success">有權限</span>
                                                @else
                                                    <span class="badge badge-danger">無權限</span>
                                                @endif
                                            </td>
                                            <td>查看課程管理</td>
                                        </tr>
                                        <tr>
                                            <td>attendancemanagement.mark</td>
                                            <td>
                                                @if (auth()->user()->can('attendancemanagement.mark'))
                                                    <span class="badge badge-success">有權限</span>
                                                @else
                                                    <span class="badge badge-danger">無權限</span>
                                                @endif
                                            </td>
                                            <td>標記出勤</td>
                                        </tr>
                                        <tr>
                                            <td>systemadministration.view</td>
                                            <td>
                                                @if (auth()->user()->can('systemadministration.view'))
                                                    <span class="badge badge-success">有權限</span>
                                                @else
                                                    <span class="badge badge-danger">無權限</span>
                                                @endif
                                            </td>
                                            <td>查看系統管理</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h4>角色檢查測試</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>角色名稱</th>
                                            <th>檢查結果</th>
                                            <th>說明</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>super_admin</td>
                                            <td>
                                                @if (auth()->user()->hasRole('super_admin'))
                                                    <span class="badge badge-success">是</span>
                                                @else
                                                    <span class="badge badge-danger">否</span>
                                                @endif
                                            </td>
                                            <td>超級管理員</td>
                                        </tr>
                                        <tr>
                                            <td>admin</td>
                                            <td>
                                                @if (auth()->user()->hasRole('admin'))
                                                    <span class="badge badge-success">是</span>
                                                @else
                                                    <span class="badge badge-danger">否</span>
                                                @endif
                                            </td>
                                            <td>管理員</td>
                                        </tr>
                                        <tr>
                                            <td>teacher</td>
                                            <td>
                                                @if (auth()->user()->hasRole('teacher'))
                                                    <span class="badge badge-success">是</span>
                                                @else
                                                    <span class="badge badge-danger">否</span>
                                                @endif
                                            </td>
                                            <td>教師</td>
                                        </tr>
                                        <tr>
                                            <td>student</td>
                                            <td>
                                                @if (auth()->user()->hasRole('student'))
                                                    <span class="badge badge-success">是</span>
                                                @else
                                                    <span class="badge badge-danger">否</span>
                                                @endif
                                            </td>
                                            <td>學生</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
