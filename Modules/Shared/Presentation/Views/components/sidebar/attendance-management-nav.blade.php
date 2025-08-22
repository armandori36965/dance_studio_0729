<!-- 出勤管理 -->
<li class="nav-item">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-calendar-check"></i>
        <p>
            出勤管理
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('attendancemanagement.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>出勤記錄</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('attendancemanagement.batch-mark-form') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>點名登記</p>
            </a>
        </li>
    </ul>
</li>
