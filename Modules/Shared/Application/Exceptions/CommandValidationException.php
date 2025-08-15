<?php

namespace Modules\Shared\Application\Exceptions;

/**
 * 命令驗證異常
 * 當命令驗證失敗時拋出
 */
class CommandValidationException extends ApplicationException
{
    public function __construct(
        string $message = '命令驗證失敗',
        array $details = [],
        int $httpCode = 422,
        int $code = 0,
        \Exception $previous = null
    ) {
        parent::__construct(
            $message,
            'COMMAND_VALIDATION_ERROR',
            $details,
            $httpCode,
            $code,
            $previous
        );
    }

    /**
     * 從驗證錯誤創建異常
     */
    public static function fromValidationErrors(array $errors, string $commandClass = ''): self
    {
        $details = [
            'validation_errors' => $errors,
            'command_class' => $commandClass,
            'timestamp' => now()->toISOString(),
        ];

        return new self('命令驗證失敗', $details);
    }

    /**
     * 從缺少欄位創建異常
     */
    public static function fromMissingFields(array $missingFields, string $commandClass = ''): self
    {
        $details = [
            'missing_fields' => $missingFields,
            'command_class' => $commandClass,
            'timestamp' => now()->toISOString(),
        ];

        return new self('命令缺少必要欄位', $details);
    }

    /**
     * 從無效值創建異常
     */
    public static function fromInvalidValue(string $field, $value, string $expectedType = '', string $commandClass = ''): self
    {
        $details = [
            'field' => $field,
            'value' => $value,
            'expected_type' => $expectedType,
            'command_class' => $commandClass,
            'timestamp' => now()->toISOString(),
        ];

        return new self("欄位 {$field} 的值無效", $details);
    }
}
