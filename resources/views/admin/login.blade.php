<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — {{ $settings['site_name'] ?? 'West Bengal Bazar' }}</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #061024 0%, #0f2942 55%, #06281e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            border-radius: 20px;
            padding: 30px;
            border: 3px solid #f59e0b;
            box-shadow: 0 20px 50px rgba(0,0,0,0.45);
        }
        .login-head {
            text-align: center;
            margin-bottom: 22px;
        }
        .login-head img {
            width: 68px;
            height: 68px;
            border-radius: 14px;
            border: 2px solid #f59e0b;
            object-fit: cover;
        }
        .login-head h1 {
            margin: 10px 0 4px;
            font-size: 1.35rem;
            color: #0f172a;
        }
        .field { margin-bottom: 14px; }
        .field label { display: block; font-size: 0.84rem; font-weight: 700; margin-bottom: 5px; color: #334155; }
        .field input {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-family: inherit;
        }
        .btn-submit {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #0f172a;
            font-weight: 800;
            font-size: 0.95rem;
            cursor: pointer;
        }
        .err {
            background: #fee2e2;
            color: #991b1b;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 0.84rem;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-head">
            <img src="{{ asset(ltrim($settings['logo_path'] ?? 'images/logo-emblem.jpg', '/')) }}" alt="Logo">
            <h1>{{ $settings['site_name'] ?? 'West Bengal Bazar' }}</h1>
            <p style="margin:0; font-size:0.82rem; color:#64748b;">Admin Portal Sign In</p>
        </div>

        @if ($errors->any())
            <div class="err">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}" autocomplete="off">
            @csrf
            <div class="field">
                <label>Username</label>
                <input type="text" name="username" value="{{ old('username') }}" placeholder="Enter username" autocomplete="off" required autofocus>
            </div>
            <div class="field">
                <label>Password</label>
                <input type="password" name="password" value="" placeholder="Enter password" autocomplete="new-password" required>
            </div>
            <div class="field" style="display:flex; align-items:center; gap:8px;">
                <input type="checkbox" name="remember" id="remember" style="width:auto;">
                <label for="remember" style="margin:0; font-weight:500;">Keep me signed in</label>
            </div>
            <button type="submit" class="btn-submit">Sign In to Dashboard</button>
        </form>

        <div style="margin-top:16px; text-align:center; font-size:0.78rem; color:#64748b;">
            <a href="{{ route('home') }}" style="color:#1e3a8a; font-weight:700; display:inline-block;">← Back to Website</a>
        </div>
    </div>
</body>
</html>
