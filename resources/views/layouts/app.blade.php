<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @php
        use Illuminate\Support\Facades\Auth;
    @endphp
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        body {
            background-color: #f0ebe5;
            color: #000;
        }
        .navbar {
            background-color: #000;
            border-bottom: 1px solid #333;
        }
        .navbar-light .navbar-brand,
        .navbar-light .nav-link {
            color: #fff !important;
        }
        .navbar-light .nav-link:hover {
            color: #8b7355 !important;
        }
        .btn-primary {
            background-color: #000;
            border-color: #000;
        }
        .btn-primary:hover {
            background-color: #8b7355;
            border-color: #8b7355;
        }
        .btn-success {
            background-color: #8b7355;
            border-color: #8b7355;
        }
        .btn-success:hover {
            background-color: #6b5344;
            border-color: #6b5344;
        }
        .btn-info {
            background-color: #5a7a8c;
            border-color: #5a7a8c;
        }
        .btn-info:hover {
            background-color: #465a6e;
            border-color: #465a6e;
        }
        .btn-light {
            background-color: #faf6f1;
            color: #000;
            border: 1px solid #e8dfd8;
        }
        .btn-light:hover {
            background-color: #f2ece5;
            color: #000;
        }
        .card {
            border-color: #e8dfd8;
            background-color: #fffbf7;
        }
        .card-header {
            background-color: #faf6f1;
            border-color: #e8dfd8;
        }
        .alert {
            background-color: #faf6f1;
            border-color: #e8dfd8;
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-light shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'PawMart') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                {{-- @var \Illuminate\Support\Facades\Auth Auth --}}
                <div class="collapse navbar-collapse" id="navbarNav">
                    <form class="d-flex mx-auto mb-2 mb-lg-0" method="GET" action="{{ route('products.index') }}">
                        <input class="form-control me-2" type="search" name="search" placeholder="Search products" value="{{ request('search') }}" style="width: 300px;">
                        <button class="btn btn-light" type="submit">Search</button>
                    </form>

                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('products.index') }}">Products</a>
                        </li>
                        @auth
                            @if(\Auth::user()->isAdmin())
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.dashboard.index') }}">Admin</a>
                                </li>
                            @endif
                            @if(!\Auth::user()->isAdmin())
                                <li class="nav-item">
                                    @php
                                        /** @var \App\Models\User $user */
                                        $user = Auth::user();
                                        $cartCount = $user->cartItems()->sum('quantity');
                                    @endphp
                                    <a class="nav-link" href="{{ route('cart.index') }}">Cart @if($cartCount) ({{ $cartCount }})@endif</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('orders.index') }}">Orders</a>
                                </li>
                            @endif
                        @endauth
                        @guest
                            @if (\Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                                </li>
                            @endif
                            @if (\Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">Register</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ \Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('user.profile.edit') }}">
                                            Profile
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            Logout
                                        </a>
                                    </li>
                                </ul>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            <div class="container">
                @if(session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
