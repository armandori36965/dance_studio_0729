<?php

namespace Modules\CampusManagement\Domain\Exceptions;

use Exception;
use Illuminate\Support\Facades\Log;

/**
 * CampusManagement 模組基礎異常類別
 */
abstract class CampusManagementException extends Exception
{
    protected string $errorCode;
    protected array $context;
    protected string $module = 'CampusManagement';

    public function __construct(
        string $message = '',
        string $errorCode = 'CAMPUS_MANAGEMENT_ERROR',
        array $context = [],
        int $code = 0,
        ?Exception $previous = null
    ) {
        parent::__construct($message, $code, $previous);
        $this->errorCode = $errorCode;
        $this->context = $context;
    }

    /**
     * 取得錯誤代碼
     */
    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    /**
     * 取得錯誤上下文
     */
    public function getContext(): array
    {
        return $this->context;
    }

    /**
     * 取得模組名稱
     */
    public function getModule(): string
    {
        return $this->module;
    }

    /**
     * 取得詳細錯誤訊息
     */
    public function getDetailedMessage(): string
    {
        $message = $this->getMessage();
        
        if (!empty($this->context)) {
            $message .= ' (上下文: ' . json_encode($this->context, JSON_UNESCAPED_UNICODE) . ')';
        }
        
        return $message;
    }

    /**
     * 轉換為陣列格式
     */
    public function toArray(): array
    {
        return [
            'module' => $this->module,
            'error_code' => $this->errorCode,
            'message' => $this->getMessage(),
            'context' => $this->context,
            'detailed_message' => $this->getDetailedMessage(),
            'file' => $this->getFile(),
            'line' => $this->getLine(),
        ];
    }

    /**
     * 記錄錯誤日誌
     */
    public function logError(): void
    {
        Log::error("CampusManagement Exception: {$this->getMessage()}", [
            'error_code' => $this->errorCode,
            'context' => $this->context,
            'file' => $this->getFile(),
            'line' => $this->getLine(),
            'trace' => $this->getTraceAsString(),
        ]);
    }
}
