<!-- 校區管理 -->
<li class="nav-item">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-building"></i>
        <p>
            校區管理
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('campusmanagement.campuses.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>校區列表</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('campusmanagement.campuses.create') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>新增校區</p>
            </a>
        </li>
    </ul>
</li>
