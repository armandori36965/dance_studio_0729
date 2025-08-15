<?php

namespace Modules\UserManagement\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;

class CheckPermissionsCommand extends Command
{
    protected $signature = 'permissions:check';
    protected $description = '檢查資料庫中的權限';

    public function handle()
    {
        $permissions = Permission::all();
        
        $this->info('資料庫中的權限:');
        foreach ($permissions as $permission) {
            $this->line("- {$permission->name}");
        }
        
        return 0;
    }
}
