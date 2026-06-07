<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Construction Management System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.scss')
</head>
<body class="d-flex flex-column min-vh-100">
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="/dashboard">
                    <span class="me-1">🏗️</span> Construction MS
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <form action="/search" method="GET" class="d-flex ms-3">
                        <input type="text" name="q" class="form-control form-control-sm" placeholder="Search projects..." style="width:220px">
                    </form>
                    <ul class="navbar-nav ms-auto align-items-center gap-2">
                        @auth
                            <li class="nav-item">
                                <a href="/notifications" class="nav-link position-relative">
                                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                    </svg>
                                    @php $unreadCount = auth()->user()->notifications()->where('is_read', false)->count(); @endphp
                                    @if($unreadCount > 0)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:10px">{{ $unreadCount }}</span>
                                    @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="/profile" class="nav-link d-flex align-items-center gap-1">
                                    <span class="d-inline-block bg-white text-primary rounded-circle fw-bold d-flex align-items-center justify-content-center" style="width:28px;height:28px;font-size:13px">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                    {{ auth()->user()->name }}
                                </a>
                            </li>
                            <li class="nav-item">
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item"><a href="{{ route('login') }}" class="nav-link">Sign In</a></li>
                            <li class="nav-item"><a href="{{ route('register') }}" class="btn btn-light btn-sm">Sign Up</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="container-fluid flex-grow-1 d-flex">
        <div class="row flex-grow-1 w-100">
            @auth
            <nav class="col-md-2 d-none d-md-block bg-dark p-0">
                <div class="list-group list-group-flush rounded-0 h-100 overflow-auto">
                    <div class="list-group-item bg-dark text-white-50 small fw-semibold border-secondary" style="font-size:11px;letter-spacing:1px">MAIN</div>
                    <a href="/dashboard" class="list-group-item list-group-item-action bg-dark text-white border-secondary">📊 Dashboard</a>
                    <a href="/projects" class="list-group-item list-group-item-action bg-dark text-white border-secondary">🏗️ Projects</a>
                    <a href="/tasks" class="list-group-item list-group-item-action bg-dark text-white border-secondary">📋 Tasks</a>
                    <a href="/teams" class="list-group-item list-group-item-action bg-dark text-white border-secondary">👥 Teams</a>
                    <div class="list-group-item bg-dark text-white-50 small fw-semibold border-secondary" style="font-size:11px;letter-spacing:1px">FINANCE</div>
                    <a href="/budgets" class="list-group-item list-group-item-action bg-dark text-white border-secondary">💰 Budgets</a>
                    <a href="/expenses" class="list-group-item list-group-item-action bg-dark text-white border-secondary">💳 Expenses</a>
                    <div class="list-group-item bg-dark text-white-50 small fw-semibold border-secondary" style="font-size:11px;letter-spacing:1px">RESOURCES</div>
                    <a href="/equipment" class="list-group-item list-group-item-action bg-dark text-white border-secondary">🔧 Equipment</a>
                    <a href="/vendors" class="list-group-item list-group-item-action bg-dark text-white border-secondary">🏢 Vendors</a>
                    <a href="/documents" class="list-group-item list-group-item-action bg-dark text-white border-secondary">📄 Documents</a>
                    <div class="list-group-item bg-dark text-white-50 small fw-semibold border-secondary" style="font-size:11px;letter-spacing:1px">SAFETY & CHANGES</div>
                    <a href="/safety-incidents" class="list-group-item list-group-item-action bg-dark text-white border-secondary">⚠️ Safety</a>
                    <a href="/change-orders" class="list-group-item list-group-item-action bg-dark text-white border-secondary">📝 Change Orders</a>
                    <a href="/daily-logs" class="list-group-item list-group-item-action bg-dark text-white border-secondary">📅 Daily Logs</a>
                    <div class="list-group-item bg-dark text-white-50 small fw-semibold border-secondary" style="font-size:11px;letter-spacing:1px">SYSTEM</div>
                    <a href="/notifications" class="list-group-item list-group-item-action bg-dark text-white border-secondary">🔔 Notifications</a>
                    <a href="/activities" class="list-group-item list-group-item-action bg-dark text-white border-secondary">📜 Activity Log</a>
                    <a href="/reports" class="list-group-item list-group-item-action bg-dark text-white border-secondary">📈 Reports</a>
                    <div class="list-group-item bg-dark border-secondary" style="padding:0;height:1px"></div>
                    <a href="/profile" class="list-group-item list-group-item-action bg-dark text-white border-secondary">👤 Profile</a>
                </div>
            </nav>
            @endauth

            <main class="@auth col-md-10 @else col-12 @endauth py-4 px-4">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <footer class="bg-dark text-light py-3 mt-auto">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-4 text-center text-md-start mb-2 mb-md-0">
                    <span class="fw-bold">🏗️ Construction Management System</span>
                </div>
                <div class="col-md-4 text-center mb-2 mb-md-0">
                    <span class="text-white-50 small">&copy; {{ date('Y') }} Developed by Ngoga Fred</span>
                </div>
                <div class="col-md-4 text-center text-md-end">
                    <a href="mailto:constructionsystem@gmail.com" class="text-white-50 small text-decoration-none footer-link">📧 constructionsystem@gmail.com</a>
                    <br>
                    <a href="tel:0789432725" class="text-white-50 small text-decoration-none footer-link">📞 0789432725</a>
                    <div class="mt-2 d-flex justify-content-center justify-content-md-end gap-2">
                        <a href="https://instagram.com/___ngoga__45" target="_blank" class="text-white-50 text-decoration-none social-icon" title="Instagram">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                            </svg>
                        </a>
                        <a href="https://x.com/___ngoga__45" target="_blank" class="text-white-50 text-decoration-none social-icon" title="X (Twitter)">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    @vite(['resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
