<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'AURA') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="site-header">
        <div class="header-container">
            <div class="logo">
                <a href="{{ url('/') }}">AURA</a>
            </div>
            <nav class="main-nav"></nav>
            <div class="user-nav">
                @auth
                    <span class="user-name">
                        <i class="fas fa-user"></i> {{ Auth::user()->name }}
                    </span>
                    <a href="{{ route('cart.show') }}">Cart</a>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="logout-button">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}" class="register-button">Register</a>
                @endauth
            </div>
        </div>
    </header>
    <main class="page-container">
        @yield('content')
    </main>
    <footer class="site-footer">
        <p>&copy; {{ date('Y') }} AURA. All rights reserved.</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
