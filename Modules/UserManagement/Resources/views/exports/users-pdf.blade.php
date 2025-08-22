<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用戶管理報表</title>
    <style>
        body {
            font-family: 'Microsoft JhengHei', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4472C4;
            padding-bottom: 10px;
        }

        .header h1 {
            color: #4472C4;
            margin: 0;
            font-size: 24px;
        }

        .header p {
            margin: 5px 0 0 0;
            color: #666;
        }

        .info-section {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }

        .info-section h3 {
            margin: 0 0 10px 0;
            color: #4472C4;
            font-size: 16px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .info-item {
            padding: 5px;
        }

        .info-label {
            font-weight: bold;
            color: #666;
        }

        .info-value {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background-color: #4472C4;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }

        td {
            padding: 8px 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .status-active {
            color: #28a745;
            font-weight: bold;
        }

        .status-inactive {
            color: #dc3545;
            font-weight: bold;
        }

        .status-pending {
            color: #ffc107;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #666;
            font-size: 10px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>用戶管理報表</h1>
        <p>生成時間：{{ now()->format('Y-m-d H:i:s') }}</p>
    </div>

    <div class="info-section">
        <h3>報表統計</h3>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">總用戶數：</span>
                <span class="info-value">{{ $stats['total_users'] ?? 0 }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">活躍用戶：</span>
                <span class="info-value">{{ $stats['active_users'] ?? 0 }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">角色數量：</span>
                <span class="info-value">{{ $stats['total_roles'] ?? 0 }}</span>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>用戶ID</th>
                <th>姓名</th>
                <th>Email</th>
                <th>電話</th>
                <th>角色</th>
                <th>狀態</th>
                <th>創建時間</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users ?? [] as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '無' }}</td>
                    <td>{{ $user->roles->first()->display_name ?? '無角色' }}</td>
                    <td class="status-{{ $user->status }}">
                        @switch($user->status)
                            @case('active')
                                啟用
                            @break

                            @case('inactive')
                                停用
                            @break

                            @case('pending')
                                待審核
                            @break

                            @case('suspended')
                                暫停
                            @break

                            @default
                                未知
                        @endswitch
                    </td>
                    <td>{{ $user->created_at->format('Y-m-d H:i') }}</td>
                </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #666;">暫無用戶數據</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            <p>此報表由用戶管理系統自動生成 | 頁面 {{ $page ?? 1 }}</p>
        </div>
    </body>

    </html>
