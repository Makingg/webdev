<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'PisoSys') }} Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at top, #10213c 0%, #0a0f1e 45%, #0d1117 100%);
            color: #e0e0e0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            width: min(420px, calc(100vw - 2rem));
            background-color: rgba(10, 15, 30, 0.96);
            border: 1px solid #30404d;
            border-radius: 12px;
            padding: 2.5rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
        }

        .app-name {
            color: #00bfff;
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .app-subtitle {
            color: #93a6bc;
            margin-top: 0.35rem;
            margin-bottom: 2rem;
        }

        .form-control {
            background-color: #101826;
            border-color: #30404d;
            color: #e0e0e0;
        }

        .form-control:focus {
            background-color: #101826;
            color: #e0e0e0;
            border-color: #00bfff;
            box-shadow: 0 0 0 0.2rem rgba(0, 191, 255, 0.18);
        }

        .form-label {
            color: #d6e1ec;
        }

        .btn-login {
            width: 100%;
            padding: 0.75rem;
            background-color: #00bfff;
            border-color: #00bfff;
            color: #04111d;
            font-weight: 700;
        }

        .error-list {
            background-color: rgba(220, 53, 69, 0.18);
            border: 1px solid #dc3545;
            border-radius: 8px;
            color: #ffc0c7;
            padding: 1rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="app-name">{{ config('app.name', 'PisoSys') }}</div>
        <div class="app-subtitle">Monitoring & Reporting System</div>

        @if($errors->any())
            <div class="error-list">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn btn-login">Login</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
