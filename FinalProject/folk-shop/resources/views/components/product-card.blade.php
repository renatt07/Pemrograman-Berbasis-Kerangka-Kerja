@props(['product', 'showFlashBar' => false])

<div class="fs-product-card">
    <a href="{{ route('catalog.show', $product->slug) }}" class="fs-product-thumb d-block text-decoration-none">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        @if($product->discount_percent > 0)
            <span class="fs-discount-badge">-{{ $product->discount_percent }}%</span>
        @endif
        @if($product->is_flash_sale)
            <span class="fs-flash-badge"><i class="bi bi-lightning-charge-fill"></i> Flash</span>
        @endif
        @if($product->stock <= 0)
            <div class="position-absolute inset-0 top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background:rgba(35,27,23,0.55);">
                <span class="badge bg-dark px-3 py-2">Stok Habis</span>
            </div>
        @endif
    </a>

    <div class="p-3 d-flex flex-column flex-grow-1">
        <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
            <span class="text-warm-muted text-truncate" style="font-size:0.72rem;">
                {{ $product->category->name ?? 'Umum' }}
            </span>
            @if($product->store?->is_verified)
                <span class="badge badge-soft-primary" style="font-size:0.64rem;"><i class="bi bi-patch-check-fill me-1"></i>Official</span>
            @endif
        </div>

        <a href="{{ route('catalog.show', $product->slug) }}" class="fs-product-title mb-2">
            {{ $product->name }}
        </a>

        <div class="mt-auto">
            <div class="d-flex align-items-baseline gap-2 flex-wrap">
                <span class="fs-price-now">@rupiah($product->price)</span>
                @if($product->original_price && $product->original_price > $product->price)
                    <span class="fs-price-old">@rupiah($product->original_price)</span>
                @endif
            </div>

            @if($showFlashBar)
                @php
                    $totalUnits = max($product->sold_count + $product->stock, 1);
                    $soldPct = min(96, max(18, (int) round(($product->sold_count / $totalUnits) * 100)));
                @endphp
                <div class="mt-2">
                    <div class="progress rounded-pill" style="height: 8px; background: var(--fs-primary-soft);">
                        <div class="progress-bar bg-primary rounded-pill" style="width: {{ $soldPct }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-1" style="font-size:0.7rem;">
                        <span class="text-primary fw-semibold">{{ $product->sold_count }} terjual</span>
                        <span class="text-warm-muted">Stok {{ $product->stock }}</span>
                    </div>
                </div>
            @else
                <div class="d-flex align-items-center justify-content-between text-warm-muted mt-2 pt-2 border-top" style="font-size:0.75rem;">
                    <span class="d-inline-flex align-items-center gap-1">
                        <i class="bi bi-star-fill text-warning"></i>
                        <strong class="text-ink">{{ $product->rating_average > 0 ? number_format($product->rating_average, 1) : 'Baru' }}</strong>
                        <span>&middot; {{ $product->sold_count }} terjual</span>
                    </span>
                </div>
                <div class="text-warm-muted text-truncate mt-1" style="font-size:0.72rem;">
                    <i class="bi bi-geo-alt me-1"></i>{{ $product->store->city ?? 'Indonesia' }}
                </div>
            @endif
        </div>
    </div>
</div>
