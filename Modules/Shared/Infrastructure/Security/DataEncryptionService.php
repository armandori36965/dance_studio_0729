<?php

namespace Modules\Shared\Infrastructure\Security;

use Illuminate\Support\Facades\Crypt;
use Modules\Shared\Domain\Exceptions\DomainException;

/**
 * AES-256 資料加密服務
 * 用於加密敏感資料（如用戶 Email、付款資訊等）
 */
class DataEncryptionService
{
    /**
     * 加密資料
     */
    public function encrypt(string $data): string
    {
        try {
            return Crypt::encryptString($data);
        } catch (\Exception $e) {
            throw new DomainException(
                '資料加密失敗',
                'ENCRYPTION_FAILED',
                ['error' => $e->getMessage()],
                500
            );
        }
    }

    /**
     * 解密資料
     */
    public function decrypt(string $encryptedData): string
    {
        try {
            return Crypt::decryptString($encryptedData);
        } catch (\Exception $e) {
            throw new DomainException(
                '資料解密失敗',
                'DECRYPTION_FAILED',
                ['error' => $e->getMessage()],
                500
            );
        }
    }

    /**
     * 加密陣列資料
     */
    public function encryptArray(array $data): array
    {
        $encrypted = [];
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $encrypted[$key] = $this->encrypt($value);
            } else {
                $encrypted[$key] = $value;
            }
        }
        return $encrypted;
    }

    /**
     * 解密陣列資料
     */
    public function decryptArray(array $encryptedData): array
    {
        $decrypted = [];
        foreach ($encryptedData as $key => $value) {
            if (is_string($value)) {
                try {
                    $decrypted[$key] = $this->decrypt($value);
                } catch (DomainException $e) {
                    // 如果解密失敗，保持原值（可能不是加密資料）
                    $decrypted[$key] = $value;
                }
            } else {
                $decrypted[$key] = $value;
            }
        }
        return $decrypted;
    }

    /**
     * 檢查資料是否已加密
     */
    public function isEncrypted(string $data): bool
    {
        try {
            $this->decrypt($data);
            return true;
        } catch (DomainException $e) {
            return false;
        }
    }

    /**
     * 安全地加密敏感欄位
     */
    public function encryptSensitiveField(string $field, string $value): string
    {
        // 檢查是否為敏感欄位
        $sensitiveFields = ['email', 'phone', 'address', 'credit_card', 'password'];
        
        if (in_array(strtolower($field), $sensitiveFields)) {
            return $this->encrypt($value);
        }
        
        return $value;
    }

    /**
     * 安全地解密敏感欄位
     */
    public function decryptSensitiveField(string $field, string $value): string
    {
        // 檢查是否為敏感欄位
        $sensitiveFields = ['email', 'phone', 'address', 'credit_card', 'password'];
        
        if (in_array(strtolower($field), $sensitiveFields) && $this->isEncrypted($value)) {
            return $this->decrypt($value);
        }
        
        return $value;
    }
}
