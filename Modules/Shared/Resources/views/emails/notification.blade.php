<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? '系統通知' }}</title>
    <style>
        body {
            font-family: 'Microsoft JhengHei', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }

        .email-container {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #007bff;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }

        .content {
            margin-bottom: 30px;
        }

        .footer {
            text-align: center;
            border-top: 1px solid #eee;
            padding-top: 20px;
            color: #666;
            font-size: 14px;
        }

        .button {
            display: inline-block;
            padding: 12px 24px;
            background-color: #007bff;
            color: #ffffff;
            text-decoration: none;
            border-radius: 4px;
            margin: 20px 0;
        }

        .alert {
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }

        .alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }

        .alert-error {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .alert-warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
        }

        .alert-info {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .data-table th,
        .data-table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        .data-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <div class="header">
            <div class="logo">舞蹈工作室管理系統</div>
            <div>{{ $subject ?? '系統通知' }}</div>
        </div>

        <div class="content">
            @if (isset($data['type']))
                <div class="alert alert-{{ $data['type'] }}">
                    <strong>{{ ucfirst($data['type']) }}：</strong>
                    {{ $content }}
                </div>
            @else
                <p>{{ $content }}</p>
            @endif

            @if (isset($data) && is_array($data) && count($data) > 0)
                <h3>詳細資訊：</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>項目</th>
                            <th>內容</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $key => $value)
                            <tr>
                                <td><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}</strong></td>
                                <td>
                                    @if (is_array($value))
                                        <ul>
                                            @foreach ($value as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        {{ $value }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            @if (isset($data['action_url']))
                <div style="text-align: center;">
                    <a href="{{ $data['action_url'] }}" class="button">
                        {{ $data['action_text'] ?? '查看詳情' }}
                    </a>
                </div>
            @endif
        </div>

        <div class="footer">
            <p>此郵件由舞蹈工作室管理系統自動發送</p>
            <p>發送時間：{{ now()->format('Y-m-d H:i:s') }}</p>
            <p>如有疑問，請聯繫系統管理員</p>
            <p>
                <small>
                    此郵件包含機密資訊，請勿轉發給未授權人員。<br>
                    如果您不是預期的收件人，請立即刪除此郵件。
                </small>
            </p>
        </div>
    </div>
</body>

</html>
