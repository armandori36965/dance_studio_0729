<div class="alert alert-info">
    <i class="fas fa-info-circle"></i>
    將為選中的 <strong><span id="batchUserCount">0</span></strong> 個用戶分配角色
</div>

<div class="form-group">
    <label for="batch_role_id" class="form-label">選擇角色 <span class="text-danger">*</span></label>
    <select class="form-control" id="batch_role_id" name="role_id" required>
        <option value="">請選擇角色</option>
        @foreach ($roles ?? [] as $role)
            <option value="{{ $role->id }}">{{ $role->display_name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label class="form-label">操作選項</label>
    <div class="custom-control custom-radio">
        <input type="radio" id="replace_role" name="operation" value="replace" class="custom-control-input" checked>
        <label class="custom-control-label" for="replace_role">
            替換現有角色（移除所有現有角色，分配新角色）
        </label>
    </div>
    <div class="custom-control custom-radio">
        <input type="radio" id="add_role" name="operation" value="add" class="custom-control-input">
        <label class="custom-control-label" for="add_role">
            添加新角色（保留現有角色，添加新角色）
        </label>
    </div>
</div>

<div class="form-group">
    <label class="form-label">確認選中的用戶</label>
    <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
        <div id="selectedUsersList" class="small">
            <!-- 動態填充選中的用戶列表 -->
        </div>
    </div>
</div>
