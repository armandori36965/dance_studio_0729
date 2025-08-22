<?php

namespace Modules\UserManagement\Application\QueryHandlers;

use Modules\UserManagement\Application\Queries\GetRecentUsersQuery;
use Modules\UserManagement\Infrastructure\Models\User;

/**
 * 最近用戶查詢處理器
 */
class GetRecentUsersQueryHandler
{
    public function handle(GetRecentUsersQuery $query): array
    {
        $users = User::with('roles')
            ->orderBy('created_at', 'desc')
            ->take($query->getLimit())
            ->get();

        return $users->map(function ($user) {
            return [
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at->format('Y-m-d H:i:s')
            ];
        })->toArray();
    }
}
