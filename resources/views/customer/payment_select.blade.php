@extends('layouts.main')

@section('content')
<!-- FRAME 11 — PAYMENT SELECTION -->

@include('components.desktop_header', [
    'table' => $table,
    'customerName' => $customerName
])

<div class="d8-sub-header d-flex d-lg-none">
  <a href="{{ route('checkout') }}" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">Select Payment</h1>
  <div style="width: 24px;"></div>
</div>

<div class="container-lg py-lg-4 px-3 px-lg-4" style="max-width: 640px; margin: 0 auto; padding-bottom: 120px !important;">

  <div class="d-none d-lg-flex align-items-center gap-2 mb-4 text-muted small">
    <a href="{{ route('checkout') }}" class="text-muted text-decoration-none"><i class="bi bi-chevron-left me-1"></i> Back to Checkout</a>
    <span>/</span>
    <span class="fw-bold text-d8-navy">Select Payment</span>
  </div>

  <div class="bg-d8-navy text-white rounded-4 p-4 mb-4 shadow">
    <div class="small text-white-50">TOTAL PAYMENT DUE</div>
    <div class="fs-2 fw-bold text-d8-cream">{{ \App\Helpers\Format::rupiah((float) $total) }}</div>
    <div class="small text-white-50 mt-1">Table: {{ $table }} • {{ $customerName }}</div>
  </div>

  <form action="{{ route('payment.proceed') }}" method="POST" id="paymentMethodForm">
    @csrf
    <h2 class="fw-bold fs-5 text-d8-navy font-serif mb-3">Choose Payment Method</h2>

    <label class="card mb-3 p-3 border-2 border-primary rounded-4 cursor-pointer shadow-sm d-flex flex-row align-items-center gap-3">
      <input type="radio" name="payment_method" value="qris" checked class="form-check-input mt-0 fs-5">
      <div style="width: 52px; height: 52px; background: #FFF3E0; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
        <i class="bi bi-qr-code text-warning-emphasis fs-2"></i>
      </div>
      <div class="flex-grow-1">
        <div class="d-flex align-items-center justify-content-between">
          <span class="fw-bold text-d8-navy fs-6">QRIS Digital Payment</span>
          <span class="badge bg-success">Instant</span>
        </div>
        <div class="small text-muted">BCA, Mandiri, GoPay, OVO, Dana, ShopeePay</div>
      </div>
    </label>

    <label class="card mb-4 p-3 border rounded-4 cursor-pointer shadow-sm d-flex flex-row align-items-center gap-3">
      <input type="radio" name="payment_method" value="cash" class="form-check-input mt-0 fs-5">
      <div style="width: 52px; height: 52px; background: #E8F5E9; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
        <i class="bi bi-cash-stack text-success fs-2"></i>
      </div>
      <div class="flex-grow-1">
        <div class="d-flex align-items-center justify-content-between">
          <span class="fw-bold text-d8-navy fs-6">Cash at Cashier</span>
          <span class="badge bg-secondary">Counter</span>
        </div>
        <div class="small text-muted">Pay with cash directly at the bar counter</div>
      </div>
    </label>

    <button type="submit" class="btn btn-d8-navy py-3 fs-6 w-100 rounded-pill fw-bold text-d8-cream shadow d-flex align-items-center justify-content-center gap-2">
      <span>CONTINUE TO PAYMENT</span>
      <i class="bi bi-arrow-right"></i>
    </button>
  </form>

</div>
@endsection
