<div class="row">
    <div class="col-md-3 text-center">
        <div class="img-circle bg-secondary d-flex align-items-center justify-content-center mx-auto"
            style="width: 100px; height: 100px;">
            @if ($user->avatar)
                <img src="{{ $user->avatar }}" alt="用戶頭像" class="img-fluid rounded-circle"
                    style="width: 100px; height: 100px; object-fit: cover;">
            @else
                <i class="fas fa-user text-white" style="font-size: 2.5rem;"></i>
            @endif
        </div>
        <h5 class="mt-3">{{ $user->name }}</h5>
        <p class="text-muted">{{ $user->email->toString() }}</p>
    </div>
    <div class="col-md-9">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tbody>
                        <tr>
                            <th width="100" class="text-muted">用戶 ID:</th>
                            <td>{{ $user->id->toString() }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">姓名:</th>
                            <td>{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Email:</th>
                            <td>{{ $user->email->toString() }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">電話:</th>
                            <td>{{ $user->phone }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tbody>
                        <tr>
                            <th width="100" class="text-muted">角色:</th>
                            <td>
                                <span class="badge badge-info">{{ $user->roleId->toString() }}</span>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">狀態:</th>
                            <td>
                                @php
                                    $statusColors = [
                                        'active' => 'success',
                                        'inactive' => 'warning',
                                        'suspended' => 'danger',
                                        'pending' => 'secondary',
                                        'deleted' => 'dark',
                                    ];
                                    $statusColor = $statusColors[$user->status->value] ?? 'secondary';
                                @endphp
                                <span class="badge badge-{{ $statusColor }}">
                                    {{ $user->status->getDisplayName() }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">Email 驗證:</th>
                            <td>
                                @if ($user->emailVerifiedAt)
                                    <span class="badge badge-success">已驗證</span>
                                @else
                                    <span class="badge badge-warning">未驗證</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">最後登入:</th>
                            <td>
                                @if ($user->lastLoginAt)
                                    <span class="text-muted">{{ $user->lastLoginAt->format('Y-m-d H:i:s') }}</span>
                                @else
                                    <span class="text-muted">從未登入</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <hr>

        <div class="row">
            <div class="col-12">
                <h6 class="text-muted mb-2">時間資訊</h6>
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted">創建時間:</small><br>
                        <span>{{ $user->createdAt->format('Y-m-d H:i:s') }}</span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">更新時間:</small><br>
                        <span>{{ $user->updatedAt->format('Y-m-d H:i:s') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
