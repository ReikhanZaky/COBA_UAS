<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $settings['nama_usaha'] ?? 'sewatani')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="nav-shell">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark">SK</span>
                <span class="brand-name">{{ $settings['nama_usaha'] ?? 'sewatani' }}<small>PERTANIAN</small></span>
            </a>

            <nav class="main-nav">
                <a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog', 'equipment.*') ? 'active' : '' }}">Katalog</a>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Dashboard admin</a>
                        <form method="POST" action="{{ route('logout') }}" class="nav-logout">
                            @csrf
                            <button type="submit" class="nav-login">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Pesanan saya</a>
                        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Profil</a>
                        <form method="POST" action="{{ route('logout') }}" class="nav-logout">
                            @csrf
                            <button type="submit" class="nav-login">Keluar</button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="nav-login">Masuk</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
