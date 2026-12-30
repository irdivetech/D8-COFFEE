@extends('layouts.main')

@section('content')
<!-- MY ORDERS — GUEST ORDER LOOKUP -->

@include('components.desktop_header', [
    'table' => $table
])

<div class="d8-sub-header d-flex d-lg-none">
  <a href="{{ route('home') }}" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">My Orders</h1>
  <div style="width: 24px;"></div>
</div>

<div class="container-lg py-lg-4 px-3 px-lg-4" style="max-width: 680px; margin: 0 auto; padding-bottom: 120px !important;">

  <div class="d-none d-lg-flex align-items-center gap-2 mb-4 text-muted small">
    <a href="{{ route('menu') }}" class="text-muted text-decoration-none"><i class="bi bi-chevron-left me-1"></i> Back to Menu</a>
    <span>/</span>
    <span class="fw-bold text-d8-navy">My Orders (Guest Lookup)</span>
  </div>

  <div class="bg-white border rounded-4 p-4 mb-4 shadow-sm">
    <label class="d8-form-label mb-2" for="searchOrderInput">
      <i class="bi bi-search me-1"></i> Look Up Order Code
    </label>
    <form action="{{ route('my-orders') }}" method="GET" class="d-flex gap-2">
      <input type="text" name="code" id="searchOrderInput" class="form-control rounded-pill px-3 py-2" placeholder="e.g. D8-261127-E43B" value="{{ $searchCode ?? '' }}" style="text-transform: uppercase;">
      <button type="submit" class="btn btn-d8-navy rounded-pill px-4">Find</button>
    </form>
  </div>

  @if (!empty($searchCode))
    <h2 class="fw-bold fs-6 text-d8-navy mb-2">Search Result</h2>
    @if ($searchedOrder)
      <div class="bg-white border rounded-4 p-4 mb-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="fw-bold text-d8-navy fs-5">{{ $searchedOrder['order_code'] }}</span>
          <span class="badge bg-primary text-uppercase px-3 py-2">{{ $searchedOrder['order_status'] }}</span>
        </div>
        <div class="small text-muted mb-3">
          Table: <strong>{{ $searchedOrder['delivery_table'] }}</strong> • Customer: <strong>{{ $searchedOrder['customer_name'] }}</strong>
        </div>
        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
          <span class="fw-bold text-d8-caramel fs-5">{{ \App\Helpers\Format::rupiah((float) $searchedOrder['total']) }}</span>
          <a href="{{ route('order.track', ['code' => $searchedOrder['order_code']]) }}" class="btn btn-sm btn-d8-navy rounded-pill px-4 py-2">
            Track Order &raquo;
          </a>
        </div>
      </div>
    @else
      <div class="alert alert-warning small mb-4 rounded-3">
        No order found with code "{{ $searchCode }}".
      </div>
    @endif
  @endif

  <h2 class="fw-bold fs-5 text-d8-navy font-serif mb-3">Your Recent Orders</h2>

  @if ($orders->isEmpty())
    <div class="text-center py-5 bg-white rounded-4 border">
      <i class="bi bi-clock-history text-muted" style="font-size: 3rem;"></i>
      <p class="text-muted mt-3 small">You have no active guest orders yet.</p>
      <a href="{{ route('menu') }}" class="btn btn-d8-cream text-d8-navy fw-bold rounded-pill px-4 py-2">
        START AN ORDER
      </a>
    </div>
  @else
    <div class="d-flex flex-column gap-3">
      @foreach ($orders as $ord)
        <div class="bg-white border rounded-4 p-4 shadow-sm">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
              <div class="fw-bold text-d8-navy fs-6">{{ $ord['order_code'] }}</div>
              <div class="small text-muted">Table: {{ $ord['delivery_table'] }} • {{ count($ord['items']) }} items</div>
            </div>
            
            @php
              $badgeMap = [
                'confirmed' => 'bg-secondary',
                'preparing' => 'bg-warning text-dark',
                'ready' => 'bg-info text-dark',
                'delivering' => 'bg-primary',
                'completed' => 'bg-success'
              ];
              $status = $ord['order_status'] ?? 'confirmed';
            @endphp
            <span class="badge {{ $badgeMap[$status] ?? 'bg-dark' }} text-uppercase px-3 py-2">
              {{ $status }}
            </span>
          </div>

          <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-2">
            <span class="fw-bold text-d8-caramel fs-5">{{ \App\Helpers\Format::rupiah((float) $ord['total']) }}</span>
            <a href="{{ route('order.track', ['code' => $ord['order_code']]) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-1">
              View Status &raquo;
            </a>
          </div>
        </div>
      @endforeach
    </div>
  @endif

</div>
@endsection
