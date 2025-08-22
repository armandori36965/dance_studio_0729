<!-- 用戶管理 -->
<li class="nav-item">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-users"></i>
        <p>
            用戶管理
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('usermanagement.users.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>用戶列表</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('usermanagement.users.create') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>新增用戶</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('usermanagement.permissions.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>權限管理</p>
            </a>
        </li>
    </ul>
</li>
