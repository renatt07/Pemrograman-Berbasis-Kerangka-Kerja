@extends('layouts.storefront')

@section('title', ($selectedCategory ? $selectedCategory->name . ' — ' : 'Katalog Produk — ') . 'FolkShop')

@section('content')
<div class="container pt-3">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog.index') }}" class="text-decoration-none">Katalog Produk</a></li>
            @if($selectedCategory)
                <li class="breadcrumb-item active text-ink fw-semibold">{{ $selectedCategory->name }}</li>
            @endif
        </ol>
    </nav>

    <div class="row g-4">
        {{-- Desktop Filter Sidebar --}}
        <aside class="col-lg-3 d-none d-lg-block">
            <div class="fs-card p-3 sticky-top" style="top: 105px;">
                @include('storefront.partials.catalog-filters', ['formId' => 'desktopFilterForm'])
            </div>
        </aside>

        {{-- Product Results Column --}}
        <div class="col-lg-9">
            {{-- Sort & Mobile Filter Bar --}}
            <div class="fs-card p-3 mb-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-warm-sand btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileFilterOffcanvas">
                            <i class="bi bi-funnel-fill me-1 text-primary"></i>Filter
                        </button>
                        <div class="small text-warm-muted">
                            Menampilkan <strong class="text-ink">{{ $products->total() }}</strong> produk
                            @if(request('q'))
                                untuk kata kunci "<strong class="text-primary">{{ request('q') }}</strong>"
                            @endif
                        </div>
                    </div>

                    <form action="{{ route('catalog.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        @foreach(request()->except(['sort', 'page']) as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                        <label for="sortSelect" class="small text-warm-muted mb-0 d-none sm-inline">Urutkan:</label>
                        <select id="sortSelect" name="sort" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                            <option value="bestseller" {{ $sort === 'bestseller' ? 'selected' : '' }}>Terlaris</option>
                            <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                            <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                            <option value="rating" {{ $sort === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                        </select>
                    </form>
                </div>

                {{-- Active Filter Chips --}}
                @php
                    $hasFilters = request()->anyFilled(['q', 'category', 'min_price', 'max_price', 'city', 'rating', 'discount', 'flash_sale', 'in_stock']);
                @endphp
                @if($hasFilters)
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-2 border-top">
                        <span class="small text-warm-muted">Filter aktif:</span>
                        @if($selectedCategory)
                            <span class="badge badge-soft-primary px-2 py-1">Kategori: {{ $selectedCategory->name }}</span>
                        @endif
                        @if(request('city'))
                            <span class="badge badge-soft-primary px-2 py-1">Kota: {{ request('city') }}</span>
                        @endif
                        @if(request('min_price') || request('max_price'))
                            <span class="badge badge-soft-primary px-2 py-1">
                                Harga: {{ request('min_price') ? 'Rp '.number_format((float)request('min_price'),0,',','.') : '0' }} – {{ request('max_price') ? 'Rp '.number_format((float)request('max_price'),0,',','.') : '∞' }}
                            </span>
                        @endif
                        @if(request('rating'))
                            <span class="badge badge-soft-warning px-2 py-1">{{ request('rating') }}★ ke atas</span>
                        @endif
                        @if(request()->boolean('flash_sale'))
                            <span class="badge badge-soft-warning px-2 py-1">Flash Deals</span>
                        @endif
                        @if(request()->boolean('discount'))
                            <span class="badge badge-soft-danger px-2 py-1">Sedang Diskon</span>
                        @endif
                        @if(request()->boolean('in_stock'))
                            <span class="badge badge-soft-success px-2 py-1">Stok Tersedia</span>
                        @endif
                        <a href="{{ route('catalog.index') }}" class="small text-danger fw-semibold text-decoration-none ms-auto">
                            <i class="bi bi-x-circle me-1"></i>Reset Filter
                        </a>
                    </div>
                @endif
            </div>

            {{-- Product Grid --}}
            @if($products->isEmpty())
                <div class="fs-card p-5 text-center">
                    <i class="bi bi-search display-4 text-warm-muted d-block mb-3"></i>
                    <h5 class="fw-bold text-ink">Produk Tidak Ditemukan</h5>
                    <p class="text-warm-muted small mb-4">Coba ubah kata kunci pencarian atau kurangi filter yang diterapkan.</p>
                    <a href="{{ route('catalog.index') }}" class="btn btn-primary rounded-3 px-4">Lihat Semua Produk</a>
                </div>
            @else
                <div class="row row-cols-2 row-cols-md-3 g-3">
                    @foreach($products as $product)
                        <div class="col">
                            <x-product-card :product="$product" />
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Mobile Filter Offcanvas --}}
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileFilterOffcanvas" style="background: var(--fs-bg);">
    <div class="offcanvas-header border-bottom bg-white">
        <h6 class="offcanvas-title fw-bold"><i class="bi bi-funnel-fill text-primary me-2"></i>Filter Produk</h6>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        @include('storefront.partials.catalog-filters', ['formId' => 'mobileFilterForm'])
    </div>
</div>
@endsection
