<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $title ?? 'Admin Panel — DNEIGHTT COFFEE' }}</title>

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
    .admin-shell {
      display: flex;
      min-height: 100vh;
    }
    .admin-sidebar {
      width: 264px;
      background-color: var(--d8-navy);
      color: #FFFFFF;
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
      position: sticky;
      top: 0;
      height: 100vh;
      overflow-y: auto;
      z-index: 1030;
    }
    .admin-brand-box {
      padding: 22px 20px 18px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .admin-nav-section {
      font-size: 0.68rem;
      font-weight: 700;
      letter-spacing: 1.5px;
      color: rgba(255, 255, 255, 0.42);
      text-transform: uppercase;
      padding: 16px 20px 6px;
    }
    .admin-nav-link {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 11px 16px;
      margin: 2px 12px;
      border-radius: 12px;
      color: rgba(255, 255, 255, 0.74);
      text-decoration: none;
      font-weight: 600;
      font-size: 0.88rem;
      transition: all 0.2s ease;
    }
    .admin-nav-link:hover {
      background-color: rgba(255, 255, 255, 0.08);
      color: var(--d8-cream);
    }
    .admin-nav-link.active {
      background-color: var(--d8-cream);
      color: var(--d8-navy);
      font-weight: 700;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.22);
    }
    .admin-main {
      flex: 1;
      min-width: 0;
      display: flex;
      flex-direction: column;
    }
    .admin-topbar {
      background: #FFFFFF;
      border-bottom: 1px solid var(--d8-border);
      padding: 12px 24px;
      position: sticky;
      top: 0;
      z-index: 1020;
    }
    .admin-content {
      padding: 24px;
      flex: 1;
    }
  </style>
  @stack('styles')
