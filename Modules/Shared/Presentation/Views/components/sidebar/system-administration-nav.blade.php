<!-- 系統管理 -->
<li class="nav-item">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-cogs"></i>
        <p>
            系統管理
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('systemadministration.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>系統概覽</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('systemadministration.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>系統設定</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('systemadministration.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>備份管理</p>
            </a>
        </li>
    </ul>
</li>
