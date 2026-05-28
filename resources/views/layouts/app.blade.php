<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css'])
</head>
<body>
    <div id="app">
        <nav class="navbar" style="display: flex; justify-content: space-between; align-items: center; padding: 10px 20px; background: #fff; border-bottom: 1px solid #e0e4ef;">
            <a class="navbar-brand" href="{{ url('/') }}" style="text-decoration: none; font-weight: 700; color: #1a1a2e;">
                <span style="width: 10px; height: 10px; background: #e74c3c; display: inline-block; border-radius: 50%;"></span> Vida NRR
            </a>
            
            <div>
                @auth
                    <span style="margin-right: 15px; font-size: 0.9rem; color: #555577;">{{ Auth::user()->name }}</span>
                    <a href="{{ route('logout') }}" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       style="color: #e74c3c; font-size: 0.9rem; font-weight: 600; text-decoration: none;">
                        Salir
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none" style="display: none;">
                        @csrf
                    </form>
                @endauth
            </div>
        </nav>

        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>


