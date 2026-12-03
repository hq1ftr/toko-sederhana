
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Toko Sederhana')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                Toko Sederhana
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav me-auto">

                    {{-- Menu untuk pengguna yang sudah login --}}
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('categories.index') }}">
                                Kategori
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('products.index') }}">
                                Produk
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('suppliers.index') }}">
                                Supplier
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('stock-movements.index') }}">
                                Riwayat Stok
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('pos.index') }}">
                                Kasir (POS)
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('sales.index') }}">
                                Penjualan
                            </a>
                        </li>
                    @endauth

                </ul>

                <ul class="navbar-nav">

                    {{-- Informasi dan tombol logout untuk pengguna login --}}
                    @auth
                        <li class="nav-item">
                            <span class="nav-link text-white">
                                Halo, {{ Auth::user()->name }}
                            </span>
                        </li>

                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit" class="btn btn-outline-light btn-sm mt-1">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @endauth

                    {{-- Menu untuk pengguna yang belum login --}}
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                Login
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                Register
                            </a>
                        </li>
                    @endguest

                </ul>

            </div>
        </div>
    </nav>

    <main class="container py-4">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>