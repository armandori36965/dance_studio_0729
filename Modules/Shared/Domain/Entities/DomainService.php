<?php

namespace Modules\Shared\Domain\Entities;

/**
 * 領域服務基類
 * 所有領域服務都應該繼承此類
 */
abstract class DomainService
{
    /**
     * 領域服務應該包含複雜的業務邏輯
     * 這些邏輯不屬於單個實體或聚合
     */
    
    /**
     * 驗證業務規則
     */
    abstract protected function validateBusinessRules(): bool;
    
    /**
     * 執行領域服務邏輯
     */
    abstract public function execute(): mixed;
}
