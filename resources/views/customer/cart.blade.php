@extends('layouts.main')

@section('content')
<!-- FRAME 9 — SHOPPING CART -->

@include('components.desktop_header', [
    'table' => $table,
    'customerName' => $customerName,
    'cartCount' => $count
])

<div class="d8-sub-header d-flex d-lg-none">
  <a href="{{ route('menu') }}" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">Your Order Cart</h1>
  <span class="badge bg-d8-navy text-d8-cream rounded-pill px-3 py-2">{{ $count }} items</span>
</div>

<div class="container-lg py-lg-4 px-3 px-lg-4" style="padding-bottom: 120px !important;">

  <div class="d-none d-lg-flex align-items-center gap-2 mb-4 text-muted small">
    <a href="{{ route('menu') }}" class="text-muted text-decoration-none"><i class="bi bi-chevron-left me-1"></i> Back to Menu</a>
    <span>/</span>
    <span class="fw-bold text-d8-navy">Shopping Cart ({{ $count }} items)</span>
  </div>

  @if (empty($items))
    <div class="card border-0 bg-white shadow-sm rounded-4 text-center py-5 my-4" style="max-width: 600px; margin: 0 auto;">
      <div class="mb-3 text-muted" style="font-size: 3.5rem;">
        <i class="bi bi-cart-x"></i>
      </div>
      <h2 class="fw-bold text-d8-navy fs-4">Your cart is empty</h2>
      <p class="text-muted small mt-1">Explore our signature roasts and treats.</p>
      <div>
        <a href="{{ route('menu') }}" class="btn btn-d8-navy rounded-pill px-5 py-3 mt-2">BROWSE MENU</a>
      </div>
    </div>
  @else

    <div class="row g-4">
      
      <!-- Left Column: Items List -->
      <div class="col-12 col-lg-7">
        
        <div class="bg-d8-cream rounded-3 p-3 mb-3 d-flex align-items-center justify-content-between shadow-sm">
          <div>
            <div class="small text-muted fw-bold">DELIVERING TO</div>
            <div class="fw-bold text-d8-navy fs-6">{{ $table }}</div>
          </div>
          <div class="text-end">
            <div class="small text-muted fw-bold">ORDER FOR</div>
            <div class="fw-bold text-d8-navy fs-6">{{ $customerName }}</div>
          </div>
        </div>

        <div class="cart-items-container mb-4">
          @foreach ($items as $itemId => $item)
            <div class="cart-card-item shadow-sm">
              <div class="d-flex gap-3">
                <div style="width: 75px; height: 75px; border-radius: 12px; background: #EEE; overflow: hidden; flex-shrink: 0;">
                  <img src="{{ asset('assets/images/' . $item['image']) }}" alt="{{ $item['name'] }}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>

                <div class="flex-grow-1">
                  <div class="d-flex justify-content-between align-items-start">
                    <h3 class="fw-bold fs-6 text-d8-navy mb-1">{{ $item['name'] }}</h3>
                    
                    <form action="{{ route('cart.remove') }}" method="POST" class="d-inline">
                      @csrf
                      <input type="hidden" name="item_id" value="{{ $itemId }}">
                      <button type="submit" class="btn btn-sm text-danger p-0 border-0" title="Remove item">
                        <i class="bi bi-trash3 fs-6"></i>
                      </button>
                    </form>
                  </div>

                  <div class="text-d8-navy fw-bold mb-2">
                    {{ \App\Helpers\Format::rupiah((float) $item['unit_price']) }}
                  </div>

                  @if (!empty($item['options']))
                    <div class="cart-options-badge mb-2">
                      {{ implode(', ', array_values($item['options'])) }}
                    </div>
                  @endif

                  <!-- Item Custom Notes -->
                  <div class="mb-2">
                    <div class="d-flex align-items-center justify-content-between">
                      <span class="small text-muted" style="font-size: 0.75rem;">
                        <i class="bi bi-pencil-square me-1"></i> Special Request:
                      </span>
                      <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none small" style="font-size: 0.75rem;" onclick="document.getElementById('noteForm_{{ $itemId }}').classList.toggle('d-none')">
                        {{ !empty($item['notes']) ? 'Edit' : '+ Add Note' }}
                      </button>
                    </div>

                    @if (!empty($item['notes']))
                      <div class="cart-note-badge mt-1" style="font-size: 0.8rem;">
                        {{ $item['notes'] }}
                      </div>
                    @endif

                    <div id="noteForm_{{ $itemId }}" class="{{ !empty($item['notes']) ? 'd-none' : 'd-none' }} mt-2">
                      <form action="{{ route('cart.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $itemId }}">
                        <input type="hidden" name="quantity" value="{{ $item['quantity'] }}">
                        <div class="input-group input-group-sm">
                          <input type="text" name="notes" class="form-control" placeholder="e.g. Less ice, extra hot..." value="{{ $item['notes'] ?? '' }}">
                          <button type="submit" class="btn btn-d8-navy">Save</button>
                        </div>
                      </form>
                    </div>
                  </div>

                  <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                    <span class="small text-muted fw-bold">Qty:</span>
                    <form action="{{ route('cart.update') }}" method="POST" class="d-flex align-items-center gap-2">
                      @csrf
                      <input type="hidden" name="item_id" value="{{ $itemId }}">
                      
                      <button type="submit" name="quantity" value="{{ max(0, $item['quantity'] - 1) }}" class="btn btn-sm btn-outline-dark rounded-circle" style="width: 28px; height: 28px; padding: 0;">
                        <i class="bi bi-dash"></i>
                      </button>

                      <span class="fw-bold px-2">{{ $item['quantity'] }}</span>

                      <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="btn btn-sm btn-outline-dark rounded-circle" style="width: 28px; height: 28px; padding: 0;">
                        <i class="bi bi-plus"></i>
                      </button>
                    </form>

                    <span class="fw-bold text-d8-navy">
                      {{ \App\Helpers\Format::rupiah((float) $item['total_price']) }}
                    </span>
                  </div>

                </div>
              </div>
            </div>
          @endforeach
        </div>

      </div>

      <!-- Right Column: Order Payment Summary -->
      <div class="col-12 col-lg-5">
        <div class="bg-white border rounded-4 p-4 shadow-sm" style="position: sticky; top: 96px;">
          <h3 class="fw-bold fs-5 text-d8-navy font-serif mb-3">Order Summary</h3>
          
          <div class="d-flex justify-content-between text-muted mb-2">
            <span>Items Subtotal ({{ $count }} items)</span>
            <span class="fw-bold text-dark">{{ \App\Helpers\Format::rupiah((float) ($subtotal ?? $total)) }}</span>
          </div>

          @if (!empty($setting) && $setting->tax_enabled && ($taxAmount ?? 0) > 0)
            <div class="d-flex justify-content-between text-muted mb-2">
              <span>{{ $setting->tax_label }} ({{ $setting->tax_rate }}%)</span>
              <span class="fw-bold text-dark">{{ \App\Helpers\Format::rupiah((float) $taxAmount) }}</span>
            </div>
          @endif

          @if (!empty($setting) && $setting->service_enabled && ($serviceAmount ?? 0) > 0)
            <div class="d-flex justify-content-between text-muted mb-2">
              <span>Service Charge ({{ $setting->service_rate }}%)</span>
              <span class="fw-bold text-dark">{{ \App\Helpers\Format::rupiah((float) $serviceAmount) }}</span>
            </div>
          @elseif (empty($setting) || (!$setting->tax_enabled && !$setting->service_enabled))
            <div class="d-flex justify-content-between text-muted mb-2">
              <span>Service &amp; Table Dine-in</span>
              <span class="text-success fw-bold">FREE</span>
            </div>
          @endif

          <hr class="my-3">

          <div class="d-flex justify-content-between fs-4 fw-bold text-d8-navy mb-4">
            <span>Total Amount</span>
            <span class="text-d8-caramel">{{ \App\Helpers\Format::rupiah((float) $total) }}</span>
          </div>

          <div class="d-flex flex-column gap-2">
            <a href="{{ route('checkout') }}" class="btn btn-d8-navy py-3 fs-6 w-100 rounded-pill fw-bold text-d8-cream shadow d-flex align-items-center justify-content-center gap-2">
              <span>PROCEED TO CHECKOUT</span>
              <i class="bi bi-arrow-right"></i>
            </a>
            <a href="{{ route('menu') }}" class="btn btn-outline-dark rounded-pill py-2 w-100">+ Continue Shopping</a>
          </div>
        </div>
      </div>

    </div>

  @endif

</div>
@endsection
