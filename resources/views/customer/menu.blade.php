@extends('layouts.main')

@section('content')
<!-- FRAME 7 — MENU CATALOG -->

@include('components.header_dinein', [
    'table' => $table,
    'customerName' => $customerName,
    'category' => $category,
    'subcategory' => $subcategory,
    'search' => $search
])

@include('components.category_tabs', ['category' => $category])

<main class="menu-body-layout">
  @include('components.subcategory_nav', [
      'category' => $category,
      'subcategory' => $subcategory
  ])

  <section class="product-catalog-area">
    <h2 class="catalog-section-title">
      @if (!empty($search))
        Search Results for "{{ $search }}"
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

@include('components.order_footer', [
    'cartCount' => $cartCount,
    'cartTotal' => $cartTotal,
    'backUrl' => route('home')
])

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