</head>
<body>

  <div class="admin-shell">

    <!-- Desktop Sidebar -->
    <aside class="admin-sidebar d-none d-lg-flex">
      <div class="admin-brand-box">
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-3 text-decoration-none">
          <img src="{{ asset('assets/images/brand/d8-logo-cream.png') }}" alt="D8 Logo" height="38">
          <div>
            <div class="fw-bold text-d8-cream font-serif letter-spacing-1" style="font-size: 1rem;">DNEIGHTT</div>
            <div class="text-white-50" style="font-size: 0.65rem; letter-spacing: 1.8px;">ADMIN CONSOLE</div>
          </div>
        </a>
      </div>

      <div class="flex-grow-1 pb-4">
        <div class="admin-nav-section">Ringkasan</div>
        <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <i class="bi bi-speedometer2 fs-5"></i>
          <span>Dashboard</span>
        </a>

        <div class="admin-nav-section">Master Data</div>
        <a href="{{ route('admin.menu') }}" class="admin-nav-link {{ request()->routeIs('admin.menu*') ? 'active' : '' }}">
          <i class="bi bi-cup-hot fs-5"></i>
          <span>Menu &amp; Opsi</span>
        </a>
        <a href="{{ route('admin.categories') }}" class="admin-nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
          <i class="bi bi-tags fs-5"></i>
          <span>Kategori &amp; Sub</span>
        </a>
        <a href="{{ route('admin.tables') }}" class="admin-nav-link {{ request()->routeIs('admin.tables*') ? 'active' : '' }}">
          <i class="bi bi-qr-code fs-5"></i>
          <span>Meja &amp; QR Code</span>
        </a>

        <div class="admin-nav-section">Operasional &amp; Keuangan</div>
        <a href="{{ route('admin.reports') }}" class="admin-nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}">
          <i class="bi bi-file-earmark-bar-graph fs-5"></i>
          <span>Laporan &amp; Shift</span>
        </a>
        <a href="{{ route('admin.staff') }}" class="admin-nav-link {{ request()->routeIs('admin.staff*') ? 'active' : '' }}">
          <i class="bi bi-people fs-5"></i>
          <span>Kelola Staff / Kasir</span>
        </a>
        <a href="{{ route('admin.settings') }}" class="admin-nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
          <i class="bi bi-sliders fs-5"></i>
          <span>Toko &amp; Pajak</span>
        </a>
      </div>

      <div class="p-3 border-top border-secondary">
        <a href="{{ route('cashier.index') }}" class="btn btn-sm btn-outline-light w-100 rounded-pill mb-2">
          <i class="bi bi-display me-1"></i> Buka Layar Kasir
        </a>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
          @csrf
          <button type="submit" class="btn btn-sm btn-outline-danger w-100 rounded-pill text-white">
            <i class="bi bi-power me-1"></i> Logout
          </button>
        </form>
      </div>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start bg-d8-navy text-white" tabindex="-1" id="adminMobileNav">
      <div class="offcanvas-header border-bottom border-secondary">
        <div class="d-flex align-items-center gap-2">
          <img src="{{ asset('assets/images/brand/d8-logo-cream.png') }}" alt="D8" height="32">
          <span class="fw-bold font-serif text-d8-cream">DNEIGHTT ADMIN</span>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
      </div>
      <div class="offcanvas-body p-2">
        <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ route('admin.menu') }}" class="admin-nav-link {{ request()->routeIs('admin.menu*') ? 'active' : '' }}"><i class="bi bi-cup-hot"></i> Menu &amp; Opsi</a>
        <a href="{{ route('admin.categories') }}" class="admin-nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Kategori &amp; Sub</a>
        <a href="{{ route('admin.tables') }}" class="admin-nav-link {{ request()->routeIs('admin.tables*') ? 'active' : '' }}"><i class="bi bi-qr-code"></i> Meja &amp; QR Code</a>
        <a href="{{ route('admin.reports') }}" class="admin-nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}"><i class="bi bi-file-earmark-bar-graph"></i> Laporan &amp; Shift</a>
        <a href="{{ route('admin.staff') }}" class="admin-nav-link {{ request()->routeIs('admin.staff*') ? 'active' : '' }}"><i class="bi bi-people"></i> Kelola Staff</a>
        <a href="{{ route('admin.settings') }}" class="admin-nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}"><i class="bi bi-sliders"></i> Toko &amp; Pajak</a>
        <hr class="border-secondary">
        <a href="{{ route('cashier.index') }}" class="admin-nav-link"><i class="bi bi-display"></i> Buka Layar Kasir</a>
        <form action="{{ route('logout') }}" method="POST" class="p-2">
          @csrf
          <button type="submit" class="btn btn-sm btn-danger w-100 rounded-pill">Logout</button>
        </form>
      </div>
    </div>

    <!-- Main Area -->
    <div class="admin-main">
      <!-- Topbar -->
      <header class="admin-topbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
          <button class="btn btn-sm btn-outline-dark d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileNav">
            <i class="bi bi-list fs-5"></i>
          </button>
          <div>
            <div class="fw-bold text-d8-navy small">{{ $pageTitle ?? 'Admin Dashboard' }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">{{ \App\Models\StoreSetting::current()->store_name }}</div>
          </div>
        </div>

        <div class="d-flex align-items-center gap-2">
          <a href="{{ route('menu') }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3 d-none sm-inline-block d-md-inline-block">
            <i class="bi bi-box-arrow-up-right me-1"></i> Customer Web
          </a>
          <div class="d-flex align-items-center gap-2 ps-2 border-start">
            <div class="bg-d8-navy text-d8-cream rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 34px; height: 34px; font-size: 0.85rem;">
              {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div class="d-none d-sm-block">
              <div class="small fw-bold lh-1">{{ auth()->user()->name ?? 'Admin' }}</div>
              <span class="badge bg-warning text-dark" style="font-size: 0.62rem;">ADMIN</span>
            </div>
          </div>
        </div>
      </header>

      <!-- Flash Messages -->
      <div class="px-4 pt-3">
        @if (session('success'))
          <div class="alert alert-success alert-dismissible fade show small mb-0 rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
          </div>
        @endif

        @if (session('error'))
          <div class="alert alert-danger alert-dismissible fade show small mb-0 rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
          </div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger alert-dismissible fade show small mb-0 rounded-3" role="alert">
            <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
          </div>
        @endif
      </div>

      <main class="admin-content">
        @yield('content')
      </main>
    </div>

  </div>

  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  @stack('scripts')
</body>
</html>
