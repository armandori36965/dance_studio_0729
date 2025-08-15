<?php

namespace Modules\Shared\Infrastructure\Services;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Shared\Domain\Exceptions\DomainException;

/**
 * 驗證服務
 * 提供共用驗證邏輯
 */
class ValidationService
{
    /**
     * 驗證資料
     */
    public function validate(array $data, array $rules, array $messages = [], array $attributes = []): array
    {
        $validator = Validator::make($data, $rules, $messages, $attributes);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }

    /**
     * 驗證並返回錯誤
     */
    public function validateWithErrors(array $data, array $rules, array $messages = [], array $attributes = []): array
    {
        $validator = Validator::make($data, $rules, $messages, $attributes);

        if ($validator->fails()) {
            return [
                'valid' => false,
                'errors' => $validator->errors()->toArray()
            ];
        }

        return [
            'valid' => true,
            'data' => $validator->validated()
        ];
    }

    /**
     * 驗證 Email 格式
     */
    public function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * 驗證手機號碼格式
     */
    public function validatePhone(string $phone): bool
    {
        // 台灣手機號碼格式：09xxxxxxxx
        return preg_match('/^09\d{8}$/', $phone) === 1;
    }

    /**
     * 驗證身份證字號
     */
    public function validateIdNumber(string $idNumber): bool
    {
        // 台灣身份證字號格式：A123456789
        return preg_match('/^[A-Z][12]\d{8}$/', $idNumber) === 1;
    }

    /**
     * 驗證密碼強度
     */
    public function validatePasswordStrength(string $password): array
    {
        $checks = [
            'length' => strlen($password) >= 8,
            'uppercase' => preg_match('/[A-Z]/', $password) === 1,
            'lowercase' => preg_match('/[a-z]/', $password) === 1,
            'number' => preg_match('/\d/', $password) === 1,
            'special' => preg_match('/[^A-Za-z0-9]/', $password) === 1,
        ];

        $score = array_sum($checks);
        $strength = $this->getPasswordStrength($score);

        return [
            'valid' => $score >= 4,
            'score' => $score,
            'strength' => $strength,
            'checks' => $checks
        ];
    }

    /**
     * 獲取密碼強度等級
     */
    private function getPasswordStrength(int $score): string
    {
        if ($score <= 2) return 'weak';
        if ($score <= 3) return 'medium';
        if ($score <= 4) return 'strong';
        return 'very_strong';
    }

    /**
     * 驗證日期格式
     */
    public function validateDate(string $date, string $format = 'Y-m-d'): bool
    {
        $d = \DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    /**
     * 驗證日期範圍
     */
    public function validateDateRange(string $startDate, string $endDate, string $format = 'Y-m-d'): bool
    {
        if (!$this->validateDate($startDate, $format) || !$this->validateDate($endDate, $format)) {
            return false;
        }

        $start = \DateTime::createFromFormat($format, $startDate);
        $end = \DateTime::createFromFormat($format, $endDate);

        return $start <= $end;
    }

    /**
     * 驗證檔案大小
     */
    public function validateFileSize(int $size, int $maxSize): bool
    {
        return $size <= $maxSize;
    }

    /**
     * 驗證檔案類型
     */
    public function validateFileType(string $filename, array $allowedTypes): bool
    {
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return in_array($extension, $allowedTypes);
    }

    /**
     * 驗證 URL 格式
     */
    public function validateUrl(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * 驗證 IP 地址
     */
    public function validateIp(string $ip): bool
    {
        return filter_var($ip, FILTER_VALIDATE_IP) !== false;
    }

    /**
     * 驗證數字範圍
     */
    public function validateNumberRange(float $number, float $min, float $max): bool
    {
        return $number >= $min && $number <= $max;
    }

    /**
     * 驗證字串長度
     */
    public function validateStringLength(string $string, int $min, int $max): bool
    {
        $length = mb_strlen($string, 'UTF-8');
        return $length >= $min && $length <= $max;
    }

    /**
     * 驗證必填欄位
     */
    public function validateRequired(array $data, array $requiredFields): array
    {
        $missing = [];
        
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                $missing[] = $field;
            }
        }

        return [
            'valid' => empty($missing),
            'missing' => $missing
        ];
    }

    /**
     * 驗證唯一性
     */
    public function validateUnique(string $table, string $column, $value, $ignoreId = null): bool
    {
        $query = DB::table($table)->where($column, $value);
        
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->count() === 0;
    }

    /**
     * 驗證存在性
     */
    public function validateExists(string $table, string $column, $value): bool
    {
        return DB::table($table)->where($column, $value)->exists();
    }

    /**
     * 清理和過濾資料
     */
    public function sanitize(array $data, array $allowedFields = []): array
    {
        if (empty($allowedFields)) {
            return $data;
        }

        return array_intersect_key($data, array_flip($allowedFields));
    }

    /**
     * 轉義 HTML 內容
     */
    public function escapeHtml(string $content): string
    {
        return htmlspecialchars($content, ENT_QUOTES, 'UTF-8');
    }

    /**
     * 移除 XSS 攻擊
     */
    public function removeXss(string $content): string
    {
        // 移除危險的 HTML 標籤
        $content = preg_replace('/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/mi', '', $content);
        $content = preg_replace('/<iframe\b[^<]*(?:(?!<\/iframe>)<[^<]*)*<\/iframe>/mi', '', $content);
        $content = preg_replace('/<object\b[^<]*(?:(?!<\/object>)<[^<]*)*<\/object>/mi', '', $content);
        $content = preg_replace('/<embed\b[^<]*(?:(?!<\/embed>)<[^<]*)*<\/embed>/mi', '', $content);

        return $content;
    }

    /**
     * 驗證 JSON 格式
     */
    public function validateJson(string $json): bool
    {
        json_decode($json);
        return json_last_error() === JSON_ERROR_NONE;
    }

    /**
     * 驗證信用卡號碼（Luhn 演算法）
     */
    public function validateCreditCard(string $cardNumber): bool
    {
        $cardNumber = preg_replace('/\D/', '', $cardNumber);
        
        if (strlen($cardNumber) < 13 || strlen($cardNumber) > 19) {
            return false;
        }

        $sum = 0;
        $length = strlen($cardNumber);
        $parity = $length % 2;

        for ($i = 0; $i < $length; $i++) {
            $digit = $cardNumber[$i];
            
            if ($i % 2 == $parity) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }
            
            $sum += $digit;
        }

        return $sum % 10 == 0;
    }

    /**
     * 獲取驗證規則
     */
    public function getCommonRules(): array
    {
        return [
            'email' => 'required|email|max:255',
            'password' => 'required|min:8|max:255',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:active,inactive,pending',
            'sort_order' => 'nullable|integer|min:0',
            'file' => 'nullable|file|max:10240', // 10MB
            'image' => 'nullable|image|max:5120', // 5MB
        ];
    }

    /**
     * 獲取自定義驗證訊息
     */
    public function getCommonMessages(): array
    {
        return [
            'required' => ':attribute 為必填欄位',
            'email' => ':attribute 格式不正確',
            'min' => ':attribute 最少需要 :min 個字元',
            'max' => ':attribute 最多只能 :max 個字元',
            'string' => ':attribute 必須為字串',
            'integer' => ':attribute 必須為整數',
            'in' => ':attribute 的值不正確',
            'file' => ':attribute 必須為檔案',
            'image' => ':attribute 必須為圖片檔案',
        ];
    }
}
