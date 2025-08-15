<?php

namespace Modules\Shared\Application\Exceptions;

use Exception;

/**
 * 應用異常基類
 * 所有應用層異常都應該繼承此類
 */
abstract class ApplicationException extends Exception
{
    protected string $errorCode;
    protected array $details;
    protected int $httpCode;

    public function __construct(
        string $message = '',
        string $errorCode = 'APPLICATION_ERROR',
        array $details = [],
        int $httpCode = 400,
        int $code = 0,
        Exception $previous = null
    ) {
        parent::__construct($message, $code, $previous);
        
        $this->errorCode = $errorCode;
        $this->details = $details;
        $this->httpCode = $httpCode;
    }

    /**
     * 獲取錯誤代碼
     */
    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    /**
     * 獲取詳細資訊
     */
    public function getDetails(): array
    {
        return $this->details;
    }

    /**
     * 獲取 HTTP 狀態碼
     */
    public function getHttpCode(): int
    {
        return $this->httpCode;
    }

    /**
     * 轉換為陣列
     */
    public function toArray(): array
    {
        return [
            'message' => $this->getMessage(),
            'error_code' => $this->errorCode,
            'details' => $this->details,
            'http_code' => $this->httpCode,
            'file' => $this->getFile(),
            'line' => $this->getLine(),
        ];
    }

    /**
     * 轉換為 JSON
     */
    public function toJson(): string
    {
        return json_encode($this->toArray(), JSON_UNESCAPED_UNICODE);
    }
}
