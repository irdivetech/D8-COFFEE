@extends('layouts.main')

@section('content')
<!-- FRAME 13 — PAYMENT RESULT -->

@include('components.desktop_header', [
    'table' => $order['delivery_table'],
    'customerName' => $order['customer_name']
])

<div class="d8-sub-header d-flex d-lg-none">
  <div style="width: 24px;"></div>
  <h1 class="d8-sub-title">Payment Status</h1>
  <div style="width: 24px;"></div>
</div>

<div class="container-lg py-lg-4 px-3 px-lg-4 text-center" style="max-width: 580px; margin: 0 auto; padding-bottom: 120px !important;">

  @if ($status === 'success' || ($order['payment_status'] ?? '') === 'paid')
    <div class="py-4">
      <div class="mb-3 text-success" style="font-size: 4rem;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <h2 class="fw-bold text-d8-navy fs-3 font-serif mb-1">Payment Successful!</h2>
      <p class="text-muted small mb-4">Your order has been confirmed and forwarded to our baristas.</p>

      <div class="bg-white border rounded-4 p-4 text-start shadow-sm mb-4">
        <div class="d-flex justify-content-between py-2 border-bottom">
          <span class="text-muted small">Order Code</span>
          <span class="fw-bold text-d8-navy fs-6">{{ $order['order_code'] }}</span>
        </div>
        <div class="d-flex justify-content-between py-2 border-bottom">
          <span class="text-muted small">Table Destination</span>
          <span class="fw-bold text-d8-navy fs-6">{{ $order['delivery_table'] }}</span>
        </div>
        <div class="d-flex justify-content-between py-2 border-bottom">
          <span class="text-muted small">Customer</span>
          <span class="fw-bold text-d8-navy fs-6">{{ $order['customer_name'] }}</span>
        </div>
        <div class="d-flex justify-content-between py-2">
          <span class="text-muted small">Total Paid</span>
          <span class="fw-bold text-success fs-5">{{ \App\Helpers\Format::rupiah((float) $order['total']) }}</span>
        </div>
      </div>

      <a href="{{ route('order.track', ['code' => $order['order_code']]) }}" class="btn btn-d8-navy py-3 fs-6 w-100 rounded-pill fw-bold text-d8-cream shadow mb-2">
        <i class="bi bi-radar me-1"></i> TRACK YOUR ORDER
      </a>
      <a href="{{ route('menu') }}" class="btn btn-outline-dark rounded-pill py-2 w-100">
        Back to Menu
      </a>
    </div>

  @elseif ($status === 'failed')
    <div class="py-4">
      <div class="mb-3 text-danger" style="font-size: 4rem;">
        <i class="bi bi-x-circle-fill"></i>
      </div>
      <h2 class="fw-bold text-d8-navy fs-3 font-serif mb-1">Payment Unsuccessful</h2>
      <p class="text-muted small mb-4">We could not process your transaction. Please try again or pay cash at the cashier.</p>

      <a href="{{ route('payment.detail', ['code' => $order['order_code']]) }}" class="btn btn-d8-navy py-3 fs-6 w-100 rounded-pill fw-bold text-d8-cream shadow mb-2">
        <i class="bi bi-arrow-clockwise me-1"></i> RETRY PAYMENT
      </a>
      <a href="{{ route('menu') }}" class="btn btn-outline-dark rounded-pill py-2 w-100">
        Return to Menu
      </a>
    </div>

  @elseif ($status === 'expired')
    <div class="py-4">
      <div class="mb-3 text-secondary" style="font-size: 4rem;">
        <i class="bi bi-clock-history"></i>
      </div>
      <h2 class="fw-bold text-d8-navy fs-3 font-serif mb-1">Payment Session Expired</h2>
      <p class="text-muted small mb-4">The payment window timed out. Please initiate a new order from your table.</p>

      <a href="{{ route('menu') }}" class="btn btn-d8-navy py-3 fs-6 w-100 rounded-pill fw-bold text-d8-cream shadow mb-2">
        START NEW ORDER
      </a>
    </div>
  @endif

</div>
@endsection
