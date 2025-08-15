<?php

namespace Modules\Shared\Domain\Exceptions;

/**
 * 驗證異常
 * 當資料驗證失敗時拋出
 */
class ValidationException extends DomainException
{
    public function __construct(
        string $message = '資料驗證失敗',
        string $errorCode = 'VALIDATION_FAILED',
        array $details = [],
        int $statusCode = 422
    ) {
        parent::__construct($message, $errorCode, $details, $statusCode);
    }

    /**
     * 創建欄位驗證失敗異常
     */
    public static function invalidField(string $field, string $reason, array $context = []): self
    {
        return new self(
            "欄位 {$field} 驗證失敗：{$reason}",
            'INVALID_FIELD',
            array_merge($context, [
                'field' => $field,
                'reason' => $reason
            ]),
            422
        );
    }

    /**
     * 創建必填欄位缺失異常
     */
    public static function missingRequiredField(string $field, array $context = []): self
    {
        return new self(
            "必填欄位缺失：{$field}",
            'MISSING_REQUIRED_FIELD',
            array_merge($context, ['field' => $field]),
            422
        );
    }

    /**
     * 創建格式錯誤異常
     */
    public static function invalidFormat(string $field, string $expectedFormat, array $context = []): self
    {
        return new self(
            "欄位 {$field} 格式錯誤，期望格式：{$expectedFormat}",
            'INVALID_FORMAT',
            array_merge($context, [
                'field' => $field,
                'expected_format' => $expectedFormat
            ]),
            422
        );
    }

    /**
     * 創建長度錯誤異常
     */
    public static function invalidLength(string $field, int $min, int $max, array $context = []): self
    {
        return new self(
            "欄位 {$field} 長度錯誤，應在 {$min} 到 {$max} 之間",
            'INVALID_LENGTH',
            array_merge($context, [
                'field' => $field,
                'min' => $min,
                'max' => $max
            ]),
            422
        );
    }

    /**
     * 創建範圍錯誤異常
     */
    public static function invalidRange(string $field, $min, $max, array $context = []): self
    {
        return new self(
            "欄位 {$field} 值超出範圍，應在 {$min} 到 {$max} 之間",
            'INVALID_RANGE',
            array_merge($context, [
                'field' => $field,
                'min' => $min,
                'max' => $max
            ]),
            422
        );
    }

    /**
     * 創建唯一性違反異常
     */
    public static function duplicateValue(string $field, $value, array $context = []): self
    {
        return new self(
            "欄位 {$field} 的值 {$value} 已存在",
            'DUPLICATE_VALUE',
            array_merge($context, [
                'field' => $field,
                'value' => $value
            ]),
            422
        );
    }

    /**
     * 創建關聯不存在異常
     */
    public static function relatedRecordNotFound(string $field, $value, string $relatedModel, array $context = []): self
    {
        return new self(
            "關聯記錄不存在：{$relatedModel} 中找不到 {$field} = {$value}",
            'RELATED_RECORD_NOT_FOUND',
            array_merge($context, [
                'field' => $field,
                'value' => $value,
                'related_model' => $relatedModel
            ]),
            422
        );
    }
}
