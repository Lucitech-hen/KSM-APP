<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'KSM Dashboard'))</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-body">
    <main class="auth-shell">
        <section class="auth-panel">
            <div class="brand-mark mb-4">
                <span class="brand-icon"><i class="bi bi-wallet2"></i></span>
                <div>
                    <p class="eyebrow mb-1">KSM Finance</p>
                    <h1 class="h4 mb-0">@yield('heading', 'Welcome back')</h1>
                </div>
            </div>

            @include('partials.flash')
            @yield('content')
        </section>
    </main>
</body>
</html>
