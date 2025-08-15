<?php

namespace Modules\CampusManagement\Tests\Feature;

use Tests\TestCase;
use Modules\UserManagement\Infrastructure\Models\User;
use Modules\CampusManagement\Infrastructure\Models\Campus;
use Spatie\Permission\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * 邊界條件測試
 * 測試系統在極端情況下的行為
 */
class BoundaryConditionsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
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
        $this->user = User::factory()->create();
        $this->user->givePermissionTo($permissions);
    }

    /**
     * 測試極長校區名稱
     */
    public function test_extremely_long_campus_name(): void
    {
        $this->actingAs($this->user);

        $longName = str_repeat('A', 101); // 超過100字符限制

        $campusData = [
            'name' => $longName,
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區'
        ];

        $response = $this->post('/campusmanagement/campuses', $campusData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    /**
     * 測試極短校區名稱
     */
    public function test_extremely_short_campus_name(): void
    {
        $this->actingAs($this->user);

        $campusData = [
            'name' => 'A', // 少於2字符
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區'
        ];

        $response = $this->post('/campusmanagement/campuses', $campusData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    /**
     * 測試極長地址
     */
    public function test_extremely_long_address(): void
    {
        $this->actingAs($this->user);

        $longAddress = str_repeat('A', 501); // 超過500字符限制

        $campusData = [
            'name' => '台北校區',
            'address' => $longAddress,
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區'
        ];

        $response = $this->post('/campusmanagement/campuses', $campusData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['address']);
    }

    /**
     * 測試極短地址
     */
    public function test_extremely_short_address(): void
    {
        $this->actingAs($this->user);

        $campusData = [
            'name' => '台北校區',
            'address' => '台北', // 少於5字符
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區'
        ];

        $response = $this->post('/campusmanagement/campuses', $campusData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['address']);
    }

    /**
     * 測試極長描述
     */
    public function test_extremely_long_description(): void
    {
        $this->actingAs($this->user);

        $longDescription = str_repeat('A', 1001); // 超過1000字符限制

        $campusData = [
            'name' => '台北校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => $longDescription
        ];

        $response = $this->post('/campusmanagement/campuses', $campusData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['description']);
    }

    /**
     * 測試特殊字符在校區名稱中
     */
    public function test_special_characters_in_campus_name(): void
    {
        $this->actingAs($this->user);

        $campusData = [
            'name' => '台北校區!@#$%^&*()',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區'
        ];

        $response = $this->post('/campusmanagement/campuses', $campusData);

        // 特殊字符應該被允許
        $response->assertStatus(200);
    }

    /**
     * 測試SQL注入嘗試
     */
    public function test_sql_injection_attempt(): void
    {
        $this->actingAs($this->user);

        $campusData = [
            'name' => "'; DROP TABLE campuses; --",
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區'
        ];

        $response = $this->post('/campusmanagement/campuses', $campusData);

        // 應該被當作普通字符串處理
        $response->assertStatus(200);
        
        // 驗證資料庫中確實有這個記錄
        $this->assertDatabaseHas('campuses', [
            'name' => "'; DROP TABLE campuses; --"
        ]);
    }

    /**
     * 測試XSS嘗試
     */
    public function test_xss_attempt(): void
    {
        $this->actingAs($this->user);

        $campusData = [
            'name' => '<script>alert("XSS")</script>',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區'
        ];

        $response = $this->post('/campusmanagement/campuses', $campusData);

        // 應該被當作普通字符串處理
        $response->assertStatus(200);
        
        // 驗證資料庫中確實有這個記錄
        $this->assertDatabaseHas('campuses', [
            'name' => '<script>alert("XSS")</script>'
        ]);
    }

    /**
     * 測試空字符串處理
     */
    public function test_empty_strings(): void
    {
        $this->actingAs($this->user);

        $campusData = [
            'name' => '',
            'address' => '',
            'phone' => '',
            'email' => '',
            'description' => ''
        ];

        $response = $this->post('/campusmanagement/campuses', $campusData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'address', 'phone', 'email']);
    }

    /**
     * 測試空白字符處理
     */
    public function test_whitespace_only(): void
    {
        $this->actingAs($this->user);

        $campusData = [
            'name' => '   ',
            'address' => '   ',
            'phone' => '   ',
            'email' => '   ',
            'description' => '   '
        ];

        $response = $this->post('/campusmanagement/campuses', $campusData);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'address', 'phone', 'email']);
    }

    /**
     * 測試Unicode字符
     */
    public function test_unicode_characters(): void
    {
        $this->actingAs($this->user);

        $campusData = [
            'name' => '台北校區🏫🎓',
            'address' => '台北市信義區信義路五段7號🏢',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區🌟'
        ];

        $response = $this->post('/campusmanagement/campuses', $campusData);

        $response->assertStatus(200);
        
        // 驗證資料庫中確實有這個記錄
        $this->assertDatabaseHas('campuses', [
            'name' => '台北校區🏫🎓',
            'address' => '台北市信義區信義路五段7號🏢',
            'description' => '台北主要校區🌟'
        ]);
    }

    /**
     * 測試大量數據處理
     */
    public function test_large_data_processing(): void
    {
        $this->actingAs($this->user);

        // 創建100個校區
        for ($i = 0; $i < 100; $i++) {
            $campusData = [
                'name' => "測試校區{$i}",
                'address' => "測試地址{$i}",
                'phone' => '0223456789',
                'email' => "test{$i}@dance.com",
                'description' => "測試描述{$i}"
            ];

            $response = $this->post('/campusmanagement/campuses', $campusData);
            $response->assertStatus(200);
        }

        // 驗證所有校區都被創建
        $this->assertEquals(100, Campus::count());
    }

    /**
     * 測試並發創建相同名稱的校區
     */
    public function test_concurrent_duplicate_name_creation(): void
    {
        $this->actingAs($this->user);

        $campusData = [
            'name' => '並發測試校區',
            'address' => '台北市信義區信義路五段7號',
            'phone' => '0223456789',
            'email' => 'taipei@dance.com',
            'description' => '台北主要校區'
        ];

        // 第一次創建應該成功
        $response1 = $this->post('/campusmanagement/campuses', $campusData);
        $response1->assertStatus(200);

        // 第二次創建相同名稱應該失敗
        $response2 = $this->post('/campusmanagement/campuses', $campusData);
        $response2->assertStatus(422);

        // 驗證只有一個校區被創建
        $this->assertEquals(1, Campus::where('name', '並發測試校區')->count());
    }
}
