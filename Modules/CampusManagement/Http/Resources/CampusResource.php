<?php

namespace Modules\CampusManagement\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * 校區資源
 * 用於 API 響應的校區資料格式化
 */
class CampusResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->getId()->value(),
            'name' => $this->resource->getName()->toString(),
            'address' => $this->resource->getAddress()->toString(),
            'phone' => $this->resource->getPhone()->toString(),
            'email' => $this->resource->getEmail()->toString(),
            'description' => $this->resource->getDescription(),
            'status' => $this->resource->getStatus()->value,
            'created_at' => $this->resource->getCreatedAt()->format('Y-m-d H:i:s'),
            'updated_at' => $this->resource->getUpdatedAt()->format('Y-m-d H:i:s'),
        ];
    }
}


