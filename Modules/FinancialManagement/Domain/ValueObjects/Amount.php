<?php

namespace Modules\FinancialManagement\Domain\ValueObjects;

use Modules\Shared\Domain\Exceptions\InvalidOperationException;

/**
 * 金額值物件
 */
class Amount
{
    private float $value;
    private string $currency;

    public function __construct(float $value, string $currency = 'TWD')
    {
        if ($value < 0) {
            throw new InvalidOperationException('金額不能為負數');
        }

        if (empty($currency)) {
            throw new InvalidOperationException('貨幣代碼不能為空');
        }

        $this->value = $value;
        $this->currency = strtoupper($currency);
    }

    public function getValue(): float
    {
        return $this->value;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function add(Amount $other): Amount
    {
        if ($this->currency !== $other->currency) {
            throw new InvalidOperationException('無法相加不同貨幣的金額');
        }

        return new Amount($this->value + $other->value, $this->currency);
    }

    public function subtract(Amount $other): Amount
    {
        if ($this->currency !== $other->currency) {
            throw new InvalidOperationException('無法相減不同貨幣的金額');
        }

        $result = $this->value - $other->value;
        if ($result < 0) {
            throw new InvalidOperationException('減法結果不能為負數');
        }

        return new Amount($result, $this->currency);
    }

    public function multiply(float $factor): Amount
    {
        if ($factor < 0) {
            throw new InvalidOperationException('乘數不能為負數');
        }

        return new Amount($this->value * $factor, $this->currency);
    }

    public function equals(Amount $other): bool
    {
        return $this->value === $other->value && $this->currency === $other->currency;
    }

    public function isZero(): bool
    {
        return $this->value === 0.0;
    }

    public function isPositive(): bool
    {
        return $this->value > 0;
    }

    public function format(): string
    {
        return number_format($this->value, 2) . ' ' . $this->currency;
    }

    public function __toString(): string
    {
        return $this->format();
    }
}
