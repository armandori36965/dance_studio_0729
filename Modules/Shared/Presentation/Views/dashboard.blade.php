@extends('shared::layouts.admin')

@section('title', '儀表板 - 舞蹈工作室管理系統')

@section('page_title', '儀表板')

@section('breadcrumb')
    <li class="breadcrumb-item active">儀表板</li>
@endsection

@section('content')
    <!--begin::Row-->
    <div class="row">
        @can('usermanagement.view')
            <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 1-->
                <div class="small-box text-bg-info">
                    <div class="inner">
                        <h3>150</h3>
                        <p>總學員數</p>
                    </div>
                    <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true">
                        <path
                            d="M6.25 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM3.25 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM19.75 7.5a.75.75 0 00-1.5 0v2.25H16a.75.75 0 000 1.5h2.25v2.25a.75.75 0 001.5 0v-2.25H22a.75.75 0 000-1.5h-2.25V7.5z">
                        </path>
                    </svg>
                    <a href="{{ route('usermanagement.users.index') }}"
                        class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                        更多資訊 <i class="bi bi-link-45deg"></i>
                    </a>
                </div>
                <!--end::Small Box Widget 1-->
            </div>
        @endcan
        <!--end::Col-->

        @can('attendancemanagement.view')
            <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 2-->
                <div class="small-box text-bg-success">
                    <div class="inner">
                        <h3>53<sup style="font-size: 20px">%</sup></h3>
                        <p>今日出勤率</p>
                    </div>
                    <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M2.25 2.25a.75.75 0 000 1.5H3v10.5a3 3 0 003 3h1.21l-1.172 3.513a.75.75 0 001.424.474l.329-.987h8.418l.33.987a.75.75 0 001.422-.474l-1.17-3.513H18a3 3 0 003-3V3.75h.75a.75.75 0 000-1.5H2.25zm6.04 16.5l.5-1.5h6.42l.5 1.5H8.29zm7.46-12a.75.75 0 00-1.5 0v6a.75.75 0 001.5 0v-6zm-3 2.25a.75.75 0 00-1.5 0v3.75a.75.75 0 001.5 0V9.75zm-3 2.25a.75.75 0 00-1.5 0v1.5a.75.75 0 001.5 0v-1.5z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <a href="{{ route('attendancemanagement.attendance.index') }}"
                        class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                        更多資訊 <i class="bi bi-link-45deg"></i>
                    </a>
                </div>
                <!--end::Small Box Widget 2-->
            </div>
        @endcan
        <!--end::Col-->

        @can('coursemanagement.view')
            <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 3-->
                <div class="small-box text-bg-warning">
                    <div class="inner">
                        <h3>44</h3>
                        <p>進行中課程</p>
                    </div>
                    <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <a href="{{ route('coursemanagement.courses.index') }}"
                        class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                        更多資訊 <i class="bi bi-link-45deg"></i>
                    </a>
                </div>
                <!--end::Small Box Widget 3-->
            </div>
        @endcan
        <!--end::Col-->

        @can('financialmanagement.view')
            <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 4-->
                <div class="small-box text-bg-danger">
                    <div class="inner">
                        <h3>65</h3>
                        <p>本月收入 (萬元)</p>
                    </div>
                    <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true">
                        <path clip-rule="evenodd" fill-rule="evenodd"
                            d="M2.25 13.5a8.25 8.25 0 018.25-8.25.75.75 0 01.75.75v6.75H18a.75.75 0 01.75.75 8.25 8.25 0 01-16.5 0z">
                        </path>
                        <path clip-rule="evenodd" fill-rule="evenodd"
                            d="M12.75 3a.75.75 0 01.75-.75 8.25 8.25 0 018.25 8.25.75.75 0 01-.75.75h-7.5a.75.75 0 01-.75-.75V3z">
                        </path>
                    </svg>
                    <a href="{{ route('financialmanagement.finance.index') }}"
                        class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                        更多資訊 <i class="bi bi-link-45deg"></i>
                    </a>
                </div>
                <!--end::Small Box Widget 4-->
            </div>
        @endcan
        <!--end::Col-->
    </div>
    <!--end::Row-->

    <!--begin::Row-->
    <div class="row">
        <!-- Start col -->
        <div class="col-lg-7 connectedSortable">
            @can('coursemanagement.view')
                <!-- 今日課程 -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">今日課程</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>時間</th>
                                        <th>課程</th>
                                        <th>教練</th>
                                        <th>學員數</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>09:00</td>
                                        <td>基礎舞蹈</td>
                                        <td>王教練</td>
                                        <td><span class="badge text-bg-success">12</span></td>
                                    </tr>
                                    <tr>
                                        <td>14:00</td>
                                        <td>進階舞蹈</td>
                                        <td>李教練</td>
                                        <td><span class="badge text-bg-warning">8</span></td>
                                    </tr>
                                    <tr>
                                        <td>19:00</td>
                                        <td>兒童舞蹈</td>
                                        <td>陳教練</td>
                                        <td><span class="badge text-bg-info">15</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endcan

            <!-- 快速操作 -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">快速操作</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        @can('usermanagement.create')
                            <div class="col-md-6">
                                <a href="{{ route('usermanagement.users.create') }}" class="btn btn-primary btn-block mb-2">
                                    <i class="bi bi-person-plus"></i> 新增學員
                                </a>
                            </div>
                        @endcan
                        @can('coursemanagement.create')
                            <div class="col-md-6">
                                <a href="{{ route('coursemanagement.courses.create') }}" class="btn btn-success btn-block mb-2">
                                    <i class="bi bi-calendar-plus"></i> 新增課程
                                </a>
                            </div>
                        @endcan
                        @can('attendancemanagement.mark')
                            <div class="col-md-6">
                                <a href="{{ route('attendancemanagement.attendance.mark') }}"
                                    class="btn btn-warning btn-block mb-2">
                                    <i class="bi bi-clipboard-check"></i> 開始點名
                                </a>
                            </div>
                        @endcan
                        @can('financialmanagement.view')
                            <div class="col-md-6">
                                <a href="{{ route('financialmanagement.finance.reports') }}"
                                    class="btn btn-info btn-block mb-2">
                                    <i class="bi bi-graph-up"></i> 查看報表
                                </a>
                            </div>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
        <!-- End col -->

        <!-- Start col -->
        <div class="col-lg-5 connectedSortable">
            @can('systemadministration.view')
                <!-- 最近活動 -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">最近活動</h3>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="time-label">
                                <span class="bg-red">今天</span>
                            </div>
                            <div>
                                <i class="bi bi-user-plus bg-blue"></i>
                                <div class="timeline-item">
                                    <span class="time"><i class="bi bi-clock"></i> 2 小時前</span>
                                    <h3 class="timeline-header">新學員註冊</h3>
                                    <div class="timeline-body">
                                        張小明完成了註冊手續
                                    </div>
                                </div>
                            </div>
                            <div>
                                <i class="bi bi-calendar-check bg-green"></i>
                                <div class="timeline-item">
                                    <span class="time"><i class="bi bi-clock"></i> 4 小時前</span>
                                    <h3 class="timeline-header">課程完成</h3>
                                    <div class="timeline-body">
                                        基礎舞蹈課程已結束，12 位學員參與
                                    </div>
                                </div>
                            </div>
                            <div>
                                <i class="bi bi-cash-coin bg-yellow"></i>
                                <div class="timeline-item">
                                    <span class="time"><i class="bi bi-clock"></i> 6 小時前</span>
                                    <h3 class="timeline-header">付款完成</h3>
                                    <div class="timeline-body">
                                        李小華完成月費付款 $3,000
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan
        </div>
        <!-- End col -->
    </div>
    <!--end::Row-->
@endsection
