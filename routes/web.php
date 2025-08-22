<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    // 檢查用戶是否已登入
    if (!\Illuminate\Support\Facades\Auth::check()) {
        return redirect('/login');
    }

    // 已登入用戶重定向到儀表板
    return redirect('/dashboard');
})->name('home');

// 登入路由
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// 登入處理路由
Route::post('/login', function () {
    // 簡單的登入邏輯（測試用）
    $email = request('email');
    $password = request('password');

    // 檢查測試帳號
    $testAccounts = [
        'admin@dancestudio.com' => 'password123',
        'teacher@dancestudio.com' => 'password123',
        'student@dancestudio.com' => 'password123'
    ];

    if (isset($testAccounts[$email]) && $testAccounts[$email] === $password) {
        // 創建或獲取用戶
        $user = \Modules\UserManagement\Infrastructure\Models\User::firstOrCreate(
            ['email' => $email],
            [
                'name' => ucfirst(explode('@', $email)[0]),
                'password' => bcrypt($password),
                'phone' => '0900000000',
                'status' => 'active',
                'role' => 'admin',
            ]
        );

        // 使用 Spatie 權限系統
        if ($email === 'admin@dancestudio.com') {
            // 創建或獲取管理員角色
            $adminRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);

            // 確保所有權限都存在
            $permissions = [
                'usermanagement.view', 'usermanagement.create', 'usermanagement.update', 'usermanagement.delete',
                'coursemanagement.view', 'coursemanagement.create', 'coursemanagement.update', 'coursemanagement.delete',
                'campusmanagement.view', 'campusmanagement.create', 'campusmanagement.update', 'campusmanagement.delete',
                'attendancemanagement.view', 'attendancemanagement.create', 'attendancemanagement.update', 'attendancemanagement.delete',
                'financialmanagement.view', 'financialmanagement.create', 'financialmanagement.update', 'financialmanagement.delete',
                'systemadministration.view', 'systemadministration.create', 'systemadministration.update', 'systemadministration.delete',
            ];

            foreach ($permissions as $permission) {
                \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $permission]);
            }

            // 給管理員角色分配所有權限
            $adminRole->syncPermissions($permissions);

            // 給用戶分配管理員角色
            $user->assignRole('admin');
        }

        // 登入用戶
        \Illuminate\Support\Facades\Auth::login($user);

        // 調試：檢查用戶權限
        \Illuminate\Support\Facades\Log::info('Login successful', [
            'user_id' => $user->id,
            'email' => $user->email,
            'roles' => $user->getRoleNames(),
            'permissions' => $user->getAllPermissions()->pluck('name')
        ]);

        return redirect('/dashboard');
    }

    // 登入失敗，返回登入頁面
    return redirect('/login')->with('error', '帳號或密碼錯誤');
})->name('login.post');

// 註冊處理路由
Route::post('/register', function () {
    // 驗證註冊資料
    $validated = request()->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'phone' => 'required|string|max:20',
        'role' => 'required|in:student,teacher',
        'password' => 'required|string|min:6|confirmed',
    ]);

    try {
        // 創建新用戶
        $user = \Modules\UserManagement\Infrastructure\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'phone' => $validated['phone'],
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // 分配角色
        $role = \Spatie\Permission\Models\Role::where('name', $validated['role'])->first();
        if ($role) {
            $user->assignRole($role);
        }

        // 自動登入
        \Illuminate\Support\Facades\Auth::login($user);

        return redirect('/dashboard')->with('success', '註冊成功！歡迎加入舞蹈工作室！');
    } catch (\Exception $e) {
        return redirect('/login')->with('error', '註冊失敗：' . $e->getMessage());
    }
})->name('register.post');

// 需要認證的路由組
Route::middleware(['auth'])->group(function () {
    // 管理後台路由
    Route::get('/dashboard', function () {
        return view('shared::admin.dashboard');
    })->name('dashboard');

    // 聯絡我們路由
    Route::get('/contact', function () {
        return view('shared::contact');
    })->name('contact');

    // 測試路由
    Route::get('/test-auth', function () {
        $user = \Illuminate\Support\Facades\Auth::user();
        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'has_roles' => method_exists($user, 'getRoleNames'),
                'has_permissions' => method_exists($user, 'getAllPermissions')
            ]
        ]);
    })->name('test.auth');

    // 登出路由
    Route::post('/logout', function () {
        \Illuminate\Support\Facades\Auth::logout();
        session()->flush();
        return redirect('/login')->with('success', '已成功登出');
    })->name('logout');
});

// 載入模組路由
if (file_exists(__DIR__ . '/../Modules/Shared/Presentation/Routes/web.php')) {
    require __DIR__ . '/../Modules/Shared/Presentation/Routes/web.php';
}
