<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — FolkShop')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/folkshop.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
@php
    $isAdminPanel = auth()->user()->isAdmin();
@endphp

<div class="fs-dash-wrapper">
    {{-- Desktop Sidebar --}}
    <aside class="fs-sidebar d-none d-lg-flex p-3 no-print">
        <a href="{{ route('home') }}" class="fs-brand mb-3 px-2 py-1">
            <span class="fs-brand-icon"><i class="bi bi-bag-heart-fill"></i></span>
            <span>
                <span class="fs-brand-name d-block text-white">FolkShop</span>
                <small class="text-white-50" style="font-size:0.68rem;">{{ $isAdminPanel ? 'ADMIN PANEL' : 'SELLER CENTER' }}</small>
            </span>
        </a>

        <div class="flex-grow-1 overflow-auto">
            @include('layouts.partials.dashboard-nav', ['isAdminPanel' => $isAdminPanel])
        </div>

        <div class="pt-3 mt-3 border-top border-secondary border-opacity-25">
            <div class="px-2 mb-2">
                <div class="small fw-bold text-white text-truncate">{{ auth()->user()->name }}</div>
                <div class="text-white-50 text-truncate" style="font-size:0.74rem;">{{ auth()->user()->email }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100 rounded-3">
                    <i class="bi bi-box-arrow-right me-1"></i>Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile Offcanvas Sidebar --}}
    <div class="offcanvas offcanvas-start text-bg-dark no-print" tabindex="-1" id="mobileDashboardMenu" style="background-color:#231B17 !important;width:270px;">
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
            <a href="{{ route('home') }}" class="fs-brand">
                <span class="fs-brand-icon"><i class="bi bi-bag-heart-fill"></i></span>
                <span class="fs-brand-name text-white">FolkShop</span>
            </a>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-3">
            <div class="flex-grow-1">
                @include('layouts.partials.dashboard-nav', ['isAdminPanel' => $isAdminPanel])
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mt-3 pt-3 border-top border-secondary border-opacity-25">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right me-1"></i>Keluar
                </button>
            </form>
        </div>
    </div>

    {{-- Main Dashboard Area --}}
    <div class="fs-dash-main">
        <header class="fs-dash-topbar d-flex align-items-center justify-content-between gap-3 no-print">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-warm-sand btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileDashboardMenu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h5 class="mb-0 fw-bold text-ink">@yield('page_title', 'Dashboard')</h5>
                    @hasSection('page_subtitle')
                        <small class="text-warm-muted">@yield('page_subtitle')</small>
                    @endif
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-warm-sand btn-sm rounded-3">
                    <i class="bi bi-globe me-1"></i><span class="d-none d-sm-inline">Lihat Storefront</span>
                </a>
                <span class="badge badge-soft-primary px-3 py-2 d-none d-md-inline-flex align-items-center gap-1">
                    <i class="bi {{ $isAdminPanel ? 'bi-shield-check' : 'bi-shop' }}"></i>
                    {{ $isAdminPanel ? 'Administrator' : (auth()->user()->store->name ?? 'Penjual') }}
                </span>
            </div>
        </header>

        <div class="p-3 p-md-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 alert-auto-dismiss no-print" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 no-print" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 no-print" role="alert">
                    <div class="fw-bold mb-1">Terdapat kesalahan input:</div>
                    <ul class="mb-0 ps-3 small">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/folkshop.js') }}"></script>
@stack('scripts')
</body>
</html>
