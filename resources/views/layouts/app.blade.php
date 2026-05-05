<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Kas Pribadi</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body>
    @auth
        <div class="app-layout">
            <!-- Sidebar -->
            <aside class="sidebar">
                <div class="sidebar-logo">
                    <i data-feather="pie-chart"></i> BukuKas
                </div>
                
                <nav>
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i data-feather="home"></i> Dashboard
                    </a>
                    <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                        <i data-feather="list"></i> Transaksi
                    </a>
                    <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i data-feather="tag"></i> Kategori
                    </a>
                </nav>

                <div style="margin-top: auto;">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link" style="background:none; border:none; width:100%; cursor:pointer; text-align:left;">
                            <i data-feather="log-out"></i> Logout
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="main-content">
                <div class="header-bar">
                    <h2>@yield('header')</h2>
                    <div class="user-profile flex items-center gap-2">
                        <i data-feather="user"></i>
                        <span>{{ Auth::user()->name }}</span>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-error">
                        <ul style="margin-left: 1.5rem;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    @else
        @yield('content')
    @endauth

    <script>
        feather.replace();
    </script>
</body>
</html>
