@extends('layouts.main')

@section('content')
<!-- FRAME 8 — PRODUCT DETAIL -->

<!-- Desktop Top Header -->
@include('components.desktop_header', [
    'table' => $table,
    'customerName' => $customerName,
    'cartCount' => $cartCount
])

<!-- Mobile Sub Header -->
<div class="d8-sub-header d-flex d-lg-none">
  <a href="{{ route('menu') }}" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">Product Detail</h1>
  <div style="width: 24px;"></div>
</div>

<form action="{{ route('cart.add') }}" method="POST" id="addToCartForm">
  @csrf
  <input type="hidden" name="product_id" value="{{ $product['id'] }}">

  <div class="container-lg py-lg-4 px-3 px-lg-4">
    
    <!-- Breadcrumb for Desktop -->
    <div class="d-none d-lg-flex align-items-center gap-2 mb-3 text-muted small">
      <a href="{{ route('menu') }}" class="text-muted text-decoration-none"><i class="bi bi-chevron-left me-1"></i> Back to Menu</a>
      <span>/</span>
      <span class="text-capitalize">{{ $product['category'] }}</span>
      <span>/</span>
      <span class="fw-bold text-d8-navy">{{ $product['name'] }}</span>
    </div>

    <div class="row g-4 align-items-start">
      
      <!-- Left Column: Large Image on Desktop / Top Image on Mobile -->
      <div class="col-12 col-lg-6">
        <div class="product-detail-img-box rounded-lg-4 overflow-hidden shadow-sm position-relative" style="background-color: #EFEFEF;">
          <img src="{{ asset('assets/images/' . $product['image']) }}" 
               alt="{{ $product['name'] }}" 
               class="w-100 object-fit-cover" 
               style="max-height: 480px; min-height: 280px;">
          
          @if (!empty($product['badge']))
            <span class="badge position-absolute top-0 start-0 m-3 px-3 py-2 bg-d8-navy text-d8-cream fs-6 shadow">
              <i class="bi bi-star-fill text-d8-caramel me-1"></i> {{ $product['badge'] }}
            </span>
          @endif
        </div>
      </div>

      <!-- Right Column: Product Info & Options -->
      <div class="col-12 col-lg-6">
        <div class="p-lg-4 bg-white rounded-lg-4 shadow-sm-lg" style="padding-bottom: 110px !important;">
          
          <div class="d-flex align-items-start justify-content-between mb-2">
            <div>
              <span class="badge bg-light text-muted border text-uppercase mb-1" style="font-size: 0.75rem;">
                {{ $product['category'] }} {{ !empty($product['subcategory']) ? '• ' . $product['subcategory'] : '' }}
              </span>
              <h1 class="fw-bold fs-2 text-d8-navy mb-1 font-serif">{{ $product['name'] }}</h1>
            </div>
            <div class="fw-bold fs-3 text-d8-caramel">
              {{ \App\Helpers\Format::rupiah((float) $product['price']) }}
            </div>
          </div>

          <p class="text-muted mb-4" style="line-height: 1.6; font-size: 0.95rem;">
            {{ $product['description'] }}
          </p>

          <!-- Customization Options -->
          @if (!empty($product['options']))
            <div class="border-top pt-3 mb-4">
              <h3 class="fw-bold fs-6 text-d8-navy mb-3">Customization</h3>
              
              @foreach ($product['options'] as $optKey => $optValues)
                <div class="mb-3">
                  <label class="d8-form-label text-capitalize mb-2" style="font-size: 0.85rem;">
                    {{ $optKey }}
                  </label>
                  <div class="d-flex flex-wrap gap-2">
                    @foreach ($optValues as $idx => $val)
                      <label class="btn btn-sm btn-outline-dark rounded-pill px-3 py-2 text-start">
                        <input type="radio" name="options[{{ $optKey }}]" value="{{ $val }}" {{ $idx === 0 ? 'checked' : '' }} class="me-1">
                        {{ $val }}
                      </label>
                    @endforeach
                  </div>
                </div>
              @endforeach
            </div>
          @endif

          <!-- Special Notes -->
          <div class="border-top pt-3 mb-4">
            <label class="d8-form-label mb-1" for="itemNotesInput">
              <i class="bi bi-pencil-square me-1"></i> Special Instructions / Notes:
            </label>
            <p class="text-muted small mb-2">Add custom requests for this item (e.g. Less sugar, extra hot, no straw).</p>
            <textarea name="notes" id="itemNotesInput" class="form-control rounded-3" rows="2" placeholder="e.g. Less sweet, extra ice..." style="border: 1.5px solid var(--d8-navy);"></textarea>
          </div>

          <!-- Quantity Control -->
          <div class="border-top pt-3 d-flex align-items-center justify-content-between mb-4">
            <span class="fw-bold text-d8-navy fs-6">Quantity</span>
            <div class="d-flex align-items-center gap-3">
              <button type="button" class="btn btn-outline-dark rounded-circle qty-btn qty-minus" data-target="productQty" style="width: 40px; height: 40px; padding: 0;">
                <i class="bi bi-dash fs-5"></i>
              </button>
              <input type="number" id="productQty" name="quantity" value="1" min="1" max="50" class="form-control text-center fw-bold fs-5" style="width: 60px; border: none; background: transparent;" readonly>
              <button type="button" class="btn btn-outline-dark rounded-circle qty-btn qty-plus" data-target="productQty" style="width: 40px; height: 40px; padding: 0;">
                <i class="bi bi-plus fs-5"></i>
              </button>
            </div>
          </div>

          <!-- Desktop Inline Action Button (>= 992px) -->
          <div class="d-none d-lg-block border-top pt-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <div>
                <span class="text-muted small">Total Price</span>
                <div class="fw-bold fs-3 text-d8-caramel" id="desktopProductTotal">
                  {{ \App\Helpers\Format::rupiah((float) $product['price']) }}
                </div>
              </div>

              <div class="d-flex gap-2">
                <a href="{{ route('menu') }}" class="btn btn-outline-secondary rounded-pill px-4 py-3">
                  Cancel
                </a>
                <button type="submit" class="btn btn-d8-navy px-5 py-3 rounded-pill text-d8-cream fw-bold shadow">
                  <i class="bi bi-bag-plus me-2"></i> ADD TO CART
                </button>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>

  </div>

  <!-- Mobile Fixed Footer (< 992px) -->
  <footer class="ordering-footer-fixed justify-content-between d-flex d-lg-none">
    <div class="d-flex flex-column">
      <span class="footer-total-label">Unit Price</span>
      <span class="footer-total-amount" id="productDetailTotal">{{ \App\Helpers\Format::rupiah((float) $product['price']) }}</span>
    </div>

    <button type="submit" class="footer-btn-order px-4 shadow">
      <i class="bi bi-bag-plus me-1"></i> ADD TO CART
    </button>
  </footer>
</form>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const qtyInput = document.getElementById('productQty');
    const totalEl = document.getElementById('productDetailTotal');
    const desktopTotalEl = document.getElementById('desktopProductTotal');
    const basePrice = {{ (float) $product['price'] }};

    function updateTotal() {
      const qty = parseInt(qtyInput.value) || 1;
      const total = basePrice * qty;
      const formatted = 'RP ' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
      if (totalEl) totalEl.textContent = formatted;
      if (desktopTotalEl) desktopTotalEl.textContent = formatted;
    }

    qtyInput.addEventListener('change', updateTotal);
    document.querySelectorAll('.qty-btn').forEach(btn => {
      btn.addEventListener('click', () => setTimeout(updateTotal, 50));
    });
  });
</script>
@endpush
@endsection
