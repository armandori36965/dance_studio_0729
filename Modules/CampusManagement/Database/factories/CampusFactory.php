<?php

namespace Modules\CampusManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\CampusManagement\Infrastructure\Models\Campus;
use Illuminate\Support\Str;

/**
 * 校區工廠類別
 */
class CampusFactory extends Factory
{
    protected $model = Campus::class;

    /**
     * 定義模型的預設狀態
     */
    public function definition(): array
    {
        return [
            'id' => Str::uuid(),
            'name' => $this->faker->unique()->city() . '校區',
            'address' => $this->faker->address(),
            'phone' => $this->faker->numerify('02########'),
            'email' => $this->faker->unique()->email(),
            'description' => $this->faker->optional()->sentence(),
            'status' => $this->faker->randomElement(['active', 'inactive']),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }

    /**
     * 活躍狀態
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    /**
     * 停用狀態
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }

    /**
     * 已刪除狀態
     */
    public function deleted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'deleted',
        ]);
    }

    /**
     * 台北校區
     */
    public function taipei(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
        ]);
    }

    /**
     * 台中校區
     */
    public function taichung(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => '台中校區',
            'address' => '台中市西區台灣大道二段2號',
            'phone' => '0423456789',
            'email' => 'taichung@dance.com',
        ]);
    }

    /**
     * 高雄校區
     */
    public function kaohsiung(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => '高雄校區',
            'address' => '高雄市前金區中正路1號',
            'phone' => '0723456789',
            'email' => 'kaohsiung@dance.com',
        ]);
    }
}
