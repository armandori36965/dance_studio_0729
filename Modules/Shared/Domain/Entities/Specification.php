<?php

namespace Modules\Shared\Domain\Entities;

/**
 * 規格基類
 * 用於業務規則檢查
 */
abstract class Specification
{
    /**
     * 檢查是否滿足規格
     */
    abstract public function isSatisfiedBy($candidate): bool;
    
    /**
     * 與其他規格進行 AND 操作
     */
    public function and(Specification $specification): AndSpecification
    {
        return new AndSpecification($this, $specification);
    }
    
    /**
     * 與其他規格進行 OR 操作
     */
    public function or(Specification $specification): OrSpecification
    {
        return new OrSpecification($this, $specification);
    }
    
    /**
     * 規格的 NOT 操作
     */
    public function not(): NotSpecification
    {
        return new NotSpecification($this);
    }
}

/**
 * AND 規格
 */
class AndSpecification extends Specification
{
    public function __construct(
        private Specification $left,
        private Specification $right
    ) {}
    
    public function isSatisfiedBy($candidate): bool
    {
        return $this->left->isSatisfiedBy($candidate) && 
               $this->right->isSatisfiedBy($candidate);
    }
}

/**
 * OR 規格
 */
class OrSpecification extends Specification
{
    public function __construct(
        private Specification $left,
        private Specification $right
    ) {}
    
    public function isSatisfiedBy($candidate): bool
    {
        return $this->left->isSatisfiedBy($candidate) || 
               $this->right->isSatisfiedBy($candidate);
    }
}

/**
 * NOT 規格
 */
class NotSpecification extends Specification
{
    public function __construct(
        private Specification $specification
    ) {}
    
    public function isSatisfiedBy($candidate): bool
    {
        return !$this->specification->isSatisfiedBy($candidate);
    }
}
