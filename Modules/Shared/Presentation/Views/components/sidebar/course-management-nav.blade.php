<!-- 課程管理 -->
<li class="nav-item">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-chalkboard-teacher"></i>
        <p>
            課程管理
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('courses.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>課程列表</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('courses.create') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>新增課程</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('courses.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>課程排程</p>
            </a>
        </li>
    </ul>
</li>
