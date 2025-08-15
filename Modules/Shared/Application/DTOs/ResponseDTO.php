<?php

namespace Modules\Shared\Application\DTOs;

/**
 * 回應 DTO
 * 用於標準化 API 回應格式
 */
class ResponseDTO extends BaseDTO
{
    public function __construct(
        public readonly bool $success,
        public readonly string $message,
        public readonly mixed $data = null,
        public readonly array $errors = [],
        public readonly int $code = 200
    ) {}
    
    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'message' => $this->message,
            'data' => $this->data,
            'errors' => $this->errors,
            'code' => $this->code,
        ];
    }
    
    /**
     * 從陣列創建 DTO
     */
    public static function fromArray(array $data): static
    {
        return new static(
            success: $data['success'] ?? false,
            message: $data['message'] ?? '',
            data: $data['data'] ?? null,
            errors: $data['errors'] ?? [],
            code: $data['code'] ?? 200
        );
    }
    
    /**
     * 創建成功回應
     */
    public static function success(string $message, mixed $data = null): static
    {
        return new static(true, $message, $data);
    }
    
    /**
     * 創建失敗回應
     */
    public static function error(string $message, array $errors = [], int $code = 400): static
    {
        return new static(false, $message, null, $errors, $code);
    }
}
