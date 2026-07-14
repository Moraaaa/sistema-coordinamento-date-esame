<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'MyUni')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/fase9-importazione.css') }}">

    @stack('head')
</head>
<body class="@yield('body_class')">
    @auth
        @if (auth()->user()->isAdmin())
            @include('partials.navbar-admin')
        @elseif (auth()->user()->isDocente())
            @include('partials.navbar-docente')
        @endif
    @endauth

    @unless (request()->routeIs('login'))
        @if (session('success'))
            <div class="container flash-container">
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="container flash-container">
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            </div>
        @endif
    @endunless

    @yield('content')

    <footer class="footer">
        <p>
            Sistema Web per il Coordinamento delle Date di Esame
        </p>
    </footer>

    @stack('scripts')
</body>
</html>
