<!DOCTYPE html>
@php($rtl = app()->getLocale() === 'ar')
<html lang="{{ app()->getLocale() }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('messages.app_name')) | {{ __('messages.app_name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/{{ $rtl ? 'bootstrap.rtl.min.css' : 'bootstrap.min.css' }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :focus-visible { outline: 3px solid #ffbf47; outline-offset: 2px; }
        .skip-link { position: absolute; left: -999px; top: 0; z-index: 2000; }
        .skip-link:focus { left: 0; }
        .stat-card .display-6 { font-weight: 700; }
        body.high-contrast { background: #000 !important; color: #fff !important; }
        body.high-contrast .card, body.high-contrast .table { background: #111 !important; color: #fff !important; }
    </style>
</head>
<body>
<a class="skip-link btn btn-warning" href="#main">{{ __('messages.skip_to_content') }}</a>

<nav class="navbar navbar-expand-lg bg-primary navbar-dark" aria-label="{{ __('messages.main_navigation') }}">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}"><i class="bi bi-book" aria-hidden="true"></i> {{ __('messages.app_name') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            @auth
            <ul class="navbar-nav me-auto">
                @can('dashboard.view')<li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">{{ __('messages.dashboard') }}</a></li>@endcan
                @can('books.view')<li class="nav-item"><a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}">{{ __('messages.books') }}</a></li>@endcan
                @can('catalog.manage')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('authors.*') ? 'active' : '' }}" href="{{ route('authors.index') }}">{{ __('messages.authors') }}</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">{{ __('messages.categories') }}</a></li>
                @endcan
                @can('loans.view')<li class="nav-item"><a class="nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}" href="{{ route('loans.index') }}">{{ __('messages.loans') }}</a></li>@endcan
                @can('users.manage')<li class="nav-item"><a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">{{ __('messages.users') }}</a></li>@endcan
            </ul>
            @endauth
            <div class="d-flex align-items-center gap-2 text-white">
                <button type="button" class="btn btn-sm btn-outline-light" id="text-larger" aria-label="{{ __('messages.increase_text') }}">A+</button>
                <button type="button" class="btn btn-sm btn-outline-light" id="text-smaller" aria-label="{{ __('messages.decrease_text') }}">A-</button>
                <button type="button" class="btn btn-sm btn-outline-light" id="contrast" aria-label="{{ __('messages.high_contrast') }}"><i class="bi bi-circle-half" aria-hidden="true"></i></button>
                <a class="btn btn-sm btn-light" href="{{ route('lang.switch', $rtl ? 'en' : 'ar') }}" hreflang="{{ $rtl ? 'en' : 'ar' }}">{{ $rtl ? 'English' : 'العربية' }}</a>
                @auth
                    <span class="small">{{ auth()->user()->name }} ({{ __('messages.'.auth()->user()->role) }})</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="btn btn-sm btn-danger">{{ __('messages.logout') }}</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main id="main" class="container py-4" tabindex="-1">
    <div aria-live="polite">
        @if (session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-danger" role="alert">{{ session('error') }}</div>@endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
    </div>
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Accessibility helpers: text size and high-contrast preferences are remembered in the browser.
    (function () {
        var size = 100;
        try { size = parseInt(localStorage.getItem('fs') || '100', 10); if (localStorage.getItem('hc') === '1') document.body.classList.add('high-contrast'); } catch (e) {}
        function apply() { document.documentElement.style.fontSize = size + '%'; try { localStorage.setItem('fs', size); } catch (e) {} }
        apply();
        document.getElementById('text-larger').addEventListener('click', function () { size = Math.min(size + 10, 150); apply(); });
        document.getElementById('text-smaller').addEventListener('click', function () { size = Math.max(size - 10, 80); apply(); });
        document.getElementById('contrast').addEventListener('click', function () {
            var on = document.body.classList.toggle('high-contrast');
            try { localStorage.setItem('hc', on ? '1' : '0'); } catch (e) {}
        });
    })();
</script>
@stack('scripts')
</body>
</html>
