<?php

namespace Modules\UserManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\UserManagement\Infrastructure\Models\User;

/**
 * 用戶工廠類
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    /**
     * 定義模型的預設狀態
     */
    public function definition(): array
    {
        return [
            'name' => $this->generateChineseName(), // 生成中文姓名
            'email' => $this->generateEmail(), // 生成英文 email
            'email_verified_at' => now(),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'phone' => '09' . $this->faker->numberBetween(10000000, 99999999),
            'status' => 'active',
            'role' => $this->faker->randomElement(['super_admin', 'admin', 'teacher', 'student', 'parent']),
            'avatar' => null,
            'last_login_at' => $this->faker->optional()->dateTimeThisYear(),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * 配置 Faker 使用中文環境
     * 生成中文內容以符合台灣用戶需求
     */
    public function configure()
    {
        return $this->afterMaking(function (User $user) {
            // 不使用 locale 設定，避免 intl 擴展問題
            // 直接使用自定義的中文姓名生成方法
        });
    }

    /**
     * 未驗證 Email 的用戶
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * 停用的用戶
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }

    /**
     * 管理員用戶
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }

    /**
     * 教師用戶
     */
    public function teacher(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'teacher',
        ]);
    }

    /**
     * 學生用戶
     */
    public function student(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'student',
        ]);
    }

    /**
     * 生成中文姓名
     */
    private function generateChineseName(): string
    {
        $surnames = ['王', '李', '張', '劉', '陳', '楊', '黃', '趙', '吳', '周', '徐', '孫', '馬', '朱', '胡', '郭', '何', '高', '林', '羅'];
        $givenNames = ['小明', '小華', '小美', '小芳', '小強', '小偉', '小玲', '小雅', '小傑', '小婷', '小文', '小慧', '小龍', '小鳳', '小燕', '小麗', '小軍', '小紅', '小剛', '小蘭'];
        
        return $this->faker->randomElement($surnames) . $this->faker->randomElement($givenNames);
    }

    /**
     * 生成英文 email
     */
    private function generateEmail(): string
    {
        $domains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'dancestudio.com'];
        $username = 'user' . $this->faker->unique()->numberBetween(1000, 9999);
        
        return $username . '@' . $this->faker->randomElement($domains);
    }
}
