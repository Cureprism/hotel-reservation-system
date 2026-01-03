<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>Hotel Reservation App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont;
            background: #f7f7f7;
            margin: 0;
            padding: 40px;
        }
        .container {
            max-width: 720px;
            margin: auto;
            background: #fff;
            padding: 32px;
            border-radius: 8px;
        }
        h1 {
            margin-top: 0;
        }
        .links a {
            display: block;
            margin: 12px 0;
            padding: 12px;
            background: #2d3748;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            text-align: center;
        }
        .note {
            margin-top: 24px;
            font-size: 0.9em;
            color: #555;
        }
        code {
            background: #eee;
            padding: 2px 6px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>宿泊施設予約管理システム（チーム開発）</h1>

    <p>
        本システムは、チーム開発で作成した宿泊施設予約管理システムです。<br>
        一般ユーザー用画面と、管理者用画面を備えています。
    </p>

    <!-- {{-- ユーザー側 --}} -->
    <h2>一般ユーザー</h2>
    <div class="links">
        <a href="{{ url('login') }}">ユーザーログイン</a>
    </div>
    <div class="note">
        <p><strong>テストアカウント（ユーザー）</strong></p>
        <p>
            メール：<code>testuser@example.com</code><br>
            パスワード：<code>test1234</code>
        </p>
        <p>※ 新規登録からの利用も可能です。</p>
    </div>

    <!-- {{-- 管理者側 --}} -->
    <h2>管理者</h2>
    <div class="links">
        <a href="{{ url('/admin/login') }}">管理者ログイン</a>
    </div>
    <div class="note">
        <p><strong>テストアカウント（管理者）</strong></p>
        <p>
            メール：<code>admin@example.com</code><br>
            パスワード：<code>admin1234</code>
        </p>
        <p>※ 管理者用の操作画面です。</p>
    </div>
</div>
</body>
</html>