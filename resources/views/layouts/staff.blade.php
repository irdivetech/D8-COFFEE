<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $title ?? 'DNEIGHTT Staff POS & Management' }}</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/dneightt-style.css') }}">

  <style>
    body {
      background-color: #F4F5F8;
      font-family: var(--d8-font-sans);
      color: var(--d8-navy);
      margin: 0;
      padding: 0;
    }
    .staff-navbar {
      background-color: var(--d8-navy);
      color: #FFFFFF;
      position: sticky;
      top: 0;
      z-index: 1040;
      box-shadow: 0 4px 18px rgba(0, 0, 0, 0.2);
    }
    .staff-nav-link {
      color: rgba(255, 255, 255, 0.7);
      text-decoration: none;
      font-weight: 600;
      padding: 8px 16px;
      border-radius: 50px;
      font-size: 0.88rem;
      transition: all 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .staff-nav-link:hover {
      color: var(--d8-cream);
      background-color: rgba(255, 255, 255, 0.08);
    }
    .staff-nav-link.active {
      color: var(--d8-navy);
      background-color: var(--d8-cream);
    }
    .pos-screen-layout {
      height: calc(100vh - 65px);
      display: flex;
      overflow: hidden;
    }
    .pos-catalog-pane {
      flex: 1;
      overflow-y: auto;
      padding: 20px;
    }
    .pos-billing-pane {
      width: 440px;
      background: #FFFFFF;
      border-left: 1px solid var(--d8-border);
      display: flex;
      flex-direction: column;
      height: 100%;
      box-shadow: -4px 0 20px rgba(0, 0, 0, 0.04);
    }
    .pos-product-card {
      background: #FFFFFF;
      border: 1px solid rgba(0, 0, 0, 0.06);
      border-radius: 14px;
      overflow: hidden;
      cursor: pointer;
      transition: all 0.2s;
      display: flex;
      flex-direction: column;
    }
    .pos-product-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      border-color: var(--d8-navy);
    }
  </style>
  @stack('styles')
</head>
<body>

  <!-- Staff Global Navbar -->
  <header class="staff-navbar py-2 px-3 px-lg-4">
    <div class="d-flex align-items-center justify-content-between">
      
      <!-- Brand & Mode -->
      <div class="d-flex align-items-center gap-3">
        <a href="{{ route('cashier.index') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white">
          <img src="{{ asset('assets/images/brand/d8-logo-cream.png') }}" alt="D8 Logo" height="34">
          <div>
            <div class="fw-bold fs-6 text-d8-cream font-serif letter-spacing-1">DNEIGHTT POS</div>
            <div class="small text-white-50" style="font-size: 0.65rem;">BARISTA &amp; CASHIER CONSOLE</div>
          </div>
        </a>

        <!-- Navigation Links -->
        <nav class="d-none d-md-flex align-items-center gap-1 ms-3 ps-3 border-start border-secondary">
          <a href="{{ route('cashier.index') }}" class="staff-nav-link {{ request()->routeIs('cashier.index') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i> Layar POS
          </a>
          <a href="{{ route('cashier.orders') }}" class="staff-nav-link {{ request()->routeIs('cashier.orders*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Pesanan Masuk (KDS)
            @php
              $pendingCount = \App\Models\Order::whereIn('order_status', ['confirmed', 'preparing'])->count();
            @endphp
            @if ($pendingCount > 0)
              <span class="badge bg-danger rounded-pill px-2">{{ $pendingCount }}</span>
            @endif
          </a>
          <a href="{{ route('cashier.tables') }}" class="staff-nav-link {{ request()->routeIs('cashier.tables') ? 'active' : '' }}">
            <i class="bi bi-layout-text-window-reverse"></i> Status Meja
          </a>

          @if (auth()->user() && auth()->user()->isOwner())
            <a href="{{ route('owner.dashboard') }}" class="staff-nav-link text-warning {{ request()->routeIs('owner.*') ? 'active text-dark' : '' }}">
              <i class="bi bi-shield-shaded"></i> Owner Dashboard
            </a>
          @endif
        </nav>
      </div>

      <!-- User Profile & Logout -->
      <div class="d-flex align-items-center gap-3">
        <div class="d-none d-sm-block text-end text-white">
          <div class="small fw-bold">{{ auth()->user()->name ?? 'Kasir Dneightt' }}</div>
          <span class="badge {{ auth()->user()->role === 'owner' ? 'bg-warning text-dark' : 'bg-primary' }} small" style="font-size: 0.65rem;">
            {{ strtoupper(auth()->user()->role ?? 'CASHIER') }}
          </span>
        </div>

        <a href="{{ route('menu') }}" target="_blank" class="btn btn-sm btn-outline-light rounded-pill px-3 py-1" title="Buka Customer Web">
          <i class="bi bi-box-arrow-up-right me-1"></i> Customer Web
        </a>

        <form action="{{ route('logout') }}" method="POST" class="m-0">
          @csrf
          <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 text-white border-danger" title="Keluar">
            <i class="bi bi-power"></i> Logout
          </button>
        </form>
      </div>

    </div>
  </header>

  <!-- Flash Alerts -->
  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show m-3 mb-0 small" role="alert">
      <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
      <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show m-3 mb-0 small" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
      <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
    </div>
  @endif

  <!-- Main Content -->
  @yield('content')

  <!-- Scripts -->
  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  @stack('scripts')
</body>
</html>
