<?php

namespace Modules\AttendanceManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\AttendanceManagement\Infrastructure\Models\Attendance;

/**
 * 出勤記錄工廠
 */
class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    /**
     * 定義模型的預設狀態
     */
    public function definition(): array
    {
        return [
            'user_id' => 1,
            'course_id' => 1,
            'attendance_date' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'check_in_time' => $this->faker->optional()->time(),
            'check_out_time' => $this->faker->optional()->time(),
            'status' => $this->faker->randomElement(['present', 'absent', 'late', 'excused']),
            'notes' => $this->faker->optional()->sentence(),
            'recorded_by' => 1,
        ];
    }

    /**
     * 出席狀態
     */
    public function present(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'present',
            'check_in_time' => $this->faker->time('H:i:s', '09:30:00'),
            'check_out_time' => $this->faker->time('H:i:s', '10:30:00'),
        ]);
    }

    /**
     * 缺席狀態
     */
    public function absent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'absent',
            'check_in_time' => null,
            'check_out_time' => null,
        ]);
    }

    /**
     * 遲到狀態
     */
    public function late(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'late',
            'check_in_time' => $this->faker->time('H:i:s', '09:15:00'),
            'check_out_time' => $this->faker->time('H:i:s', '10:30:00'),
        ]);
    }

    /**
     * 請假狀態
     */
    public function excused(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'excused',
            'check_in_time' => null,
            'check_out_time' => null,
            'notes' => $this->faker->sentence(),
        ]);
    }

    /**
     * 今天的出勤記錄
     */
    public function today(): static
    {
        return $this->state(fn (array $attributes) => [
            'attendance_date' => now()->toDateString(),
        ]);
    }

    /**
     * 本週的出勤記錄
     */
    public function thisWeek(): static
    {
        return $this->state(fn (array $attributes) => [
            'attendance_date' => $this->faker->dateTimeBetween(
                now()->startOfWeek(),
                now()->endOfWeek()
            ),
        ]);
    }

    /**
     * 本月的出勤記錄
     */
    public function thisMonth(): static
    {
        return $this->state(fn (array $attributes) => [
            'attendance_date' => $this->faker->dateTimeBetween(
                now()->startOfMonth(),
                now()->endOfMonth()
            ),
        ]);
    }
}
