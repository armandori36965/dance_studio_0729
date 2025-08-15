<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\Modules\UserManagement\Infrastructure\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * 配置 Faker 使用中文環境
     * 生成中文內容以符合台灣用戶需求
     */
    public function configure()
    {
        return $this->afterMaking(function ($user) {
            // 不使用 locale 設定，避免 intl 擴展問題
            // 直接使用自定義的中文姓名生成方法
        });
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->generateChineseName(), // 生成中文姓名
            'email' => $this->generateEmail(), // 生成英文 email
            'password' => bcrypt('password123'),
            'role' => 'student',
            'status' => 'active',
        ];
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
