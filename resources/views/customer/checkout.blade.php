@extends('layouts.main')

@section('content')
<!-- FRAME 10 — CHECKOUT -->

@include('components.desktop_header', [
    'table' => $table,
    'customerName' => $customerName,
    'cartCount' => count($items)
])

<div class="d8-sub-header d-flex d-lg-none">
  <a href="{{ route('cart') }}" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">Order Checkout</h1>
  <div style="width: 24px;"></div>
</div>

<div class="container-lg py-lg-4 px-3 px-lg-4" style="padding-bottom: 120px !important;">

  <div class="d-none d-lg-flex align-items-center gap-2 mb-4 text-muted small">
    <a href="{{ route('cart') }}" class="text-muted text-decoration-none"><i class="bi bi-chevron-left me-1"></i> Back to Cart</a>
    <span>/</span>
    <span class="fw-bold text-d8-navy">Checkout &amp; Confirmation</span>
  </div>

  <div class="row g-4">
    
    <!-- Left Column: Delivery details & items list -->
    <div class="col-12 col-lg-7">
      
      <div class="bg-white border rounded-4 p-4 mb-4 shadow-sm">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h2 class="fw-bold fs-5 text-d8-navy font-serif mb-0">Delivery Destination</h2>
          <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">Dine-in QR Verified</span>
        </div>
        
        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
          <span class="text-muted">Customer Name</span>
          <span class="fw-bold text-d8-navy fs-6">{{ $customerName }}</span>
        </div>

        <div class="d-flex justify-content-between align-items-center py-2">
          <span class="text-muted">Table QR Destination</span>
          <span class="fw-bold text-d8-navy fs-6 text-d8-caramel">{{ $table }}</span>
        </div>
      </div>

      <div class="bg-white border rounded-4 p-4 shadow-sm">
        <h2 class="fw-bold fs-5 text-d8-navy font-serif mb-3">Order Items ({{ count($items) }})</h2>
        
        @foreach ($items as $item)
          <div class="d-flex justify-content-between align-items-start py-3 border-bottom">
            <div>
              <div class="fw-bold text-d8-navy fs-6">
                {{ $item['quantity'] }}x {{ $item['name'] }}
              </div>
              @if (!empty($item['options']))
                <div class="text-muted small">
                  {{ implode(', ', array_values($item['options'])) }}
                </div>
              @endif
              @if (!empty($item['notes']))
                <div class="cart-note-badge mt-1" style="font-size: 0.75rem;">
                  Note: {{ $item['notes'] }}
                </div>
              @endif
            </div>
            <div class="fw-bold text-d8-navy text-end fs-6">
              {{ \App\Helpers\Format::rupiah((float) $item['total_price']) }}
            </div>
          </div>
        @endforeach
      </div>

    </div>

    <!-- Right Column: Final Total & Payment CTA -->
    <div class="col-12 col-lg-5">
      <div class="bg-white border rounded-4 p-4 shadow-sm" style="position: sticky; top: 96px;">
        <h2 class="fw-bold fs-5 text-d8-navy font-serif mb-3">Final Calculation</h2>

        <div class="d-flex justify-content-between text-muted mb-2">
          <span>Items Subtotal</span>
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
            <span>Service &amp; Dine-in Handling</span>
            <span class="text-success fw-bold">FREE</span>
          </div>
        @endif

        <hr class="my-3">

        <div class="d-flex justify-content-between fs-4 fw-bold text-d8-navy mb-4">
          <span>Total To Pay</span>
          <span class="text-d8-caramel">{{ \App\Helpers\Format::rupiah((float) $total) }}</span>
        </div>

        <div class="alert alert-light border small text-muted mb-4">
          <i class="bi bi-shield-check text-success me-1"></i>
          Orders are prepared once payment is confirmed.
        </div>

        <a href="{{ route('payment.select') }}" class="btn btn-d8-navy py-3 fs-6 w-100 rounded-pill fw-bold text-d8-cream shadow d-flex align-items-center justify-content-center gap-2">
          <span>SELECT PAYMENT METHOD</span>
          <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>

  </div>

</div>
@endsection
