<?php

namespace Modules\Shared\Application\Commands;

use Modules\Shared\Domain\Entities\User;
use Modules\Shared\Domain\ValueObjects\UserId;
use Illuminate\Support\Facades\Hash;

/**
 * 創建用戶 Command Handler
 */
class CreateUserCommandHandler
{
    public function handle(CreateUserCommand $command): User
    {
        $user = User::create([
            'name' => $command->name,
            'email' => $command->email,
            'password' => Hash::make($command->password),
            'role' => $command->role,
            'status' => $command->status,
        ]);

        return $user;
    }
}
