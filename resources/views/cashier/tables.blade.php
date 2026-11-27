@extends('layouts.staff')

@section('content')
<div class="container-fluid py-4 px-3 px-lg-4">

  <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
      <h1 class="fs-3 fw-bold text-d8-navy font-serif m-0">Status &amp; Denah Meja</h1>
      <p class="text-muted small mb-0">Pantau ketersediaan meja dan transaksi aktif per nomor meja.</p>
    </div>
    <a href="{{ route('cashier.index') }}" class="btn btn-sm btn-d8-navy rounded-pill px-4 py-2">
      <i class="bi bi-plus-lg me-1"></i> Order Baru di POS
    </a>
  </div>

  <div class="row row-cols-1 row-cols-md-3 row-cols-xl-4 g-4">
    @foreach ($tables as $t)
      @php
        $ordersAtTable = $activeOrders[$t->table_code] ?? collect();
        $isOccupied = $ordersAtTable->isNotEmpty();
        $totalBillAtTable = $ordersAtTable->sum('total');
      @endphp

      <div class="col">
        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden {{ $isOccupied ? 'border-2 border-danger' : 'border-2 border-success-subtle' }}">
          
          <!-- Header -->
          <div class="p-3 {{ $isOccupied ? 'bg-danger-subtle text-dark' : 'bg-success-subtle text-success' }} d-flex justify-content-between align-items-center">
            <div>
              <div class="fw-bold fs-5">{{ $t->table_code }}</div>
              <div class="small text-muted" style="font-size: 0.72rem;">Area: {{ $t->area }}</div>
            </div>
            <span class="badge {{ $isOccupied ? 'bg-danger' : 'bg-success' }} rounded-pill px-3 py-1">
              {{ $isOccupied ? 'TERISI (' . count($ordersAtTable) . ')' : 'KOSONG' }}
            </span>
          </div>

          <!-- Body -->
          <div class="card-body p-3">
            @if ($isOccupied)
              <div class="small fw-bold text-d8-navy mb-2">Pesanan Aktif di Meja Ini:</div>
              <div style="max-height: 140px; overflow-y: auto;">
                @foreach ($ordersAtTable as $o)
                  <div class="p-2 mb-2 bg-light rounded-3 border">
                    <div class="d-flex justify-content-between small fw-bold">
                      <span>{{ $o->order_code }}</span>
                      <span class="text-d8-caramel">{{ \App\Helpers\Format::rupiah((float) $o->total) }}</span>
                    </div>
                    <div class="d-flex justify-content-between text-muted" style="font-size: 0.72rem;">
                      <span>Guest: {{ $o->customer_name }}</span>
                      <span class="badge bg-secondary text-capitalize">{{ $o->order_status }}</span>
                    </div>
                  </div>
                @endforeach
              </div>

              <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2 fw-bold text-d8-navy">
                <span>Total Billing</span>
                <span class="text-danger fs-6">{{ \App\Helpers\Format::rupiah((float) $totalBillAtTable) }}</span>
              </div>
            @else
              <div class="text-center py-4 text-muted">
                <i class="bi bi-check-circle fs-2 text-success opacity-50"></i>
                <div class="small fw-bold mt-1">Meja Siap Ditempati</div>
                <div style="font-size: 0.7rem;">QR Code meja aktif untuk scan tamu.</div>
              </div>
            @endif
          </div>

          <!-- Footer -->
          <div class="card-footer bg-white p-3 border-top text-center">
            <a href="{{ route('cashier.index', ['table' => $t->table_code]) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-1 w-100">
              <i class="bi bi-cart-plus me-1"></i> Buka Billing di Meja Ini
            </a>
          </div>

        </div>
      </div>
    @endforeach
  </div>

</div>
@endsection
