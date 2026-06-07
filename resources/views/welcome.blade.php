<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Construction Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.scss')
</head>
<body class="welcome-wrapper">
    <div class="container py-5 d-flex flex-column" style="min-height:100vh">
        <header class="d-flex justify-content-end mb-4">
            @if (Route::has('login'))
                <nav class="d-flex gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-primary btn-lg px-4">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg px-4">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">Sign Up</a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <div class="d-flex align-items-center justify-content-center flex-grow-1">
            <div class="text-center">
                <span style="font-size:5rem;display:block;margin-bottom:1.5rem">🏗️</span>
                <h1 class="display-3 fw-bold mb-3" style="color:#fff">Construction Management System</h1>
                <p class="lead mb-5" style="color:rgba(255,255,255,0.7);font-size:1.25rem">Manage your construction projects, tasks, teams, and budgets with ease.</p>
                <div class="d-flex justify-content-center gap-3">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5 py-3" style="font-size:1.1rem">Get Started</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg px-5 py-3" style="font-size:1.1rem">Create Account</a>
                    @else
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg px-5 py-3" style="font-size:1.1rem">Go to Dashboard</a>
                    @endguest
                </div>
            </div>
        </div>

        <footer class="text-center mt-auto pt-5">
            <p class="mb-0" style="color:rgba(255,255,255,0.4);font-size:0.85rem">🏗️ Construction Management System v1.0</p>
        </footer>
    </div>
</body>
</html>
