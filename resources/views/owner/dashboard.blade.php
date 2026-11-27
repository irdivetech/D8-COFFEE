@extends('layouts.staff')

@section('content')
<div class="container-fluid py-4 px-3 px-lg-4">

  <!-- Title & Owner Welcome -->
  <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
    <div>
      <h1 class="fs-3 fw-bold text-d8-navy font-serif m-0">Owner &amp; Executive Dashboard</h1>
      <p class="text-muted small mb-0">Ringkasan performa finansial, omzet harian, dan menu terlaris DNEIGHTT Coffee.</p>
    </div>

    <!-- Quick Navigation to Modules -->
    <div class="d-flex gap-2">
      <a href="{{ route('owner.menu') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-2">
        <i class="bi bi-cup-hot me-1"></i> Master Menu
      </a>
      <a href="{{ route('owner.tables') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-2">
        <i class="bi bi-qr-code me-1"></i> QR Meja
      </a>
      <a href="{{ route('owner.reports') }}" class="btn btn-sm btn-d8-navy rounded-pill px-3 py-2 text-d8-cream">
        <i class="bi bi-file-earmark-bar-graph me-1"></i> Laporan Keuangan
      </a>
    </div>
  </div>

  <!-- KPI Metric Cards Row -->
  <div class="row g-3 mb-4">
    
    <!-- Today Revenue -->
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <span class="small text-muted fw-bold">OMZET HARI INI</span>
          <div class="p-2 bg-success-subtle text-success rounded-3">
            <i class="bi bi-cash-stack fs-5"></i>
          </div>
        </div>
        <div class="fs-4 fw-bold text-d8-navy">{{ \App\Helpers\Format::rupiah((float) $todayRevenue) }}</div>
        <div class="small text-muted mt-1">
          <span class="fw-bold text-dark">{{ $todayOrdersCount }}</span> transaksi hari ini
        </div>
      </div>
    </div>

    <!-- This Month Revenue -->
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <span class="small text-muted fw-bold">OMZET BULAN INI</span>
          <div class="p-2 bg-primary-subtle text-primary rounded-3">
            <i class="bi bi-calendar-check fs-5"></i>
          </div>
        </div>
        <div class="fs-4 fw-bold text-d8-caramel">{{ \App\Helpers\Format::rupiah((float) $monthRevenue) }}</div>
        <div class="small text-muted mt-1">
          <span class="fw-bold text-dark">{{ $monthOrdersCount }}</span> transaksi bulan ini
        </div>
      </div>
    </div>

    <!-- All-Time Revenue -->
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <span class="small text-muted fw-bold">TOTAL PENDAPATAN</span>
          <div class="p-2 bg-warning-subtle text-warning-emphasis rounded-3">
            <i class="bi bi-graph-up-arrow fs-5"></i>
          </div>
        </div>
        <div class="fs-4 fw-bold text-d8-navy">{{ \App\Helpers\Format::rupiah((float) $totalRevenueAll) }}</div>
        <div class="small text-muted mt-1">
          <span class="fw-bold text-dark">{{ $totalOrdersAll }}</span> total order tercatat
        </div>
      </div>
    </div>

    <!-- Active Tables -->
    <div class="col-12 col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <span class="small text-muted fw-bold">METODE PEMBAYARAN</span>
          <div class="p-2 bg-info-subtle text-info-emphasis rounded-3">
            <i class="bi bi-pie-chart-fill fs-5"></i>
          </div>
        </div>
        <div class="d-flex justify-content-between small mb-1">
          <span>QRIS Digital:</span>
          <span class="fw-bold text-primary">{{ \App\Helpers\Format::rupiah((float) $qrisTotal) }}</span>
        </div>
        <div class="d-flex justify-content-between small">
          <span>Tunai (Cash):</span>
          <span class="fw-bold text-success">{{ \App\Helpers\Format::rupiah((float) $cashTotal) }}</span>
        </div>
      </div>
    </div>

  </div>

  <div class="row g-4 mb-4">
    
    <!-- Left Column: Top Selling Menu Items -->
    <div class="col-12 col-lg-5">
      <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="fs-5 fw-bold text-d8-navy font-serif m-0">Top 5 Menu Terlaris</h2>
          <span class="badge bg-light text-muted border">Berdasarkan Quantity</span>
        </div>

        @if ($topProducts->isEmpty())
          <div class="text-center py-4 text-muted small">
            Belum ada data penjualan tercatat.
          </div>
        @else
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light small">
                <tr>
                  <th>No</th>
                  <th>Nama Menu</th>
                  <th class="text-center">Terjual</th>
                  <th class="text-end">Total Omzet</th>
                </tr>
              </thead>
              <tbody class="small">
                @foreach ($topProducts as $idx => $tp)
                  <tr>
                    <td>
                      <span class="badge rounded-circle {{ $idx === 0 ? 'bg-warning text-dark' : 'bg-light text-dark border' }}" style="width: 24px; height: 24px; line-height: 18px;">
                        {{ $idx + 1 }}
                      </span>
                    </td>
                    <td class="fw-bold text-d8-navy">{{ $tp->product_name }}</td>
                    <td class="text-center fw-bold">{{ $tp->total_qty }}x</td>
                    <td class="text-end text-d8-caramel fw-bold">{{ \App\Helpers\Format::rupiah((float) $tp->total_sales) }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>

    <!-- Right Column: Recent Transactions -->
    <div class="col-12 col-lg-7">
      <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="fs-5 fw-bold text-d8-navy font-serif m-0">Transaksi Terkini</h2>
          <a href="{{ route('owner.reports') }}" class="small text-decoration-none fw-bold">Lihat Semua Laporan &raquo;</a>
        </div>

        @if ($recentOrders->isEmpty())
          <div class="text-center py-4 text-muted small">
            Belum ada transaksi.
          </div>
        @else
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
              <thead class="table-light">
                <tr>
                  <th>Kode Order</th>
                  <th>Waktu</th>
                  <th>Meja</th>
                  <th>Tamu</th>
                  <th>Total</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($recentOrders as $ro)
                  <tr>
                    <td class="fw-bold text-d8-navy">{{ $ro->order_code }}</td>
                    <td class="text-muted">{{ $ro->created_at ? $ro->created_at->format('H:i') : '' }}</td>
                    <td>{{ $ro->delivery_table }}</td>
                    <td>{{ $ro->customer_name }}</td>
                    <td class="fw-bold text-d8-caramel">{{ \App\Helpers\Format::rupiah((float) $ro->total) }}</td>
                    <td>
                      <span class="badge {{ $ro->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ strtoupper($ro->payment_status) }}
                      </span>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>

  </div>

</div>
@endsection
