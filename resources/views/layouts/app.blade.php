<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>FedyaGym</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <!-- Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="{{ asset('css/app.css') }}" rel="stylesheet">
<link href="{{ asset('css/home.css') }}" rel="stylesheet">
<link href="{{ asset('css/cart.css') }}" rel="stylesheet">
<link href="{{ asset('css/catalog.css') }}" rel="stylesheet">
<link href="{{ asset('css/product.css') }}" rel="stylesheet">
<link href="{{ asset('css/profile.css') }}" rel="stylesheet">
<link href="{{ asset('css/auth.css') }}" rel="stylesheet">
<link href="{{ asset('css/admin.css') }}" rel="stylesheet">

@yield('styles')

</head>
<body>
    <div class="container-xxl" >
        <nav class="navbar navbar-expand-lg bg-body-tertiary" style="background-color: transparent !important;">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('landing.home') }}">FedyaGym</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <div class="navbar-nav">
                        <a class="nav-link{{ request()->routeIs('catalog') ? ' active' : '' }}" 
   href="{{ route('catalog') }}">
   Каталог
</a>
                        <a class="nav-link{{ request()->routeIs('landing.contact') ? ' active' : '' }}" href="{{ route('landing.contact') }}">Где мы находимся?</a>
                        @auth
                            <a class="nav-link{{ request()->routeIs('landing.cart') ? ' active' : '' }}" href="{{ route('cart') }}">
                                Корзина
                            </a>
                        @endauth
                    </div>
                </div>
                @auth
                    <div class="d-flex gap-2">
                        <a class="btn btn-outline-secondary" href="{{ route('landing.profile') }}">Профиль</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-dark">Выйти</button>
                        </form>
                    </div>
                @else
                    <div class="d-flex gap-2">
                        <a class="btn btn-outline-secondary" href="{{ route('login') }}">Войти</a>
                        <a class="btn btn-dark" href="{{ route('register') }}">Регистрация</a>
                    </div>
                @endauth
            </div>
        </nav>
    </div>
    <main class="py-4">
        @yield('content')
    </main>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    @auth

    @endauth
    @stack('scripts')
</body>
</html>
