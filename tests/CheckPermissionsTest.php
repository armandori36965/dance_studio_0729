<?php

namespace Tests;

use Tests\TestCase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CheckPermissionsTest extends TestCase
{
    public function test_permissions_exist(): void
    {
        $permissions = Permission::all();
        
        echo "總權限數: " . $permissions->count() . "\n";
        
        foreach ($permissions as $permission) {
            echo "權限: {$permission->name} (guard: {$permission->guard_name})\n";
        }
        
        $this->assertGreaterThan(0, $permissions->count(), '應該有權限存在');
        
        $campusPermissions = Permission::where('name', 'like', 'campusmanagement.%')->get();
        echo "校區管理權限數: " . $campusPermissions->count() . "\n";
        
        foreach ($campusPermissions as $permission) {
            echo "校區權限: {$permission->name}\n";
        }
        
        $this->assertGreaterThan(0, $campusPermissions->count(), '應該有校區管理權限存在');
    }
}
