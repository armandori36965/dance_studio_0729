<?php

namespace Modules\Shared\Application\Exceptions;

/**
 * 查詢驗證異常
 * 當查詢驗證失敗時拋出
 */
class QueryValidationException extends ApplicationException
{
    public function __construct(
        string $message = '查詢驗證失敗',
        array $details = [],
        int $httpCode = 422,
        int $code = 0,
        \Exception $previous = null
    ) {
        parent::__construct(
            $message,
            'QUERY_VALIDATION_ERROR',
            $details,
            $httpCode,
            $code,
            $previous
        );
    }

    /**
     * 從驗證錯誤創建異常
     */
    public static function fromValidationErrors(array $errors, string $queryClass = ''): self
    {
        $details = [
            'validation_errors' => $errors,
            'query_class' => $queryClass,
            'timestamp' => now()->toISOString(),
        ];

        return new self('查詢驗證失敗', $details);
    }

    /**
     * 從缺少參數創建異常
     */
    public static function fromMissingParameters(array $missingParameters, string $queryClass = ''): self
    {
        $details = [
            'missing_parameters' => $missingParameters,
            'query_class' => $queryClass,
            'timestamp' => now()->toISOString(),
        ];

        return new self('查詢缺少必要參數', $details);
    }

    /**
     * 從無效參數創建異常
     */
    public static function fromInvalidParameter(string $parameter, $value, string $expectedType = '', string $queryClass = ''): self
    {
        $details = [
            'parameter' => $parameter,
            'value' => $value,
            'expected_type' => $expectedType,
            'query_class' => $queryClass,
            'timestamp' => now()->toISOString(),
        ];

        return new self("參數 {$parameter} 的值無效", $details);
    }

    /**
     * 從分頁參數創建異常
     */
    public static function fromInvalidPagination(int $page, int $perPage, string $queryClass = ''): self
    {
        $details = [
            'page' => $page,
            'per_page' => $perPage,
            'query_class' => $queryClass,
            'timestamp' => now()->toISOString(),
        ];

        return new self('分頁參數無效', $details);
    }

    /**
     * 從排序參數創建異常
     */
    public static function fromInvalidSorting(string $sortBy, string $sortOrder, array $allowedFields = [], string $queryClass = ''): self
    {
        $details = [
            'sort_by' => $sortBy,
            'sort_order' => $sortOrder,
            'allowed_fields' => $allowedFields,
            'query_class' => $queryClass,
            'timestamp' => now()->toISOString(),
        ];

        return new self('排序參數無效', $details);
    }

    /**
     * 從過濾參數創建異常
     */
    public static function fromInvalidFilter(string $filter, $value, array $allowedFilters = [], string $queryClass = ''): self
    {
        $details = [
            'filter' => $filter,
            'value' => $value,
            'allowed_filters' => $allowedFilters,
            'query_class' => $queryClass,
            'timestamp' => now()->toISOString(),
        ];

        return new self('過濾參數無效', $details);
    }
}
