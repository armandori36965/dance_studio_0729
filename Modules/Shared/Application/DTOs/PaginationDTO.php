<?php

namespace Modules\Shared\Application\DTOs;

/**
 * 分頁 DTO
 * 用於處理分頁資料
 */
class PaginationDTO extends BaseDTO
{
    public function __construct(
        public readonly array $data,
        public readonly int $currentPage,
        public readonly int $perPage,
        public readonly int $total,
        public readonly int $lastPage,
        public readonly int $from,
        public readonly int $to
    ) {}
    
    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'data' => $this->data,
            'current_page' => $this->currentPage,
            'per_page' => $this->perPage,
            'total' => $this->total,
            'last_page' => $this->lastPage,
            'from' => $this->from,
            'to' => $this->to,
            'has_more_pages' => $this->currentPage < $this->lastPage,
        ];
    }
    
    /**
     * 從陣列創建 DTO
     */
    public static function fromArray(array $data): static
    {
        return new static(
            data: $data['data'] ?? [],
            currentPage: $data['current_page'] ?? 1,
            perPage: $data['per_page'] ?? 15,
            total: $data['total'] ?? 0,
            lastPage: $data['last_page'] ?? 1,
            from: $data['from'] ?? 0,
            to: $data['to'] ?? 0
        );
    }
    
    /**
     * 檢查是否有更多頁面
     */
    public function hasMorePages(): bool
    {
        return $this->currentPage < $this->lastPage;
    }
    
    /**
     * 檢查是否有資料
     */
    public function hasData(): bool
    {
        return !empty($this->data);
    }
}
