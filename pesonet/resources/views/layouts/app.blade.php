<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'PisoSys') }} - @yield('title', 'Monitoring & Reporting System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #0d1117;
            --secondary-dark: #0a0f1e;
            --sidebar-dark: #16212f;
            --accent-cyan: #00bfff;
            --text-light: #e0e0e0;
            --border-color: #30404d;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: var(--primary-dark);
            color: var(--text-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .navbar {
            background-color: var(--sidebar-dark);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 1.5rem;
        }

        .navbar-brand {
            color: var(--accent-cyan) !important;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .container-wrapper {
            display: flex;
            min-height: calc(100vh - 73px);
        }

        .sidebar {
            width: 240px;
            background-color: var(--sidebar-dark);
            border-right: 1px solid var(--border-color);
            padding: 2rem 0;
        }

        .sidebar .nav-link {
            display: block;
            color: var(--text-light);
            padding: 0.95rem 1.5rem;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: 0.2s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: var(--accent-cyan);
            background-color: rgba(0, 191, 255, 0.1);
            border-left-color: var(--accent-cyan);
        }

        .main-content {
            flex: 1;
            padding: 2rem;
        }

        .form-section,
        .stat-card,
        .table-responsive {
            background-color: var(--secondary-dark);
            border: 1px solid var(--border-color);
            border-radius: 8px;
        }

        .form-section {
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            padding: 1.5rem;
            text-align: center;
            height: 100%;
        }

        .stat-value {
            color: var(--accent-cyan);
            font-size: 2rem;
            font-weight: 700;
        }

        .stat-label {
            margin-top: 0.5rem;
            color: var(--text-light);
        }

        .table-responsive {
            overflow: hidden;
        }

        .table {
            margin-bottom: 0;
            color: var(--text-light);
        }

        .table thead {
            background-color: #2d3748 !important;
        }

        .table th {
            color: white !important;
            border-color: var(--border-color);
        }

        .table td {
            border-color: var(--border-color);
            background-color: transparent;
        }

        .table tbody tr:nth-child(odd) {
            background-color: rgba(255, 255, 255, 0.02);
        }

        .table tbody tr:hover {
            background-color: rgba(0, 191, 255, 0.05);
        }

        .btn-primary {
            background-color: var(--accent-cyan);
            border-color: var(--accent-cyan);
            color: #04111d;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #00a4db;
            border-color: #00a4db;
            color: #04111d;
        }

        .btn-secondary {
            background-color: #203245;
            border-color: #203245;
            color: var(--text-light);
        }

        .form-control,
        .form-select {
            background-color: #101826;
            border-color: var(--border-color);
            color: var(--text-light);
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #101826;
            color: var(--text-light);
            border-color: var(--accent-cyan);
            box-shadow: 0 0 0 0.2rem rgba(0, 191, 255, 0.18);
        }

        .form-label,
        h1,
        h2,
        h3 {
            color: var(--accent-cyan);
        }

        .alert-danger {
            background-color: rgba(220, 53, 69, 0.18);
            border-color: #dc3545;
            color: #ffc0c7;
        }

        .alert-success {
            background-color: rgba(25, 135, 84, 0.18);
            border-color: #198754;
            color: #b7f7d3;
        }

        .footer {
            background-color: var(--sidebar-dark);
            border-top: 1px solid var(--border-color);
            color: #9db0c3;
            font-size: 0.9rem;
            padding: 1rem;
            text-align: center;
        }

        @media (max-width: 768px) {
            .container-wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 1rem 0;
            }

            .main-content {
                padding: 1.25rem;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid px-0">
            <a class="navbar-brand" href="{{ route('dashboard') }}">{{ config('app.name', 'PisoSys') }}</a>
            <span class="text-secondary small">Monitoring & Reporting System</span>
            <div class="ms-auto">
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container-wrapper">
        @auth
            <aside class="sidebar">
                <nav>
                    <a href="{{ route('dashboard') }}" class="nav-link @if(request()->routeIs('dashboard')) active @endif">Dashboard</a>
                    <a href="{{ route('units.index') }}" class="nav-link @if(request()->routeIs('units.*')) active @endif">Units</a>
                    <a href="{{ route('revenue.index') }}" class="nav-link @if(request()->routeIs('revenue.*')) active @endif">Revenue</a>
                    <a href="{{ route('status.index') }}" class="nav-link @if(request()->routeIs('status.*')) active @endif">Status</a>
                    <a href="{{ route('reports.index') }}" class="nav-link @if(request()->routeIs('reports.*')) active @endif">Reports</a>
                </nav>
            </aside>
        @endauth

        <main class="main-content">
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Please review the form.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <footer class="footer">&copy; 2026 Bhong's Pisonet</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
