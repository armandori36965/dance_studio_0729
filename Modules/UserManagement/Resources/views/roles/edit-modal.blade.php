<div class="modal fade" id="editRoleModal" tabindex="-1" role="dialog" aria-labelledby="editRoleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editRoleModalLabel">
                    <i class="fas fa-edit"></i> 編輯角色
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editRoleForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <x-adminlte-input name="name" label="角色名稱" placeholder="輸入角色名稱" required
                                fgroup-class="col-md-12" label-class="text-sm" value="{{ $role->name ?? '' }}">
                                <x-slot name="prependSlot">
                                    <div class="input-group-text">
                                        <i class="fas fa-tag"></i>
                                    </div>
                                </x-slot>
                            </x-adminlte-input>
                        </div>
                        <div class="col-md-6">
                            <x-adminlte-input name="display_name" label="顯示名稱" placeholder="輸入顯示名稱" required
                                fgroup-class="col-md-12" label-class="text-sm" value="{{ $role->display_name ?? '' }}">
                                <x-slot name="prependSlot">
                                    <div class="input-group-text">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                </x-slot>
                            </x-adminlte-input>
                        </div>
                    </div>

                    <x-adminlte-textarea name="description" label="描述" placeholder="輸入角色描述" fgroup-class="col-md-12"
                        label-class="text-sm" rows="3">{{ $role->description ?? '' }}</x-adminlte-textarea>

                    <div class="form-group">
                        <label class="text-sm">
                            <i class="fas fa-shield-alt"></i> 權限分配
                        </label>
                        <div class="permissions-container" style="max-height: 300px; overflow-y: auto;">
                            @foreach ($permissions->groupBy('module') as $module => $modulePermissions)
                                <div class="card mb-2">
                                    <div class="card-header py-2">
                                        <h6 class="mb-0">
                                            <i class="fas fa-folder"></i> {{ $module }}
                                        </h6>
                                    </div>
                                    <div class="card-body py-2">
                                        @foreach ($modulePermissions as $permission)
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input"
                                                    id="edit_permission_{{ $permission->id }}" name="permissions[]"
                                                    value="{{ $permission->id }}"
                                                    {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                                <label class="custom-control-label"
                                                    for="edit_permission_{{ $permission->id }}">
                                                    {{ $permission->display_name }}
                                                    <small class="text-muted">({{ $permission->name }})</small>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> 取消
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> 更新角色
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#editRoleForm').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#editRoleModal').modal('hide');
                        // 重新載入頁面或更新表格
                        location.reload();
                    } else {
                        // 顯示錯誤訊息
                        alert(response.message || '更新角色失敗');
                    }
                },
                error: function(xhr) {
                    let message = '更新角色失敗';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    alert(message);
                }
            });
        });
    });
</script>
