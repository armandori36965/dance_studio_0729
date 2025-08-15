<?php

namespace Modules\UserManagement\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * 用戶 API 資源
 */
class UserResource extends JsonResource
{
    /**
     * 轉換資源為陣列
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role_id' => $this->role_id,
            'role_name' => $this->role?->name ?? null,
            'status' => $this->status,
            'avatar' => $this->avatar,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'last_login_at' => $this->last_login_at?->toISOString(),
            'email_verified_at' => $this->email_verified_at?->toISOString(),
            
            // 關聯資料
            'role' => $this->whenLoaded('role', function () {
                return [
                    'id' => $this->role->id,
                    'name' => $this->role->name,
                    'display_name' => $this->role->display_name,
                    'permissions' => $this->role->permissions,
                ];
            }),

            // 權限相關
            'permissions' => $this->when($request->user(), function () {
                return $this->resource->getAllPermissions()->pluck('name');
            }),

            // 時間戳記
            'timestamps' => [
                'created_at' => $this->created_at?->toISOString(),
                'updated_at' => $this->updated_at?->toISOString(),
                'last_login_at' => $this->last_login_at?->toISOString(),
            ],

            // 連結
            'links' => [
                'self' => route('api.usermanagement.show', $this->id),
                'edit' => route('api.usermanagement.edit', $this->id),
                'delete' => route('api.usermanagement.destroy', $this->id),
            ],
        ];
    }

    /**
     * 獲取額外的資料
     */
    public function with(Request $request): array
    {
        return [
            'meta' => [
                'version' => '1.0',
                'timestamp' => now()->toISOString(),
            ],
        ];
    }
}
