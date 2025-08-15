<?php

namespace Modules\UserManagement\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * 權限 API 資源
 */
class PermissionResource extends JsonResource
{
    /**
     * 將資源轉換為陣列
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource['id'],
            'name' => $this->resource['name'],
            'display_name' => $this->resource['display_name'] ?? $this->resource['name'],
            'description' => $this->resource['description'] ?? '',
            'module' => $this->resource['module'] ?? '',
            'guard_name' => $this->resource['guard_name'] ?? 'web',
            'roles_count' => $this->resource['roles_count'] ?? 0,
            'users_count' => $this->resource['users_count'] ?? 0,
            'created_at' => $this->resource['created_at'],
            'updated_at' => $this->resource['updated_at'],
        ];
    }
}
