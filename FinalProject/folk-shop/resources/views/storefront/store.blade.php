@extends('layouts.storefront')

@section('title', $store->name . ' — Toko Resmi FolkShop')

@section('content')
<div class="container pt-3">
    {{-- Store Hero Card --}}
    <div class="fs-hero-slide fs-hero-slide-1 p-4 mb-4" style="min-height:auto;">
        <div class="row align-items-center g-3">
            <div class="col-lg-7 d-flex align-items-center gap-3">
                <div class="fs-store-avatar bg-white text-primary" style="width:72px;height:72px;font-size:1.5rem;background:#FAF6F0;color:var(--fs-primary);">
                    {{ $store->initials }}
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h3 class="font-display fw-bold mb-0 text-white">{{ $store->name }}</h3>
                        @if($store->is_verified)
                            <span class="badge bg-warning text-dark"><i class="bi bi-patch-check-fill me-1"></i>Official Store</span>
                        @endif
                    </div>
                    <div class="small text-white-50 mt-1">
                        <i class="bi bi-geo-alt me-1"></i>{{ $store->city }}
                        @if($store->phone) &middot; <i class="bi bi-telephone me-1"></i>{{ $store->phone }} @endif
                    </div>
                    @if($store->description)
                        <p class="small text-white-50 mt-2 mb-0">{{ $store->description }}</p>
                    @endif
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-2 text-center">
                    <div class="col-4">
                        <div class="p-2 rounded-3 bg-white bg-opacity-10">
                            <div class="fs-5 fw-bold text-white">{{ $store->products_count }}</div>
                            <div class="small text-white-50">Produk</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded-3 bg-white bg-opacity-10">
                            <div class="fs-5 fw-bold text-white">{{ $totalSold }}</div>
                            <div class="small text-white-50">Terjual</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded-3 bg-white bg-opacity-10">
                            <div class="fs-5 fw-bold text-warning">
                                <i class="bi bi-star-fill me-1"></i>{{ $store->reviews_avg_rating ? number_format($store->reviews_avg_rating, 1) : 'Baru' }}
                            </div>
                            <div class="small text-white-50">{{ $store->reviews_count }} Ulasan</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Store Search & Filter Bar --}}
    <div class="fs-card p-3 mb-4">
        <form action="{{ route('stores.show', $store->slug) }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari produk di {{ $store->name }}...">
            </div>
            <div class="col-6 col-md-3">
                <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Kategori Toko</option>
                    @foreach($storeCategories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="bestseller" {{ $sort === 'bestseller' ? 'selected' : '' }}>Terlaris</option>
                    <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Termurah</option>
                    <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Termahal</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">Cari</button>
            </div>
        </form>
    </div>

    @if($products->isEmpty())
        <div class="fs-card p-5 text-center">
            <i class="bi bi-box-seam display-5 text-warm-muted d-block mb-2"></i>
            <h6 class="fw-bold">Belum ada produk yang cocok di toko ini.</h6>
        </div>
    @else
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
            @foreach($products as $product)
                <div class="col">
                    <x-product-card :product="$product" />
                </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $products->links() }}</div>
    @endif
</div>
@endsection
