<?php

namespace Modules\Shared\Domain\Exceptions;

use Exception;

/**
 * 領域異常基類
 * 所有領域異常都應該繼承此類
 */
abstract class DomainException extends Exception
{
    /**
     * 錯誤代碼
     */
    protected string $errorCode;
    
    /**
     * 錯誤詳情
     */
    protected array $details = [];
    
    public function __construct(
        string $message = '',
        string $errorCode = '',
        array $details = [],
        int $code = 0,
        ?Exception $previous = null
    ) {
        parent::__construct($message, $code, $previous);
        $this->errorCode = $errorCode;
        $this->details = $details;
    }
    
    /**
     * 獲取錯誤代碼
     */
    public function getErrorCode(): string
    {
        return $this->errorCode;
    }
    
    /**
     * 獲取錯誤詳情
     */
    public function getDetails(): array
    {
        return $this->details;
    }
}
