@extends('layouts.main')

@section('content')
<!-- FRAME 7 — MENU CATALOG -->

<!-- DESKTOP TOP HEADER -->
@include('components.desktop_header', [
    'table' => $table,
    'customerName' => $customerName,
    'category' => $category,
    'subcategory' => $subcategory,
    'search' => $search,
    'cartCount' => $cartCount
])

<!-- MOBILE TOP HEADER (Frame 7 Mobile) -->
<div class="d-block d-lg-none">
  @include('components.header_dinein', [
      'table' => $table,
      'customerName' => $customerName,
      'category' => $category,
      'subcategory' => $subcategory,
      'search' => $search
  ])

  @include('components.category_tabs', ['category' => $category])
</div>

<!-- ============================================== -->
<!-- 1. DESKTOP SPLIT-VIEW LAYOUT (>= 992px)        -->
<!-- ============================================== -->
<div class="d-none d-lg-block container-fluid px-4 py-4 desktop-menu-wrapper">
  
  <!-- Desktop Category Tabs & Subcategories Row -->
  <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
    <div class="d-flex align-items-center gap-4">
      @php 
        $currentCat = strtoupper($category ?? 'BEVERAGES');
        $cats = ['BEVERAGES', 'PASTRY', 'FOODS'];
      @endphp
      @foreach ($cats as $cat)
        <a href="{{ route('menu', ['category' => $cat]) }}" 
           class="desktop-cat-tab text-decoration-none fw-bold fs-6 pb-2 {{ $currentCat === $cat ? 'active' : '' }}">
          {{ $cat }}
        </a>
      @endforeach
    </div>

    <div class="text-muted small">
      Showing <strong>{{ count($products) }}</strong> signature items
    </div>
  </div>

  <!-- Desktop Subcategory Chips (for Beverages) -->
  @include('components.desktop_subcategory_nav', [
      'category' => $category,
      'subcategory' => $subcategory
  ])

  <!-- 2-Column Split View: Menu Catalog Grid (Left) + Persistent Cart (Right) -->
  <div class="row g-4 mt-1">
    
    <!-- Left Column: Products Grid -->
    <div class="col-lg-8 col-xl-8">
      
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fs-4 fw-bold text-d8-navy font-serif m-0">
          @if (!empty($search))
            Search Results for "{{ $search }}"
          @elseif ($category === 'BEVERAGES')
            @php
              $subLabels = [
                  'classic' => 'Classic Coffee',
                  'slow_bar' => 'Slow Bar Manual Brew',
                  'cloud_series' => 'Cloud Series Signature',
                  'dirty_coffee' => 'Dirty Coffee Creations',
                  'sparkling_coffee' => 'Sparkling Coffee Refreshment',
                  'tea' => 'Artisan Whole Leaf Tea'
              ];
            @endphp
            {{ $subLabels[$subcategory] ?? 'Classic Coffee' }}
          @else
            {{ ucfirst(strtolower($category)) }} Selection
          @endif
        </h2>
      </div>

      @if ($products->isEmpty())
        <div class="card border-0 bg-light text-center py-5 rounded-4">
          <i class="bi bi-cup-hot text-muted" style="font-size: 3rem;"></i>
          <p class="text-muted mt-3 fs-6">No menu items found in this section.</p>
          <div>
            <a href="{{ route('menu') }}" class="btn btn-d8-navy rounded-pill px-4">Reset Menu Filter</a>
          </div>
        </div>
      @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
          @foreach ($products as $product)
            <div class="col">
              @include('components.desktop_product_card', ['product' => $product])
            </div>
          @endforeach
        </div>
      @endif

    </div>

    <!-- Right Column: Persistent Live Cart Sidebar -->
    <div class="col-lg-4 col-xl-4">
      @include('components.desktop_cart_sidebar', [
          'table' => $table,
          'customerName' => $customerName,
          'cartCount' => $cartCount,
          'cartTotal' => $cartTotal,
          'cartItems' => $cartItems
      ])
    </div>

  </div>

</div>

<!-- ============================================== -->
<!-- 2. MOBILE CATALOG LAYOUT (< 992px) — FRAME 7    -->
<!-- ============================================== -->
<main class="menu-body-layout d-flex d-lg-none">
  @include('components.subcategory_nav', [
      'category' => $category,
      'subcategory' => $subcategory
  ])

  <section class="product-catalog-area">
    <h2 class="catalog-section-title">
      @if (!empty($search))
        Search: "{{ $search }}"
      @elseif ($category === 'BEVERAGES')
        @php
          $subLabels = [
              'classic' => 'Classic',
              'slow_bar' => 'Slow Bar',
              'cloud_series' => 'Cloud Series',
              'dirty_coffee' => 'Dirty Coffee',
              'sparkling_coffee' => 'Sparkling Coffee',
              'tea' => 'Tea'
          ];
        @endphp
        {{ $subLabels[$subcategory] ?? 'Classic' }}
      @else
        {{ ucfirst(strtolower($category)) }}
      @endif
    </h2>

    @if ($products->isEmpty())
      <div class="text-center py-5">
        <i class="bi bi-cup-hot text-muted" style="font-size: 3rem;"></i>
        <p class="text-muted mt-3">No menu items found in this section.</p>
        <a href="{{ route('menu') }}" class="btn btn-sm btn-d8-navy mt-2">Reset Menu</a>
      </div>
    @else
      <div class="product-list">
        @foreach ($products as $product)
          @include('components.product_card', ['product' => $product])
        @endforeach
      </div>
    @endif
  </section>
</main>

<!-- MOBILE FIXED ORDERING FOOTER (Frame 7 Mobile) -->
<div class="d-block d-lg-none">
  @include('components.order_footer', [
      'cartCount' => $cartCount,
      'cartTotal' => $cartTotal,
      'backUrl' => route('home')
  ])
</div>

<!-- Welcome Modal (Both Mobile & Desktop) -->
<div id="welcomeModalContainer" data-auto-show="{{ $showWelcomeModal ? 'true' : 'false' }}">
  @include('components.welcome_modal', [
      'table' => $table,
      'customerName' => $customerName,
      'previousName' => $previousName
  ])
</div>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('welcomeModalContainer');
    if (container && container.dataset.autoShow === 'true') {
      const modalEl = document.getElementById('customerWelcomeModal');
      if (modalEl) {
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
      }
    }
  });
</script>
@endpush
@endsection
