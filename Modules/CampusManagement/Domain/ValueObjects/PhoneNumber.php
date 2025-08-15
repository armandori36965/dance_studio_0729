<?php

namespace Modules\CampusManagement\Domain\ValueObjects;

use Modules\CampusManagement\Domain\Exceptions\InvalidPhoneNumberException;

/**
 * 電話號碼值物件
 * 封裝電話號碼的業務邏輯和驗證
 */
class PhoneNumber
{
    private string $value;

    public function __construct(string $value)
    {
        $this->validate($value);
        $this->value = trim($value);
    }

    /**
     * 驗證電話號碼
     */
    private function validate(string $value): void
    {
        $value = trim($value);
        
        if (empty($value)) {
            throw new InvalidPhoneNumberException('電話號碼不能為空');
        }

        // 支援的電話號碼格式：
        // 1. 台灣市話：02-1234-5678, 03-1234-5678, 04-1234-5678, 05-1234-5678, 06-1234-5678, 07-1234-5678, 08-1234-5678
        // 2. 台灣手機：0912-345-678, 0923-456-789
        // 3. 國際格式：+886-912-345-678, +886-2-1234-5678
        // 4. 純數字格式：0912345678, 0212345678
        
        // 移除所有空白字符
        $cleanValue = preg_replace('/\s+/', '', $value);
        
        // 檢查是否包含非法字符（只允許數字、+、-、()）
        if (preg_match('/[^0-9+\-()]/', $cleanValue)) {
            throw new InvalidPhoneNumberException('電話號碼包含非法字符');
        }

        // 提取純數字進行驗證
        $numbers = preg_replace('/[^0-9]/', '', $cleanValue);
        
        // 驗證台灣電話號碼格式
        if (!$this->isValidTaiwanPhoneNumber($numbers, $cleanValue)) {
            throw new InvalidPhoneNumberException('電話號碼格式無效，請使用正確的台灣電話號碼格式');
        }
    }

    /**
     * 驗證台灣電話號碼格式
     */
    private function isValidTaiwanPhoneNumber(string $numbers, string $originalValue): bool
    {
        // 如果包含國際碼 +886
        if (strpos($originalValue, '+886') === 0) {
            $localNumbers = substr($numbers, 3); // 移除886
            // 對於國際格式，需要加上0來驗證本地號碼
            $localNumbers = '0' . $localNumbers;
            return $this->validateLocalNumber($localNumbers);
        }
        
        // 直接驗證本地號碼
        return $this->validateLocalNumber($numbers);
    }

    /**
     * 驗證本地電話號碼
     */
    private function validateLocalNumber(string $numbers): bool
    {
        $length = strlen($numbers);
        
        // 手機號碼：10位數字，以09開頭
        if ($length === 10 && substr($numbers, 0, 2) === '09') {
            return true;
        }
        
        // 市話號碼：8-10位數字，以02-08開頭
        if ($length >= 8 && $length <= 10) {
            $areaCode = substr($numbers, 0, 2);
            $validAreaCodes = ['02', '03', '04', '05', '06', '07', '08'];
            
            if (in_array($areaCode, $validAreaCodes)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * 取得電話號碼值
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * 格式化電話號碼顯示
     */
    public function formatted(): string
    {
        // 移除所有非數字字符
        $numbers = preg_replace('/[^0-9]/', '', $this->value);
        
        // 如果包含國際碼，格式化本地號碼部分
        if (strpos($this->value, '+886') === 0) {
            $localNumbers = '0' . substr($numbers, 3); // 移除886並加上0
            return $this->formatLocalNumber($localNumbers);
        }
        
        // 格式化本地號碼
        return $this->formatLocalNumber($numbers);
    }

    /**
     * 格式化本地電話號碼
     */
    private function formatLocalNumber(string $numbers): string
    {
        $length = strlen($numbers);
        
        // 手機號碼格式：0912-345-678
        if ($length === 10 && substr($numbers, 0, 2) === '09') {
            return substr($numbers, 0, 4) . '-' . substr($numbers, 4, 3) . '-' . substr($numbers, 7);
        }
        
        // 市話格式：02-1234-5678
        if ($length >= 8 && $length <= 10) {
            $areaCode = substr($numbers, 0, 2);
            $validAreaCodes = ['02', '03', '04', '05', '06', '07', '08'];
            
            if (in_array($areaCode, $validAreaCodes)) {
                if ($length === 8) {
                    return substr($numbers, 0, 2) . '-' . substr($numbers, 2, 3) . '-' . substr($numbers, 5);
                } else {
                    return substr($numbers, 0, 2) . '-' . substr($numbers, 2, 4) . '-' . substr($numbers, 6);
                }
            }
        }
        
        return $this->value;
    }

    /**
     * 取得國際格式電話號碼
     */
    public function internationalFormat(): string
    {
        $numbers = preg_replace('/[^0-9]/', '', $this->value);
        
        // 如果已經是國際格式
        if (strpos($this->value, '+886') === 0) {
            return $this->value;
        }
        
        // 轉換為國際格式
        if (substr($numbers, 0, 1) === '0') {
            return '+886' . substr($numbers, 1);
        }
        
        return '+886' . $numbers;
    }

    /**
     * 比較兩個電話號碼是否相等
     */
    public function equals(PhoneNumber $other): bool
    {
        // 比較標準化後的數字
        $thisNumbers = preg_replace('/[^0-9]/', '', $this->value);
        $otherNumbers = preg_replace('/[^0-9]/', '', $other->value);
        
        return $thisNumbers === $otherNumbers;
    }

    /**
     * 轉換為字串
     */
    public function __toString(): string
    {
        return $this->value;
    }
}
