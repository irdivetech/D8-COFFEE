@extends('layouts.main')

@section('content')
<!-- FRAME 12 — PAYMENT DETAILS -->

@include('components.desktop_header', [
    'table' => $order['delivery_table'],
    'customerName' => $order['customer_name']
])

<div class="d8-sub-header d-flex d-lg-none">
  <a href="{{ route('menu') }}" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">Payment Details</h1>
  <div style="width: 24px;"></div>
</div>

<div class="container-lg py-lg-4 px-3 px-lg-4" style="max-width: 640px; margin: 0 auto; padding-bottom: 120px !important;">

  <div class="bg-white border rounded-4 p-4 mb-4 text-center shadow-sm">
    <div class="small text-muted fw-bold">ORDER CODE</div>
    <div class="fs-3 fw-bold text-d8-navy letter-spacing-1">{{ $order['order_code'] }}</div>
    <div class="fs-2 fw-bold text-d8-caramel mt-1">{{ \App\Helpers\Format::rupiah((float) $order['total']) }}</div>
    <div class="badge bg-light text-dark border mt-2 px-3 py-2">
      Table {{ $order['delivery_table'] }} • {{ $order['customer_name'] }}
    </div>
  </div>

  @if ($order['payment_method'] === 'qris')
    <div class="bg-white border rounded-4 p-4 mb-4 text-center shadow-sm">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="fw-bold text-d8-navy">QRIS National Standard</span>
        <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i> 14:59</span>
      </div>

      <div class="p-3 bg-light rounded-4 d-inline-block border mb-3 position-relative">
        <svg width="220" height="220" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect width="200" height="200" fill="white"/>
          <rect x="15" y="15" width="45" height="45" rx="4" fill="#13152E"/>
          <rect x="25" y="25" width="25" height="25" rx="2" fill="white"/>
          <rect x="30" y="30" width="15" height="15" fill="#13152E"/>
          
          <rect x="140" y="15" width="45" height="45" rx="4" fill="#13152E"/>
          <rect x="150" y="25" width="25" height="25" rx="2" fill="white"/>
          <rect x="155" y="30" width="15" height="15" fill="#13152E"/>

          <rect x="15" y="140" width="45" height="45" rx="4" fill="#13152E"/>
          <rect x="25" y="150" width="25" height="25" rx="2" fill="white"/>
          <rect x="30" y="155" width="15" height="15" fill="#13152E"/>

          <circle cx="100" cy="100" r="24" fill="#F9F7CD" stroke="#13152E" stroke-width="2"/>
          <text x="100" y="106" font-family="serif" font-weight="bold" font-size="16" fill="#13152E" text-anchor="middle">D8</text>

          <rect x="75" y="20" width="10" height="10" fill="#13152E"/>
          <rect x="95" y="30" width="15" height="10" fill="#13152E"/>
          <rect x="115" y="20" width="10" height="15" fill="#13152E"/>
          <rect x="70" y="55" width="20" height="10" fill="#13152E"/>
          <rect x="100" y="60" width="10" height="15" fill="#13152E"/>
          <rect x="120" y="55" width="15" height="10" fill="#13152E"/>
          <rect x="20" y="75" width="15" height="10" fill="#13152E"/>
          <rect x="45" y="80" width="10" height="20" fill="#13152E"/>
          <rect x="145" y="75" width="25" height="10" fill="#13152E"/>
          <rect x="175" y="90" width="10" height="20" fill="#13152E"/>
          <rect x="70" y="140" width="15" height="10" fill="#13152E"/>
          <rect x="100" y="145" width="20" height="15" fill="#13152E"/>
          <rect x="135" y="140" width="10" height="20" fill="#13152E"/>
          <rect x="75" y="170" width="25" height="10" fill="#13152E"/>
          <rect x="120" y="170" width="15" height="15" fill="#13152E"/>
          <rect x="155" y="165" width="20" height="15" fill="#13152E"/>
        </svg>
      </div>

      <p class="text-muted small mb-0">
        Scan this QRIS code using any mobile banking or e-wallet application (BCA, Mandiri, GoPay, OVO, ShopeePay, Dana).
      </p>
    </div>
  @else
    <div class="bg-white border rounded-4 p-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center gap-3 mb-3">
        <div style="width: 48px; height: 48px; background: #E8F5E9; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
          <i class="bi bi-cash-stack text-success fs-3"></i>
        </div>
        <div>
          <h2 class="fs-5 fw-bold text-d8-navy mb-0">Pay Cash at Cashier</h2>
          <div class="small text-muted">Proceed to the main counter</div>
        </div>
      </div>

      <div class="bg-light p-3 rounded-3 mb-3 border text-center">
        <span class="small text-muted fw-bold">MENTION YOUR ORDER CODE</span>
        <div class="fs-3 fw-bold text-d8-navy letter-spacing-1">{{ $order['order_code'] }}</div>
      </div>

      <ol class="small text-muted ps-3 mb-0" style="line-height: 1.8;">
        <li>Walk to the cashier counter at the bar.</li>
        <li>Show or mention order code <strong>{{ $order['order_code'] }}</strong>.</li>
        <li>Pay the exact amount of <strong>{{ \App\Helpers\Format::rupiah((float) $order['total']) }}</strong>.</li>
        <li>Cashier will confirm payment and your drinks will enter the brewing queue.</li>
      </ol>
    </div>
  @endif

  <!-- Simulator Controls for Phase 1 Demo -->
  <div class="card border-warning bg-light p-4 rounded-4 shadow-sm mb-4">
    <div class="fw-bold text-warning-emphasis fs-6 mb-1">
      <i class="bi bi-gear-fill me-1"></i> Phase 1 — Payment Flow Simulation
    </div>
    <p class="text-muted small mb-3">
      Simulate payment callback results from the payment gateway / cashier:
    </p>

    <div class="d-flex flex-column gap-2">
      <form action="{{ route('payment.simulate', ['code' => $order['order_code']]) }}" method="POST">
        @csrf
        <input type="hidden" name="action" value="success">
        <button type="submit" class="btn btn-success btn-sm w-100 py-2 fw-bold rounded-pill">
          <i class="bi bi-check-circle me-1"></i> Simulate Payment Success &raquo;
        </button>
      </form>

      <form action="{{ route('payment.simulate', ['code' => $order['order_code']]) }}" method="POST">
        @csrf
        <input type="hidden" name="action" value="failed">
        <button type="submit" class="btn btn-outline-danger btn-sm w-100 py-2 rounded-pill">
          <i class="bi bi-x-circle me-1"></i> Simulate Payment Failed
        </button>
      </form>

      <form action="{{ route('payment.simulate', ['code' => $order['order_code']]) }}" method="POST">
        @csrf
        <input type="hidden" name="action" value="expired">
        <button type="submit" class="btn btn-outline-secondary btn-sm w-100 py-2 rounded-pill">
          <i class="bi bi-clock-history me-1"></i> Simulate Payment Expired
        </button>
      </form>
    </div>
  </div>

  <div class="text-center">
    <a href="{{ route('menu') }}" class="btn btn-outline-dark rounded-pill px-4 py-2">
      Cancel &amp; Return to Menu
    </a>
  </div>

</div>
@endsection
