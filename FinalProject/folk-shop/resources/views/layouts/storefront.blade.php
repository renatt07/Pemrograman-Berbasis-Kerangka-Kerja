<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FolkShop — Marketplace Kebutuhan Harian & Karya Lokal')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/folkshop.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- Top Utility Bar --}}
    <div class="fs-topbar py-1 d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                @auth
                    @if(auth()->user()->isSeller())
                        <a href="{{ route('seller.dashboard') }}"><i class="bi bi-shop me-1"></i>Seller Center</a>
                    @elseif(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"><i class="bi bi-shield-lock me-1"></i>Admin Panel</a>
                    @else
                        <a href="{{ route('account.profile') }}#buka-toko"><i class="bi bi-shop-window me-1"></i>Mulai Berjualan di FolkShop</a>
                    @endif
                @else
                    <a href="{{ route('register', ['as' => 'seller']) }}"><i class="bi bi-shop-window me-1"></i>Mulai Berjualan</a>
                @endauth
                <span class="opacity-50">|</span>
                <a href="{{ route('catalog.index', ['flash_sale' => 1]) }}"><i class="bi bi-lightning-charge-fill me-1"></i>Flash Deals Hari Ini</a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-shield-check me-1"></i>100% Transaksi Aman</span>
                @auth
                    <span class="opacity-50">|</span>
                    <a href="{{ route('orders.index') }}"><i class="bi bi-box-seam me-1"></i>Lacak Pesanan</a>
                @endauth
            </div>
        </div>
    </div>

    {{-- Sticky Terracotta Main Header --}}
    <header class="fs-header py-2 py-md-3">
        <div class="container">
            <div class="row align-items-center g-2 g-md-3">
                {{-- Brand --}}
                <div class="col-6 col-lg-2 order-1">
                    <a href="{{ route('home') }}" class="fs-brand">
                        <span class="fs-brand-icon"><i class="bi bi-bag-heart-fill"></i></span>
                        <span>
                            <span class="fs-brand-name d-block">FolkShop</span>
                            <small class="d-none d-xl-block text-white-50" style="font-size:0.65rem;letter-spacing:0.06em;">TOKOKU MARKETPLACE</small>
                        </span>
                    </a>
                </div>

                {{-- Search Bar (Centered like Shopee) --}}
                <div class="col-12 col-lg-7 order-3 order-lg-2">
                    <form action="{{ route('catalog.index') }}" method="GET" class="fs-search-wrap d-flex align-items-center">
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            class="form-control"
                            placeholder="Cari kopi gayo, headphone ANC, kemeja linen, atau nama toko..."
                            aria-label="Cari produk di FolkShop"
                        >
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <button type="submit" class="btn btn-primary flex-shrink-0">
                            <i class="bi bi-search me-1"></i><span class="d-none d-sm-inline">Cari</span>
                        </button>
                    </form>
                    <div class="fs-search-shortcuts d-none d-lg-flex gap-3 mt-1 ps-1 overflow-hidden">
                        @foreach($navCategories->take(6) as $navCat)
                            <a href="{{ route('catalog.index', ['category' => $navCat->slug]) }}">{{ $navCat->name }}</a>
                        @endforeach
                    </div>
                </div>

                {{-- Actions: Wishlist, Cart, Account --}}
                <div class="col-6 col-lg-3 order-2 order-lg-3 d-flex align-items-center justify-content-end gap-2">
                    <a href="{{ route('wishlist.index') }}" class="fs-icon-btn" title="Wishlist Favorit">
                        <i class="bi bi-heart"></i>
                        @if($wishlistCount > 0)
                            <span class="fs-icon-badge" id="navWishlistBadge">{{ $wishlistCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('cart.index') }}" class="fs-icon-btn" title="Keranjang Belanja">
                        <i class="bi bi-cart3"></i>
                        @if($cartCount > 0)
                            <span class="fs-icon-badge" id="navCartBadge">{{ $cartCount }}</span>
                        @endif
                    </a>

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm rounded-3 d-flex align-items-center gap-2 py-2 px-2 px-sm-3 fw-semibold text-ink dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:24px;height:24px;font-size:0.75rem;">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="d-none d-sm-inline text-truncate" style="max-width:95px;">{{ auth()->user()->name }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2 p-2" style="min-width: 230px;">
                                <li class="px-2 py-1 border-bottom mb-1">
                                    <div class="fw-bold text-ink small">{{ auth()->user()->name }}</div>
                                    <div class="text-warm-muted" style="font-size:0.74rem;">{{ auth()->user()->email }}</div>
                                    <span class="badge badge-soft-primary mt-1">{{ auth()->user()->roleLabel() }}</span>
                                </li>
                                @if(auth()->user()->isAdmin())
                                    <li><a class="dropdown-item rounded-2 py-2" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2 text-primary"></i>Admin Dashboard</a></li>
                                @elseif(auth()->user()->isSeller())
                                    <li><a class="dropdown-item rounded-2 py-2" href="{{ route('seller.dashboard') }}"><i class="bi bi-shop me-2 text-primary"></i>Seller Center</a></li>
                                @endif
                                <li><a class="dropdown-item rounded-2 py-2" href="{{ route('orders.index') }}"><i class="bi bi-bag-check me-2 text-primary"></i>Pesanan Saya</a></li>
                                <li><a class="dropdown-item rounded-2 py-2" href="{{ route('wishlist.index') }}"><i class="bi bi-heart me-2 text-primary"></i>Produk Favorit</a></li>
                                <li><a class="dropdown-item rounded-2 py-2" href="{{ route('account.addresses.index') }}"><i class="bi bi-geo-alt me-2 text-primary"></i>Buku Alamat</a></li>
                                <li><a class="dropdown-item rounded-2 py-2" href="{{ route('account.profile') }}"><i class="bi bi-person-gear me-2 text-primary"></i>Pengaturan Akun</a></li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item rounded-2 py-2 text-danger fw-semibold">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="d-flex align-items-center gap-1">
                            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light fw-semibold px-2 px-sm-3 py-2">Masuk</a>
                            <a href="{{ route('register') }}" class="btn btn-sm btn-light text-primary fw-bold px-2 px-sm-3 py-2 d-none d-sm-inline-block">Daftar</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Flash Notifications --}}
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 alert-auto-dismiss d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i> Mohon periksa kembali isian Anda:</div>
                <ul class="mb-0 ps-3 small">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    {{-- Main Page Content --}}
    <main class="flex-grow-1 pb-5">
        @yield('content')
    </main>

    {{-- Warm Espresso Footer --}}
    <footer class="fs-footer pt-5 pb-4 mt-auto">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="fs-brand-icon"><i class="bi bi-bag-heart-fill"></i></span>
                        <span class="fs-brand-name text-white">FolkShop</span>
                    </div>
                    <p class="small text-white-50 mb-3">
                        FolkShop (TOKOKU) adalah platform e-commerce multi-seller yang memudahkan Anda berbelanja kebutuhan harian, gadget, fashion, hingga karya lokal dalam satu tempat yang aman dan terstruktur.
                    </p>
                    <div class="d-flex gap-2">
                        <span class="badge bg-white bg-opacity-10 text-light fw-normal px-3 py-2"><i class="bi bi-shield-check me-1"></i>Pembayaran Aman</span>
                        <span class="badge bg-white bg-opacity-10 text-light fw-normal px-3 py-2"><i class="bi bi-truck me-1"></i>Lacak Resi</span>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="text-white fw-bold mb-3">Jelajahi</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('catalog.index') }}">Semua Produk</a></li>
                        <li><a href="{{ route('catalog.index', ['flash_sale' => 1]) }}">Flash Deals</a></li>
                        <li><a href="{{ route('catalog.index', ['sort' => 'bestseller']) }}">Produk Terlaris</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Kategori Populer</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        @foreach($navCategories->take(5) as $cat)
                            <li><a href="{{ route('catalog.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Layanan & Mitra</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('register', ['as' => 'seller']) }}">Daftar Sebagai Penjual</a></li>
                        <li><a href="{{ route('cart.index') }}">Keranjang Belanja</a></li>
                        <li><a href="{{ route('orders.index') }}">Riwayat & Status Pesanan</a></li>
                        <li class="text-white-50"><i class="bi bi-envelope me-1"></i>support@folkshop.id</li>
                    </ul>
                </div>
            </div>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 gap-2 small text-white-50">
                <div>&copy; {{ date('Y') }} <strong class="text-white">FolkShop (TOKOKU)</strong> — Final Project Web Framework PBKK (Laravel 12 &amp; Bootstrap 5).</div>
                <div>Dirancang hangat dengan <i class="bi bi-heart-fill text-primary"></i> untuk pengalaman belanja terbaik.</div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/folkshop.js') }}"></script>
    @stack('scripts')
</body>
</html>
