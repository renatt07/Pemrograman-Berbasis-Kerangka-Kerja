@extends('layouts.storefront')

@section('title', 'FolkShop — Belanja Kebutuhan Harian & Karya Lokal')

@section('content')
<div class="container pt-3">
    {{-- 1. Hero Promo Carousel + 2 Mini Banners (Shopee-Inspired Structure) --}}
    <section class="row g-3 mb-4">
        <div class="col-lg-8">
            <div id="folkHeroCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#folkHeroCarousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#folkHeroCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#folkHeroCarousel" data-bs-slide-to="2"></button>
                </div>
                <div class="carousel-inner rounded-4 shadow-sm">
                    <div class="carousel-item active">
                        <div class="fs-hero-slide fs-hero-slide-1">
                            <span class="badge bg-warning text-dark align-self-start px-3 py-2 rounded-pill fw-bold mb-3">
                                <i class="bi bi-lightning-charge-fill me-1"></i>FESTIVAL BELANJA FOLKSHOP
                            </span>
                            <h1 class="font-display fw-bold mb-2" style="max-width:480px;">Semua Kebutuhan Harian &amp; Karya Pilihan dalam Satu Tempat</h1>
                            <p class="text-white-50 mb-4" style="max-width:460px;">
                                Gunakan kode <strong class="text-white">FOLK10</strong> untuk diskon 10% hingga Rp 50.000 di semua toko resmi!
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('catalog.index') }}" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-3">
                                    Jelajahi Katalog <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                                <a href="{{ route('catalog.index', ['flash_sale' => 1]) }}" class="btn btn-outline-light fw-semibold px-4 py-2 rounded-3">
                                    Lihat Flash Deals
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="fs-hero-slide fs-hero-slide-2">
                            <span class="badge bg-white text-success align-self-start px-3 py-2 rounded-pill fw-bold mb-3">
                                <i class="bi bi-cup-hot-fill me-1"></i>KURASI RUMAH &amp; KOPI NUSANTARA
                            </span>
                            <h2 class="font-display fw-bold mb-2" style="max-width:480px;">Hangatkan Ruang Kerja &amp; Ritual Kopi Pagi Anda</h2>
                            <p class="text-white-50 mb-4" style="max-width:460px;">
                                Koleksi kopi single-origin Gayo, lampu keramik terracotta, dan stoneware artisan langsung dari pengrajin lokal.
                            </p>
                            <div>
                                <a href="{{ route('catalog.index', ['category' => 'rumah-dekorasi']) }}" class="btn btn-light text-success fw-bold px-4 py-2 rounded-3">
                                    Belanja Rumah &amp; Dekorasi <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="fs-hero-slide fs-hero-slide-3">
                            <span class="badge bg-dark text-warning align-self-start px-3 py-2 rounded-pill fw-bold mb-3">
                                <i class="bi bi-laptop me-1"></i>SETUP PRODUKTIF &amp; GADGET
                            </span>
                            <h2 class="font-display fw-bold mb-2" style="max-width:480px;">Upgrade Meja Kerja dengan Diskon Hingga 30%</h2>
                            <p class="text-white-50 mb-4" style="max-width:460px;">
                                Headphone ANC, Mechanical Keyboard 75%, hingga GaN Charger 65W bergaransi resmi dari Karya Tech Official.
                            </p>
                            <div>
                                <a href="{{ route('catalog.index', ['category' => 'elektronik-gadget']) }}" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-3">
                                    Cek Elektronik &amp; Gadget <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#folkHeroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#folkHeroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>

        <div class="col-lg-4 d-flex flex-column gap-3">
            <a href="{{ route('catalog.index', ['discount' => 1]) }}" class="fs-hero-mini fs-hero-mini-1">
                <div>
                    <span class="badge bg-primary mb-2">PROMO SPESIAL</span>
                    <h5 class="font-display fw-bold mb-1">Potongan Langsung Rp 25rb</h5>
                    <p class="small mb-0 opacity-75">Pakai kode <strong>HEMAT25K</strong> min. belanja Rp 150.000.</p>
                </div>
                <span class="fw-bold small text-primary">Belanja Produk Diskon <i class="bi bi-arrow-right"></i></span>
            </a>

            <a href="{{ route('register', ['as' => 'seller']) }}" class="fs-hero-mini fs-hero-mini-2">
                <div>
                    <span class="badge bg-success mb-2">SELLER CENTER</span>
                    <h5 class="font-display fw-bold mb-1">Buka Toko Gratis di FolkShop</h5>
                    <p class="small mb-0 opacity-75">Kelola katalog, terima pesanan, dan pantau laporan penjualan.</p>
                </div>
                <span class="fw-bold small text-success">Mulai Berjualan <i class="bi bi-arrow-right"></i></span>
            </a>
        </div>
    </section>

    {{-- 2. Active Vouchers Strip --}}
    @if($activeVouchers->isNotEmpty())
        <section class="mb-4">
            <div class="row g-2 g-md-3">
                @foreach($activeVouchers as $voucher)
                    <div class="col-md-4">
                        <div class="fs-voucher-card d-flex align-items-center justify-content-between gap-2 h-100">
                            <div class="min-w-0">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary">{{ $voucher->code }}</span>
                                    <span class="fw-bold small text-ink text-truncate">{{ $voucher->name }}</span>
                                </div>
                                <div class="text-warm-muted mt-1" style="font-size:0.75rem;">
                                    Min. belanja @rupiah($voucher->min_purchase)
                                    @if($voucher->type === 'percentage' && $voucher->max_discount)
                                        &middot; Maks. @rupiah($voucher->max_discount)
                                    @endif
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary flex-shrink-0" data-copy-code="{{ $voucher->code }}">
                                <i class="bi bi-clipboard me-1"></i>Salin
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 3. Kategori Pilihan (8-Grid Shopee Style) --}}
    <section class="fs-card p-3 p-md-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold text-ink mb-0"><i class="bi bi-grid-fill text-primary me-2"></i>Kategori Pilihan</h5>
            </div>
            <a href="{{ route('catalog.index') }}" class="small fw-semibold text-decoration-none">
                Lihat Semua <i class="bi bi-chevron-right"></i>
            </a>
        </div>
        <div class="row row-cols-2 row-cols-sm-4 row-cols-lg-8 g-2 g-md-3">
            @foreach($categories as $category)
                <div class="col">
                    <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" class="fs-category-tile">
                        <span class="fs-category-icon"><i class="bi {{ $category->icon }}"></i></span>
                        <span class="fw-semibold" style="font-size:0.8rem;line-height:1.25;">{{ $category->name }}</span>
                        <span class="text-warm-muted" style="font-size:0.7rem;">{{ $category->products_count }} produk</span>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 4. Flash Deals Hari Ini (with live JS countdown) --}}
    @if($flashSaleProducts->isNotEmpty())
        <section class="fs-card p-3 p-md-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <h5 class="fw-bold text-primary mb-0">
                        <i class="bi bi-lightning-charge-fill me-1"></i>FLASH DEALS
                    </h5>
                    <div class="d-inline-flex align-items-center gap-1 ms-1" data-flash-countdown>
                        <span class="fs-timer-box" data-cd-h>00</span><span class="fw-bold">:</span>
                        <span class="fs-timer-box" data-cd-m>00</span><span class="fw-bold">:</span>
                        <span class="fs-timer-box" data-cd-s>00</span>
                    </div>
                </div>
                <a href="{{ route('catalog.index', ['flash_sale' => 1]) }}" class="small fw-semibold text-decoration-none">
                    Lihat Semua Promo <i class="bi bi-chevron-right"></i>
                </a>
            </div>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3">
                @foreach($flashSaleProducts as $product)
                    <div class="col">
                        <x-product-card :product="$product" :show-flash-bar="true" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 5. Toko Unggulan (Multi-Seller Showcase) --}}
    @if($featuredStores->isNotEmpty())
        <section class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-ink mb-0"><i class="bi bi-shop text-primary me-2"></i>Toko Pilihan FolkShop</h5>
                <span class="small text-warm-muted">Penjual Terverifikasi</span>
            </div>
            <div class="row g-3">
                @foreach($featuredStores as $store)
                    <div class="col-md-4">
                        <div class="fs-card p-3 h-100 d-flex flex-column justify-content-between">
                            <div class="d-flex align-items-start gap-3">
                                <div class="fs-store-avatar">{{ $store->initials }}</div>
                                <div class="min-w-0">
                                    <div class="d-flex align-items-center gap-1">
                                        <h6 class="fw-bold text-ink mb-0 text-truncate">{{ $store->name }}</h6>
                                        @if($store->is_verified)
                                            <i class="bi bi-patch-check-fill text-primary" title="Toko Resmi Terverifikasi"></i>
                                        @endif
                                    </div>
                                    <div class="small text-warm-muted mt-1">
                                        <i class="bi bi-geo-alt me-1"></i>{{ $store->city }}
                                        &middot; {{ $store->products_count }} Produk
                                        @if($store->reviews_avg_rating)
                                            &middot; <i class="bi bi-star-fill text-warning"></i> {{ number_format($store->reviews_avg_rating, 1) }}
                                        @endif
                                    </div>
                                    <p class="small text-warm-muted mt-2 mb-0" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                        {{ $store->description }}
                                    </p>
                                </div>
                            </div>
                            <div class="mt-3 pt-2 border-top text-end">
                                <a href="{{ route('stores.show', $store->slug) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                    Kunjungi Toko <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 6. Rekomendasi Produk Terlaris --}}
    <section class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold text-ink mb-0"><i class="bi bi-stars text-primary me-2"></i>Rekomendasi Untukmu</h5>
                <small class="text-warm-muted">Produk terlaris dan paling disukai di FolkShop</small>
            </div>
            <a href="{{ route('catalog.index') }}" class="btn btn-outline-primary btn-sm rounded-3">
                Lihat Semua Produk <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
            @foreach($recommendedProducts as $product)
                <div class="col">
                    <x-product-card :product="$product" />
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
