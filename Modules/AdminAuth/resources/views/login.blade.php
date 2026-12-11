<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Admin Portal | Login</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            font-family: system-ui, sans-serif;
            color: #0f172a;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 36px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            box-shadow: 0 15px 50px #0f172a0d;
        }

        .header {
            text-align: center;
            margin-bottom: 32px;
        }

        .header h1 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .header p {
            color: #64748b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px #2563eb15;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .remember label {
            margin: 0;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #111827;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .btn-login:hover {
            background: #334155;
        }

        .error {
            color: #b91c1c;
            background: #fef2f2;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .footer {
            border-top: 1px solid #e2e8f0;
            text-align: center;
            padding-top: 20px;
            margin-top: 25px;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="header">
        <h1>Admin Portal</h1>
        <p>Sign in to your administration panel</p>
    </div>

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.login.submit') }}">

        @csrf

        <div class="form-group">
            <label for="uname">Username</label>

            <input type="text"
                   id="uname"
                   name="uname"
                   class="form-control"
                   value="{{ old('uname') }}"
                   placeholder="Enter your username"
                   autocomplete="username"
                   required
                   autofocus>
        </div>

        <div class="form-group">
            <label for="password">Password</label>

            <input type="password"
                   id="password"
                   name="password"
                   class="form-control"
                   placeholder="Enter your password"
                   autocomplete="current-password"
                   required>
        </div>

        <div class="remember">
            <input type="checkbox"
                   name="remember"
                   id="remember"
                   value="1">

            <label for="remember">Remember me</label>
        </div>

        <button type="submit" class="btn-login">
            Sign in
        </button>

    </form>

    <div class="footer">
        Secure administrator access
        &copy; {{ date('Y') }}
    </div>

</div>

</body>
</html>
