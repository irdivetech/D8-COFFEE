@extends('layouts.main')

@section('content')
<!-- FRAME 16 — ORDER COMPLETED -->

@include('components.desktop_header', [
    'table' => $order['delivery_table'],
    'customerName' => $order['customer_name']
])

<div class="d8-sub-header d-flex d-lg-none">
  <div style="width: 24px;"></div>
  <h1 class="d8-sub-title">Order Finished</h1>
  <div style="width: 24px;"></div>
</div>

<div class="container-lg py-lg-4 px-3 px-lg-4 text-center" style="max-width: 580px; margin: 0 auto; padding-bottom: 120px !important;">

  <div class="py-4">
    <div class="mb-3 text-d8-caramel" style="font-size: 4rem;">
      <i class="bi bi-cup-hot-fill"></i>
    </div>
    
    <h2 class="fw-bold text-d8-navy fs-2 font-serif mb-1">Enjoy Your Coffee!</h2>
    <p class="text-muted small mb-4">Your order has been fully served. Thank you for dining with DNEIGHTT Coffee.</p>

    <div class="bg-white border rounded-4 p-4 text-start shadow-sm mb-4">
      <div class="d-flex justify-content-between py-2 border-bottom">
        <span class="text-muted small">Order Code</span>
        <span class="fw-bold text-d8-navy fs-6">{{ $order['order_code'] }}</span>
      </div>
      <div class="d-flex justify-content-between py-2 border-bottom">
        <span class="text-muted small">Customer</span>
        <span class="fw-bold text-d8-navy fs-6">{{ $order['customer_name'] }}</span>
      </div>
      <div class="d-flex justify-content-between py-2 border-bottom">
        <span class="text-muted small">Served At Table</span>
        <span class="fw-bold text-d8-navy fs-6 text-d8-caramel">{{ $order['delivery_table'] }}</span>
      </div>

      <div class="pt-3">
        <div class="small text-muted fw-bold mb-2">Items Served:</div>
        @foreach ($order['items'] as $item)
          <div class="d-flex justify-content-between small text-muted py-1">
            <span>{{ $item['quantity'] }}x {{ $item['name'] }}</span>
            <span class="fw-semibold text-dark">{{ \App\Helpers\Format::rupiah((float) $item['total_price']) }}</span>
          </div>
        @endforeach
      </div>

      <div class="d-flex justify-content-between pt-3 border-top mt-3 fw-bold text-d8-navy fs-5">
        <span>Total Paid</span>
        <span class="text-success">{{ \App\Helpers\Format::rupiah((float) $order['total']) }}</span>
      </div>
    </div>

    <div class="d-flex flex-column gap-2">
      <a href="{{ route('home') }}" class="btn btn-d8-cream py-3 fs-6 w-100 rounded-pill fw-bold text-d8-navy shadow">
        BACK TO HOMEPAGE
      </a>
      <a href="{{ route('menu') }}" class="btn btn-outline-dark rounded-pill py-2 w-100">
        Order More Items
      </a>
    </div>

  </div>

</div>
@endsection
