<!-- 財務管理 -->
<li class="nav-item">
    <a href="#" class="nav-link">
        <i class="nav-icon fas fa-dollar-sign"></i>
        <p>
            財務管理
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        <li class="nav-item">
            <a href="{{ route('financial.dashboard') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>財務概覽</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('financial.payments.index') }}" class="nav-link">
                <i class="far fa-circle nav-icon"></i>
                <p>付款記錄</p>
            </a>
        </li>
    </ul>
</li>
