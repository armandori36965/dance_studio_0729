<div class="modal fade" id="createPermissionModal" tabindex="-1" role="dialog" aria-labelledby="createPermissionModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createPermissionModalLabel">
                    <i class="fas fa-plus-circle"></i> 創建新權限
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="createPermissionForm" action="{{ route('usermanagement.permissions.store-modal') }}"
                method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <x-adminlte-input name="name" label="權限名稱" placeholder="輸入權限名稱" required
                                fgroup-class="col-md-12" label-class="text-sm">
                                <x-slot name="prependSlot">
                                    <div class="input-group-text">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                </x-slot>
                            </x-adminlte-input>
                        </div>
                        <div class="col-md-6">
                            <x-adminlte-input name="display_name" label="顯示名稱" placeholder="輸入顯示名稱" required
                                fgroup-class="col-md-12" label-class="text-sm">
                                <x-slot name="prependSlot">
                                    <div class="input-group-text">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                </x-slot>
                            </x-adminlte-input>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <x-adminlte-select name="module" label="所屬模組" required fgroup-class="col-md-12"
                                label-class="text-sm">
                                <x-slot name="prependSlot">
                                    <div class="input-group-text">
                                        <i class="fas fa-folder"></i>
                                    </div>
                                </x-slot>
                                <option value="">選擇模組</option>
                                <option value="usermanagement">用戶管理</option>
                                <option value="campusmanagement">校區管理</option>
                                <option value="coursemanagement">課程管理</option>
                                <option value="attendancemanagement">出勤管理</option>
                                <option value="financialmanagement">財務管理</option>
                                <option value="systemadministration">系統管理</option>
                                <option value="general">一般權限</option>
                            </x-adminlte-select>
                        </div>
                        <div class="col-md-6">
                            <x-adminlte-input name="guard_name" label="守衛名稱" placeholder="web" value="web" required
                                fgroup-class="col-md-12" label-class="text-sm">
                                <x-slot name="prependSlot">
                                    <div class="input-group-text">
                                        <i class="fas fa-lock"></i>
                                    </div>
                                </x-slot>
                            </x-adminlte-input>
                        </div>
                    </div>

                    <x-adminlte-textarea name="description" label="描述" placeholder="輸入權限描述" fgroup-class="col-md-12"
                        label-class="text-sm" rows="3">
                        <x-slot name="prependSlot">
                            <div class="input-group-text">
                                <i class="fas fa-align-left"></i>
                            </div>
                        </x-slot>
                    </x-adminlte-textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> 取消
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> 創建權限
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#createPermissionForm').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        $('#createPermissionModal').modal('hide');
                        // 重新載入頁面或更新表格
                        location.reload();
                    } else {
                        // 顯示錯誤訊息
                        alert(response.message || '創建權限失敗');
                    }
                },
                error: function(xhr) {
                    let message = '創建權限失敗';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    alert(message);
                }
            });
        });
    });
</script>
