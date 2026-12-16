<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inici') · {{ config('restaurant.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <header>
        <nav>
            <a class="brand" href="{{ route('home') }}">{{ config('restaurant.name') }}</a>
            <a href="{{ route('home') }}">Inici</a>
            <a href="{{ route('menu') }}">Carta</a>
            <a href="{{ route('bookings.create') }}">Reserva</a>

            @auth
            @if (auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}">Administració</a>
            @endif
            <a href="{{ route('bookings.mine') }}">Les meves reserves</a>
            <a href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>
            <form class="inline" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Tanca la sessió</button>
            </form>
            @else
            <a href="{{ route('login') }}">Inicia sessió</a>
            <a href="{{ route('register') }}">Registra't</a>
            @endauth
        </nav>
    </header>

    <main>
        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>

</html>