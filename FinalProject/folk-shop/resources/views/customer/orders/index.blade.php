@extends('layouts.storefront')

@section('title', 'Pesanan Saya — FolkShop')

@section('content')
<div class="container pt-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="font-display fw-bold text-ink mb-0"><i class="bi bi-bag-check-fill text-primary me-2"></i>Pesanan Saya</h4>
            <small class="text-warm-muted">Pantau pembayaran, status pengiriman, nomor resi, dan ulas produk Anda</small>
        </div>
        <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-sm rounded-3">
            <i class="bi bi-plus-circle me-1"></i>Belanja Lagi
        </a>
    </div>

    {{-- Shopee-style Status Filter Tabs --}}
    <div class="fs-card p-2 mb-4 overflow-auto">
        <ul class="nav nav-pills flex-nowrap gap-1">
            @php
                $tabs = [
                    'all' => 'Semua',
                    'pending_payment' => 'Belum Bayar',
                    'processing' => 'Diproses',
                    'shipped' => 'Dikirim',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                ];
            @endphp
            @foreach($tabs as $key => $label)
                <li class="nav-item">
                    <a href="{{ route('orders.index', ['status' => $key]) }}"
                       class="nav-link small fw-semibold text-nowrap {{ $status === $key ? 'active bg-primary text-white' : 'text-ink' }}">
                        {{ $label }}
                        <span class="badge ms-1 {{ $status === $key ? 'bg-white text-primary' : 'bg-sand text-ink' }}">{{ $counts[$key] ?? 0 }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    @if($orders->isEmpty())
        <div class="fs-card p-5 text-center">
            <i class="bi bi-receipt display-4 text-warm-muted d-block mb-3"></i>
            <h5 class="fw-bold text-ink">Belum Ada Pesanan</h5>
            <p class="text-warm-muted small mb-4">Pesanan pada kategori status ini masih kosong.</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-primary rounded-3 px-4">Jelajahi Produk</a>
        </div>
    @else
        <div class="d-flex flex-column gap-3">
            @foreach($orders as $order)
                <div class="fs-card overflow-hidden">
                    <div class="px-3 py-2 bg-sand border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2 small">
                            <i class="bi bi-shop text-primary"></i>
                            <a href="{{ route('stores.show', $order->store->slug) }}" class="fw-bold text-ink text-decoration-none">{{ $order->store->name }}</a>
                            <span class="text-warm-muted">&middot;</span>
                            <span class="text-warm-muted">{{ $order->order_code }}</span>
                            <span class="text-warm-muted d-none d-sm-inline">&middot; {{ $order->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            @if($order->payment)
                                <span class="badge {{ $order->payment->statusBadgeClass() }}">{{ $order->payment->statusLabel() }}</span>
                            @endif
                            <span class="badge {{ $order->statusBadgeClass() }}">{{ $order->statusLabel() }}</span>
                        </div>
                    </div>

                    <div class="p-3">
                        @foreach($order->items as $item)
                            <div class="d-flex align-items-center gap-3 {{ !$loop->last ? 'pb-2 mb-2 border-bottom' : '' }}">
                                <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="rounded-2 border" style="width:60px;height:60px;object-fit:cover;">
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold text-ink small text-truncate">{{ $item->product_name }}</div>
                                    <div class="small text-warm-muted">{{ $item->quantity }} &times; @rupiah($item->product_price)</div>
                                </div>
                                <div class="fw-bold small text-ink">@rupiah($item->subtotal)</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="px-3 py-3 border-top bg-cream d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="small">
                            @if($order->tracking_number)
                                <span class="text-warm-muted me-2"><i class="bi bi-truck text-primary me-1"></i>No. Resi: <strong class="text-ink">{{ $order->tracking_number }}</strong></span>
                            @endif
                            <span class="text-warm-muted">Total Pesanan:</span>
                            <span class="fs-6 fw-bold text-primary ms-1">@rupiah($order->total_amount)</span>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('orders.show', $order->order_code) }}" class="btn btn-warm-sand btn-sm rounded-3">Detail Pesanan</a>
                            @if($order->status === 'pending_payment')
                                <a href="{{ route('orders.payment', $order->order_code) }}" class="btn btn-primary btn-sm rounded-3">
                                    <i class="bi bi-credit-card me-1"></i>Bayar Sekarang
                                </a>
                            @elseif($order->status === 'shipped')
                                <form action="{{ route('orders.confirm-received', $order->order_code) }}" method="POST" onsubmit="return confirm('Konfirmasi bahwa pesanan sudah Anda terima dengan baik?')">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm rounded-3">
                                        <i class="bi bi-check2-circle me-1"></i>Pesanan Diterima
                                    </button>
                                </form>
                            @elseif($order->status === 'completed')
                                <a href="{{ route('orders.show', $order->order_code) }}#ulasan" class="btn btn-outline-primary btn-sm rounded-3">
                                    <i class="bi bi-star me-1"></i>Beri Ulasan
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
