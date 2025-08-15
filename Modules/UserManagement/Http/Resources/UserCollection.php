<?php

namespace Modules\UserManagement\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * 用戶集合 API 資源
 */
class UserCollection extends ResourceCollection
{
    /**
     * 將資源集合轉換為陣列
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection,
            'meta' => [
                'total' => $this->collection->count(),
                'per_page' => $request->get('per_page', 15),
                'current_page' => $request->get('page', 1),
                'last_page' => ceil($this->collection->count() / $request->get('per_page', 15)),
            ],
        ];
    }
}
