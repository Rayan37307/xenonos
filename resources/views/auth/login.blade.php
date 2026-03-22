<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #1a1a2e; color: #fff; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-container { background: #16213e; padding: 2rem; border-radius: 8px; width: 100%; max-width: 400px; }
        h1 { text-align: center; margin-bottom: 1.5rem; color: #e94560; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; color: #a0a0a0; }
        input[type="email"], input[type="password"] { width: 100%; padding: 0.75rem; border: 1px solid #333; border-radius: 4px; background: #0f0f23; color: #fff; font-size: 1rem; }
        input:focus { outline: none; border-color: #e94560; }
        button { width: 100%; padding: 0.75rem; background: #e94560; color: #fff; border: none; border-radius: 4px; font-size: 1rem; cursor: pointer; margin-top: 1rem; }
        button:hover { background: #d63850; }
        .error { background: #ff4444; color: #fff; padding: 0.75rem; border-radius: 4px; margin-bottom: 1rem; }
        .info { background: #0f0f23; padding: 1rem; border-radius: 4px; margin-top: 1.5rem; font-size: 0.875rem; }
        .info h3 { color: #e94560; margin-bottom: 0.5rem; font-size: 0.875rem; }
        .info p { color: #a0a0a0; margin: 0.25rem 0; }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>{{ config('app.name') }}</h1>
        
        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>

        <div class="info">
            <h3>Demo Credentials</h3>
            <p><strong>Admin:</strong> admin@xenon.com</p>
            <p><strong>Client:</strong> client@xenon.com</p>
            <p><strong>Worker:</strong> alice@xenon.com</p>
            <p><strong>Password:</strong> password</p>
        </div>
    </div>
</body>
</html>
