<?php

namespace Modules\Shared\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Modules\Shared\Application\Commands\CreateUserCommand;
use Modules\Shared\Application\Queries\GetUserByIdQuery;
use Modules\Shared\Application\CommandBus;
use Modules\Shared\Application\QueryBus;
use Modules\Shared\Application\EventBus;
use Modules\Shared\Domain\ValueObjects\UserId;
use Tymon\JWTAuth\Facades\JWTAuth;
use Modules\Shared\Presentation\Controllers\BaseController;

/**
 * 認證控制器
 * 整合 JWT 認證和 CQRS 架構
 */
class AuthController extends BaseController
{
    public function __construct(
        \Modules\Shared\Application\CommandBus $commandBus,
        \Modules\Shared\Application\QueryBus $queryBus,
        \Modules\Shared\Application\EventBus $eventBus,
        \Modules\Shared\Infrastructure\Security\PermissionService $permissionService
    ) {
        parent::__construct($commandBus, $queryBus, $eventBus, $permissionService);
    }

    /**
     * 用戶登入
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $credentials = $request->only(['email', 'password']);

        if (!$token = JWTAuth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => ['提供的憑證不正確。'],
            ]);
        }

        $user = JWTAuth::user();

        return response()->json([
            'status' => 'success',
            'message' => '登入成功',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => config('jwt.ttl') * 60,
            ],
        ]);
    }

    /**
     * 用戶註冊
     */
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'sometimes|string|in:student,teacher,admin',
        ]);

        $command = new CreateUserCommand(
            name: $request->name,
            email: $request->email,
            password: $request->password,
            role: $request->role ?? 'student'
        );

        $user = $this->commandBus->dispatch($command);

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'status' => 'success',
            'message' => '註冊成功',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => config('jwt.ttl') * 60,
            ],
        ], 201);
    }

    /**
     * 用戶登出
     */
    public function logout(): JsonResponse
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return response()->json([
            'status' => 'success',
            'message' => '登出成功',
        ]);
    }

    /**
     * 重新整理 Token
     */
    public function refresh(): JsonResponse
    {
        $token = JWTAuth::refresh();

        return response()->json([
            'status' => 'success',
            'message' => 'Token 重新整理成功',
            'data' => [
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => config('jwt.ttl') * 60,
            ],
        ]);
    }

    /**
     * 取得當前用戶資訊
     */
    public function me(): JsonResponse
    {
        $user = JWTAuth::user();

        return response()->json([
            'status' => 'success',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'status' => $user->status,
                ],
            ],
        ]);
    }
}
