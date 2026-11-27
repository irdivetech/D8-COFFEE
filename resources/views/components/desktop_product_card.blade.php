<!-- DESKTOP PRODUCT CARD COMPONENT -->
<div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden desktop-product-card position-relative">
  
  <!-- Product Image with Badge -->
  <a href="{{ route('product.show', $product['id']) }}" class="text-decoration-none d-block position-relative overflow-hidden" style="height: 180px; background-color: #F3F3F3;">
    <img src="{{ asset('assets/images/' . ($product['image'] ?? 'products/cappuccino.jpg')) }}" 
         alt="{{ $product['name'] }}" 
         class="w-100 h-100 object-fit-cover desktop-card-img" 
         loading="lazy">
    
    @if (!empty($product['badge']))
      <span class="badge position-absolute top-0 start-0 m-2 px-2 py-1 bg-d8-navy text-d8-cream small shadow-sm" style="font-size: 0.7rem; letter-spacing: 0.5px;">
        <i class="bi bi-star-fill text-d8-caramel me-1"></i>{{ $product['badge'] }}
      </span>
    @endif
  </a>

  <!-- Card Details -->
  <div class="card-body p-3 d-flex flex-column justify-content-between">
    <div>
      <div class="d-flex justify-content-between align-items-baseline mb-1">
        <h3 class="fs-6 fw-bold text-d8-navy mb-0 line-clamp-1" title="{{ $product['name'] }}">
          <a href="{{ route('product.show', $product['id']) }}" class="text-decoration-none text-d8-navy">
            {{ $product['name'] }}
          </a>
        </h3>
      </div>
      
      <p class="text-muted small mb-3 line-clamp-2" style="font-size: 0.8rem; line-height: 1.4; min-height: 2.2rem;">
        {{ $product['description'] }}
      </p>
    </div>

    <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-auto">
      <div>
        <div class="small text-muted" style="font-size: 0.7rem;">PRICE</div>
        <div class="fw-bold text-d8-caramel fs-6">
          {{ \App\Helpers\Format::rupiah((float) $product['price']) }}
        </div>
      </div>

      <a href="{{ route('product.show', $product['id']) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-1 fw-semibold d-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i>
        <span>Select</span>
      </a>
    </div>
  </div>

</div>
