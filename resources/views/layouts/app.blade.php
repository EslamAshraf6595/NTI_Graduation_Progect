<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Blog') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Poppins', sans-serif; }
        .navbar { background: linear-gradient(90deg, #4facfe, #00f2fe); }
        footer { background: #222; color: #fff; padding: 15px 0; text-align: center; }
        .card { border-radius: 15px; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('posts.index') }}">My Blog</a>
            <div>
                @auth
                    <span class="text-white me-3">Hi, {{ Auth::user()->name }}</span>
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       class="btn btn-light btn-sm">Logout</a>
                    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">@csrf</form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light btn-sm">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Content Section -->
    <div class="container">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="mt-5">
        <p>&copy; {{ date('Y') }} My Blog - All rights reserved.</p>
    </footer>
</body>
</html>
