<?php

namespace Modules\UserManagement\Application\Exports;

use Modules\UserManagement\Infrastructure\Models\User;

class UsersExport
{
    protected $users;

    public function __construct($users = null)
    {
        $this->users = $users ?? User::with('roles')->get();
    }

    /**
     * 匯出用戶資料為 CSV 格式
     */
    public function exportToCsv()
    {
        $filename = 'users_export_' . date('Y-m-d_H-i-s') . '.csv';

        // 設定 CSV 標頭
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        // 輸出 BOM 以確保 UTF-8 編碼正確顯示
        echo "\xEF\xBB\xBF";

        $output = fopen('php://output', 'w');

        // 寫入標題行
        fputcsv($output, [
            '用戶ID',
            '姓名',
            'Email',
            '電話',
            '角色',
            '狀態',
            'Email驗證',
            '最後登入',
            '創建時間',
            '更新時間'
        ]);

        // 寫入資料行
        foreach ($this->users as $user) {
            fputcsv($output, [
                $user->id,
                $user->name,
                $user->email,
                $user->phone ?? '無',
                $user->roles->first()->display_name ?? '無角色',
                $this->getStatusText($user->status),
                $user->email_verified_at ? '已驗證' : '未驗證',
                $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i:s') : '從未登入',
                $user->created_at->format('Y-m-d H:i:s'),
                $user->updated_at->format('Y-m-d H:i:s')
            ]);
        }

        fclose($output);
        exit;
    }

    /**
     * 取得用戶集合
     */
    public function getCollection()
    {
        return $this->users;
    }

    /**
     * 取得標題陣列
     */
    public function getHeadings(): array
    {
        return [
            '用戶ID',
            '姓名',
            'Email',
            '電話',
            '角色',
            '狀態',
            'Email驗證',
            '最後登入',
            '創建時間',
            '更新時間'
        ];
    }

    /**
     * 將用戶資料轉換為陣列格式
     */
    public function toArray(): array
    {
        $data = [];

        foreach ($this->users as $user) {
            $data[] = [
                $user->id,
                $user->name,
                $user->email,
                $user->phone ?? '無',
                $user->roles->first()->display_name ?? '無角色',
                $this->getStatusText($user->status),
                $user->email_verified_at ? '已驗證' : '未驗證',
                $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i:s') : '從未登入',
                $user->created_at->format('Y-m-d H:i:s'),
                $user->updated_at->format('Y-m-d H:i:s')
            ];
        }

        return $data;
    }

    /**
     * 取得狀態文字
     */
    private function getStatusText($status): string
    {
        return match($status) {
            'active' => '啟用',
            'inactive' => '停用',
            'pending' => '待審核',
            'suspended' => '暫停',
            'deleted' => '已刪除',
            default => '未知'
        };
    }
}
