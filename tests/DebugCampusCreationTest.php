<?php

namespace Tests;

use Tests\TestCase;
use Modules\UserManagement\Infrastructure\Models\User;
use Spatie\Permission\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DebugCampusCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_debug_campus_creation(): void
    {
        // 創建權限
        $permissions = [
            'campusmanagement.view',
            'campusmanagement.create',
            'campusmanagement.update',
            'campusmanagement.delete'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // 創建用戶並分配權限
        $user = User::factory()->create();
        foreach ($permissions as $permission) {
            $user->givePermissionTo($permission);
        }

        $this->actingAs($user);

        $campusData = [
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區'
        ];

        $response = $this->post('/campusmanagement/campuses', $campusData);

        echo "狀態碼: " . $response->status() . "\n";
        echo "響應內容: " . $response->content() . "\n";

        if ($response->status() !== 200) {
            $this->fail("校區創建失敗，狀態碼: {$response->status()}");
        }

        $this->assertTrue(true);
    }
}
