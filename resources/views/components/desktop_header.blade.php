<!-- DESKTOP NAVBAR (>= 992px) -->
<header class="d-none d-lg-block desktop-navbar bg-d8-navy py-3 px-4 shadow-sm border-bottom border-dark">
  <div class="d-flex align-items-center justify-content-between">
    
    <!-- Brand Logo -->
    <a href="{{ route('home') }}" class="d-flex align-items-center gap-3 text-decoration-none">
      <img src="{{ asset('assets/images/brand/d8-logo-cream.png') }}" alt="D8 Logo" height="42" class="d8-desktop-logo">
      <div>
        <div class="fw-bold fs-5 text-d8-cream font-serif letter-spacing-1" style="line-height: 1.1;">DNEIGHTT COFFEE</div>
        <div class="text-white-50 small letter-spacing-2" style="font-size: 0.68rem;">SPECIALTY COFFEE &amp; SLOW BAR</div>
      </div>
    </a>

    <!-- Search Bar in Center -->
    <div class="flex-grow-1 mx-4" style="max-width: 480px;">
      <form action="{{ route('menu') }}" method="GET" class="position-relative">
        @if (!empty($category))
          <input type="hidden" name="category" value="{{ $category }}">
        @endif
        @if (!empty($subcategory))
          <input type="hidden" name="subcategory" value="{{ $subcategory }}">
        @endif
        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
        <input type="text" name="search" value="{{ $search ?? '' }}" 
               class="form-control rounded-pill ps-5 pe-4 py-2 border-0 bg-light shadow-sm" 
               placeholder="Search signature coffee, pastry, foods..." 
               style="font-size: 0.9rem;">
      </form>
    </div>

    <!-- Right Actions: Table Pill, Customer Name, My Orders, Cart Pill -->
    <div class="d-flex align-items-center gap-3">
      <!-- Table Button / Modal Trigger -->
      <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3 py-2 border-secondary d-flex align-items-center gap-2" 
              data-bs-toggle="modal" data-bs-target="#customerWelcomeModal" title="Change Table">
        <i class="bi bi-geo-alt-fill text-d8-caramel"></i>
        <span class="small">TABLE: <strong class="text-d8-cream">{{ $table ?? 'LT1 OUTDOOR/003' }}</strong></span>
        <i class="bi bi-pencil-square text-white-50 ms-1" style="font-size: 0.75rem;"></i>
      </button>

      <!-- Customer Name Greeting -->
      @if (!empty($customerName))
        <div class="text-white-50 small d-flex align-items-center gap-1 border-start ps-3 border-secondary">
          <i class="bi bi-person-circle fs-6 text-d8-caramel"></i>
          <span class="text-white fw-semibold">{{ $customerName }}</span>
        </div>
      @endif

      <!-- My Orders -->
      <a href="{{ route('my-orders') }}" class="btn btn-sm btn-outline-light rounded-pill px-3 py-2 border-secondary" title="Order History">
        <i class="bi bi-receipt me-1"></i> <span class="small">My Orders</span>
      </a>

      <!-- Quick Cart Button -->
      <a href="{{ route('cart') }}" class="btn btn-sm btn-d8-cream text-d8-navy fw-bold rounded-pill px-3 py-2 position-relative shadow-sm">
        <i class="bi bi-bag-fill me-1"></i> Cart
        @if (($cartCount ?? 0) > 0)
          <span class="badge bg-danger rounded-pill ms-1">{{ $cartCount }}</span>
        @endif
      </a>
    </div>

  </div>
</header>
