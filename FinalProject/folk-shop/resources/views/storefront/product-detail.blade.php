@extends('layouts.storefront')

@section('title', $product->name . ' — FolkShop')

@section('content')
<div class="container pt-3">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}" class="text-decoration-none">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active text-truncate" style="max-width:280px;">{{ $product->name }}</li>
        </ol>
    </nav>

    {{-- Main Product Panel --}}
    <div class="fs-card p-3 p-md-4 mb-4">
        <div class="row g-4">
            {{-- Left Image --}}
            <div class="col-lg-5">
                <div class="position-relative rounded-4 overflow-hidden border bg-sand" style="aspect-ratio:1/1;">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover">
                    @if($product->discount_percent > 0)
                        <span class="fs-discount-badge fs-6 px-3 py-1">-{{ $product->discount_percent }}%</span>
                    @endif
                    @if($product->is_flash_sale)
                        <span class="fs-flash-badge px-3 py-1"><i class="bi bi-lightning-charge-fill me-1"></i>Flash Deal</span>
                    @endif
                </div>
            </div>

            {{-- Right Details & Actions --}}
            <div class="col-lg-7 d-flex flex-column">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <a href="{{ route('catalog.index', ['category' => $product->category->slug]) }}" class="badge badge-soft-primary text-decoration-none px-3 py-2">
                        <i class="bi {{ $product->category->icon }} me-1"></i>{{ $product->category->name }}
                    </a>
                    @if($product->stock > 0)
                        <span class="badge badge-soft-success px-3 py-2"><i class="bi bi-check-circle me-1"></i>Stok Tersedia ({{ $product->stock }})</span>
                    @else
                        <span class="badge badge-soft-danger px-3 py-2">Stok Habis</span>
                    @endif
                </div>

                <h2 class="font-display fw-bold text-ink mb-2">{{ $product->name }}</h2>

                <div class="d-flex flex-wrap align-items-center gap-3 small text-warm-muted mb-3">
                    <span>
                        <i class="bi bi-star-fill text-warning me-1"></i>
                        <strong class="text-ink">{{ $product->rating_average > 0 ? number_format($product->rating_average, 1) : 'Belum ada rating' }}</strong>
                        ({{ $product->review_total }} ulasan)
                    </span>
                    <span>&middot;</span>
                    <span><strong class="text-ink">{{ $product->sold_count }}</strong> terjual</span>
                    <span>&middot;</span>
                    <span>SKU: <code>{{ $product->sku }}</code></span>
                </div>

                {{-- Price Box --}}
                <div class="p-3 rounded-3 bg-sand mb-3">
                    <div class="d-flex align-items-baseline flex-wrap gap-2">
                        <span class="fs-2 fw-bold text-primary">@rupiah($product->price)</span>
                        @if($product->original_price && $product->original_price > $product->price)
                            <span class="text-warm-muted text-decoration-line-through fs-6">@rupiah($product->original_price)</span>
                            <span class="badge bg-danger">Hemat @rupiah($product->original_price - $product->price)</span>
                        @endif
                    </div>
                    <div class="small text-warm-muted mt-1">
                        <i class="bi bi-truck me-1 text-primary"></i>Dikirim dari <strong>{{ $product->store->city }}</strong> &middot; Berat {{ $product->weight_grams }}g &middot; Ongkir mulai Rp 10.000
                    </div>
                </div>

                @if($product->short_description)
                    <p class="text-warm-muted mb-3">{{ $product->short_description }}</p>
                @endif

                {{-- Purchase Form --}}
                @php
                    $isOwnProduct = auth()->check() && $product->store->user_id === auth()->id();
                @endphp

                @if($isOwnProduct)
                    <div class="alert alert-info border-0 rounded-3 small d-flex align-items-center justify-content-between">
                        <span><i class="bi bi-info-circle me-2"></i>Ini adalah produk dari toko Anda sendiri.</span>
                        <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-sm btn-primary">Edit Produk</a>
                    </div>
                @elseif($product->stock > 0)
                    <form action="{{ route('cart.store') }}" method="POST" class="mt-auto">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="d-flex align-items-center gap-3 mb-3">
                            <label class="small fw-bold text-ink mb-0">Kuantitas:</label>
                            <div class="input-group" style="width:140px;" data-qty-stepper>
                                <button type="button" class="btn btn-warm-sand" data-qty-dec><i class="bi bi-dash"></i></button>
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control text-center fw-bold">
                                <button type="button" class="btn btn-warm-sand" data-qty-inc><i class="bi bi-plus"></i></button>
                            </div>
                            <span class="small text-warm-muted">Tersisa {{ $product->stock }} buah</span>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" name="action" value="cart" class="btn btn-outline-primary px-4 py-2 rounded-3 flex-grow-1 flex-sm-grow-0">
                                <i class="bi bi-cart-plus me-1"></i>Masukkan Keranjang
                            </button>
                            <button type="submit" name="action" value="buy_now" class="btn btn-primary px-4 py-2 rounded-3 flex-grow-1 flex-sm-grow-0">
                                <i class="bi bi-lightning-charge-fill me-1"></i>Beli Sekarang
                            </button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-warning border-0 rounded-3 small">
                        <i class="bi bi-exclamation-circle me-1"></i>Maaf, stok produk ini sedang habis. Simpan ke Wishlist untuk memantau ketersediaannya.
                    </div>
                @endif

                {{-- Wishlist Toggle --}}
                <div class="mt-3 pt-3 border-top d-flex align-items-center justify-content-between">
                    <form action="{{ route('wishlist.toggle', $product) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm {{ $isWishlisted ? 'btn-danger' : 'btn-warm-sand' }} rounded-3">
                            <i class="bi {{ $isWishlisted ? 'bi-heart-fill' : 'bi-heart' }} me-1"></i>
                            {{ $isWishlisted ? 'Tersimpan di Wishlist' : 'Tambah ke Wishlist' }}
                        </button>
                    </form>
                    <span class="small text-warm-muted"><i class="bi bi-shield-check text-success me-1"></i>Garansi FolkShop 100% Aman</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Store Profile Banner Card --}}
    <div class="fs-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="fs-store-avatar" style="width:56px;height:56px;font-size:1.15rem;">{{ $product->store->initials }}</div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="fw-bold text-ink mb-0">{{ $product->store->name }}</h6>
                        @if($product->store->is_verified)
                            <span class="badge badge-soft-primary"><i class="bi bi-patch-check-fill me-1"></i>Official Store</span>
                        @endif
                    </div>
                    <div class="small text-warm-muted mt-1">
                        <i class="bi bi-geo-alt me-1"></i>{{ $product->store->city }}
                        &middot; {{ $storeStats['products_count'] }} Produk
                        &middot; {{ $storeStats['total_sold'] }} Terjual
                        &middot; <i class="bi bi-star-fill text-warning"></i> {{ $storeStats['avg_rating'] > 0 ? number_format($storeStats['avg_rating'], 1) : 'Baru' }}
                    </div>
                </div>
            </div>
            <a href="{{ route('stores.show', $product->store->slug) }}" class="btn btn-outline-primary btn-sm rounded-3 px-3">
                <i class="bi bi-shop me-1"></i>Kunjungi Toko
            </a>
        </div>
    </div>

    {{-- Description & Reviews Tabs --}}
    <div class="fs-card p-3 p-md-4 mb-4">
        <ul class="nav nav-tabs mb-4" id="productDetailTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-semibold text-ink" id="desc-tab" data-bs-toggle="tab" data-bs-target="#descPane" type="button">
                    Deskripsi &amp; Spesifikasi
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold text-ink" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviewsPane" type="button">
                    Ulasan Pembeli ({{ $product->review_total }})
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="descPane">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div style="white-space: pre-line; line-height: 1.75;">{{ $product->description }}</div>
                    </div>
                    <div class="col-lg-4">
                        <div class="p-3 rounded-3 bg-sand">
                            <h6 class="fw-bold text-ink mb-3">Spesifikasi Produk</h6>
                            <table class="table table-sm table-borderless small mb-0">
                                <tr><td class="text-warm-muted">Kategori</td><td class="fw-semibold">{{ $product->category->name }}</td></tr>
                                <tr><td class="text-warm-muted">SKU</td><td class="fw-semibold">{{ $product->sku }}</td></tr>
                                <tr><td class="text-warm-muted">Berat</td><td class="fw-semibold">{{ $product->weight_grams }} gram</td></tr>
                                <tr><td class="text-warm-muted">Stok</td><td class="fw-semibold">{{ $product->stock }} unit</td></tr>
                                <tr><td class="text-warm-muted">Dikirim Dari</td><td class="fw-semibold">{{ $product->store->city }}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="reviewsPane">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-sand text-center">
                            <div class="display-4 fw-bold text-primary">{{ number_format($product->rating_average, 1) }}</div>
                            <div class="mb-1 text-warning">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= round($product->rating_average) ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </div>
                            <div class="small text-warm-muted mb-3">Berdasarkan {{ $product->review_total }} ulasan</div>

                            @foreach($ratingBreakdown as $star => $info)
                                <div class="d-flex align-items-center gap-2 small mb-1">
                                    <span style="width:28px;">{{ $star }}★</span>
                                    <div class="progress flex-grow-1" style="height:8px;">
                                        <div class="progress-bar bg-warning" style="width: {{ $info['percent'] }}%"></div>
                                    </div>
                                    <span class="text-warm-muted" style="width:28px;">{{ $info['count'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-8">
                        @if($reviews->isEmpty())
                            <div class="text-center py-4 text-warm-muted">
                                <i class="bi bi-chat-square-text fs-2 d-block mb-2"></i>
                                Belum ada ulasan untuk produk ini. Jadilah yang pertama memberi ulasan setelah menyelesaikan pesanan!
                            </div>
                        @else
                            <div class="d-flex flex-column gap-3">
                                @foreach($reviews as $review)
                                    <div class="pb-3 border-bottom">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <div class="fw-bold text-ink small">{{ $review->user->name ?? 'Pembeli FolkShop' }}</div>
                                            <small class="text-warm-muted">{{ $review->created_at->format('d M Y') }}</small>
                                        </div>
                                        <div class="text-warning small mb-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                            @endfor
                                        </div>
                                        <p class="small mb-0">{{ $review->comment }}</p>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-3">{{ $reviews->links() }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if($relatedProducts->isNotEmpty())
        <section class="mb-4">
            <h5 class="fw-bold text-ink mb-3">Produk Serupa di Kategori {{ $product->category->name }}</h5>
            <div class="row row-cols-2 row-cols-md-4 g-3">
                @foreach($relatedProducts as $relProduct)
                    <div class="col">
                        <x-product-card :product="$relProduct" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
