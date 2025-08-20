<?php

namespace Modules\Shared\Infrastructure\Security;

use Illuminate\Support\Facades\Crypt;

/**
 * 資料加密服務
 * 提供 AES-256 加密功能保護敏感資料
 */
class DataEncryptionService
{
    /**
     * 加密資料
     */
    public function encrypt(string $data): string
    {
        return Crypt::encryptString($data);
    }

    /**
     * 解密資料
     */
    public function decrypt(string $encryptedData): string
    {
        return Crypt::decryptString($encryptedData);
    }

    /**
     * 加密 Email
     */
    public function encryptEmail(string $email): string
    {
        return $this->encrypt($email);
    }

    /**
     * 解密 Email
     */
    public function decryptEmail(string $encryptedEmail): string
    {
        return $this->decrypt($encryptedEmail);
    }

    /**
     * 加密電話號碼
     */
    public function encryptPhone(string $phone): string
    {
        return $this->encrypt($phone);
    }

    /**
     * 解密電話號碼
     */
    public function decryptPhone(string $encryptedPhone): string
    {
        return $this->decrypt($encryptedPhone);
    }

    /**
     * 加密身份證號
     */
    public function encryptIdNumber(string $idNumber): string
    {
        return $this->encrypt($idNumber);
    }

    /**
     * 解密身份證號
     */
    public function decryptIdNumber(string $encryptedIdNumber): string
    {
        return $this->decrypt($encryptedIdNumber);
    }
}
