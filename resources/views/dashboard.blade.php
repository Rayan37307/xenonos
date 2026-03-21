<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - {{ config('app.name') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
        }

        .navbar {
            background: white;
            padding: 16px 24px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h1 {
            color: #1a1a2e;
            font-size: 20px;
        }

        .navbar .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .navbar .user-name {
            color: #666;
            font-size: 14px;
        }

        .btn-logout {
            padding: 8px 16px;
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s;
        }

        .btn-logout:hover {
            background: #b91c1c;
        }

        .dashboard-content {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 24px;
        }

        .welcome-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .welcome-card h2 {
            color: #1a1a2e;
            font-size: 28px;
            margin-bottom: 12px;
        }

        .welcome-card p {
            color: #666;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>{{ config('app.name') }}</h1>
        <div class="user-info">
            <span class="user-name">Welcome, {{ $user->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="dashboard-content">
        <div class="welcome-card">
            <h2>Welcome to Your Dashboard!</h2>
            <p>You are successfully logged in. Your session will expire after 14 days.</p>
        </div>
    </div>
</body>
</html>
