<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Test Application</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .sidebar {
            height: 100%;
            width: 200px;
            position: fixed;
            z-index: 1;
            top: 0;
            left: 0;
            background-color: #333;
            overflow-x: hidden;
            padding-top: 20px;
        }
        .sidebar a {
            padding: 10px 10px 10px 15px;
            text-decoration: none;
            font-size: 18px;
            color: white;
            display: block;
        }
        .sidebar a:hover {
            background-color: #555;
        }
        .main {
            margin-left: 200px;
            padding: 20px;
        }
        .content {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .logout {
            position: absolute;
            bottom: 20px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <a href="{{ route("dashboard") }}">データ一覧</a>
        <a href="{{ route("register") }}">データ登録</a>
        <a href="{{ route("inquiry") }}">お問い合わせ</a>
        @if(auth()->guard("admin")->check())
            <a href="{{ route("user") }}">ユーザー管理</a>
            <div class="logout">
                <a href="#" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">ログアウト</a>
                <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        @elseif(auth()->check())
            @if(Route::currentRouteName() !== "user" && Route::currentRouteName() !== "user.register")
                <a href="{{ route("user") }}">ユーザー管理</a>
            @endif
            <div class="logout">
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">ログアウト</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        @endif
    </div>
    
    <div class="main">
        <div class="content">
            @yield("content")
        </div>
    </div>
</body>
</html>
