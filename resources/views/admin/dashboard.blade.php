@extends('layouts.admin')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
  <div>
    <h1 class="fs-3 fw-bold text-d8-navy font-serif m-0">Executive Dashboard</h1>
    <p class="text-muted small mb-0">Ringkasan performa omzet, shift kasir, dan produk terlaris DNEIGHTT Coffee.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.menu') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-2">
      <i class="bi bi-cup-hot me-1"></i> Kelola Menu
    </a>
    <a href="{{ route('admin.settings') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-2">
      <i class="bi bi-sliders me-1"></i> Pajak &amp; Toko
    </a>
    <a href="{{ route('admin.reports') }}" class="btn btn-sm btn-d8-navy rounded-pill px-3 py-2 text-d8-cream">
      <i class="bi bi-file-earmark-bar-graph me-1"></i> Laporan &amp; Shift
    </a>
  </div>
</div>

<!-- KPI Metric Cards -->
<div class="row g-3 mb-4">
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <span class="small text-muted fw-bold">OMZET HARI INI</span>
        <div class="p-2 bg-success-subtle text-success rounded-3"><i class="bi bi-cash-stack fs-5"></i></div>
      </div>
      <div class="fs-4 fw-bold text-d8-navy">{{ \App\Helpers\Format::rupiah((float) $todayRevenue) }}</div>
      <div class="small text-muted mt-1"><span class="fw-bold text-dark">{{ $todayOrdersCount }}</span> transaksi hari ini</div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <span class="small text-muted fw-bold">OMZET BULAN INI</span>
        <div class="p-2 bg-primary-subtle text-primary rounded-3"><i class="bi bi-calendar-check fs-5"></i></div>
      </div>
      <div class="fs-4 fw-bold text-d8-caramel">{{ \App\Helpers\Format::rupiah((float) $monthRevenue) }}</div>
      <div class="small text-muted mt-1"><span class="fw-bold text-dark">{{ $monthOrdersCount }}</span> transaksi bulan ini</div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <span class="small text-muted fw-bold">TOTAL PENDAPATAN</span>
        <div class="p-2 bg-warning-subtle text-warning-emphasis rounded-3"><i class="bi bi-graph-up-arrow fs-5"></i></div>
      </div>
      <div class="fs-4 fw-bold text-d8-navy">{{ \App\Helpers\Format::rupiah((float) $totalRevenueAll) }}</div>
      <div class="small text-muted mt-1"><span class="fw-bold text-dark">{{ $totalOrdersAll }}</span> total order tercatat</div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-xl-3">
    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
      <div class="d-flex justify-content-between align-items-start mb-2">
        <span class="small text-muted fw-bold">SHIFT &amp; MENU AKTIF</span>
        <div class="p-2 bg-info-subtle text-info-emphasis rounded-3"><i class="bi bi-shop fs-5"></i></div>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span>Shift Kasir Terbuka:</span>
        <span class="badge {{ $openShiftsCount > 0 ? 'bg-success' : 'bg-secondary' }}">{{ $openShiftsCount }} Shift</span>
      </div>
      <div class="d-flex justify-content-between small mb-1">
        <span>Menu Tersedia:</span>
        <span class="fw-bold text-d8-navy">{{ $activeProductsCount }} / {{ $totalProductsCount }}</span>
      </div>
      <div class="d-flex justify-content-between small">
        <span>QRIS vs Cash:</span>
        <span class="fw-semibold text-muted">{{ \App\Helpers\Format::rupiah((float) $qrisTotal) }} / {{ \App\Helpers\Format::rupiah((float) $cashTotal) }}</span>
      </div>
    </div>
  </div>
</div>

<!-- 7-Day Revenue Trend + Top Products -->
<div class="row g-4 mb-4">
  <div class="col-12 col-lg-7">
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fs-5 fw-bold text-d8-navy font-serif m-0">Tren Omzet 7 Hari Terakhir</h2>
        <span class="badge bg-light text-muted border">Transaksi Lunas</span>
      </div>
      <div class="d-flex align-items-end justify-content-between gap-2 pt-3" style="height: 210px;">
        @foreach ($dailyTrend as $day)
          @php
            $pct = round(($day['revenue'] / $maxTrendRevenue) * 100);
            $barHeight = max(8, $pct);
          @endphp
          <div class="flex-fill d-flex flex-column align-items-center h-100 justify-content-end">
            <div class="small fw-bold text-d8-caramel mb-1" style="font-size: 0.68rem;">
              {{ $day['revenue'] > 0 ? number_format($day['revenue'] / 1000, 0) . 'k' : '0' }}
            </div>
            <div class="w-100 rounded-top-3" style="max-width: 42px; height: {{ $barHeight }}%; background: {{ $day['revenue'] > 0 ? 'linear-gradient(180deg, #C3915B 0%, #13152E 100%)' : '#E5E7EB' }}; transition: height 0.4s;"></div>
            <div class="small text-muted mt-2" style="font-size: 0.72rem;">{{ $day['label'] }}</div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-5">
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fs-5 fw-bold text-d8-navy font-serif m-0">Top 5 Menu Terlaris</h2>
        <span class="badge bg-light text-muted border">Qty Terjual</span>
      </div>
      @if ($topProducts->isEmpty())
        <div class="text-center py-4 text-muted small">Belum ada data penjualan tercatat.</div>
      @else
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Menu</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Omzet</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($topProducts as $idx => $tp)
                <tr>
                  <td><span class="badge rounded-circle {{ $idx === 0 ? 'bg-warning text-dark' : 'bg-light text-dark border' }}">{{ $idx + 1 }}</span></td>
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
</div>

<!-- Recent Orders -->
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fs-5 fw-bold text-d8-navy font-serif m-0">Transaksi Terkini</h2>
    <a href="{{ route('admin.reports') }}" class="small text-decoration-none fw-bold">Lihat Semua Laporan &raquo;</a>
  </div>
  @if ($recentOrders->isEmpty())
    <div class="text-center py-4 text-muted small">Belum ada transaksi.</div>
  @else
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light">
          <tr>
            <th>Kode Order</th>
            <th>Tanggal / Jam</th>
            <th>Meja</th>
            <th>Tamu</th>
            <th>Metode</th>
            <th>Total</th>
            <th>Status Bayar</th>
            <th>Status Dapur</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($recentOrders as $ro)
            <tr>
              <td class="fw-bold text-d8-navy">{{ $ro->order_code }}</td>
              <td class="text-muted">{{ $ro->created_at ? $ro->created_at->format('d/m H:i') : '' }}</td>
              <td>{{ $ro->delivery_table }}</td>
              <td>{{ $ro->customer_name }}</td>
              <td><span class="badge bg-secondary text-uppercase">{{ $ro->payment_method }}</span></td>
              <td class="fw-bold text-d8-caramel">{{ \App\Helpers\Format::rupiah((float) $ro->total) }}</td>
              <td>
                <span class="badge {{ $ro->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                  {{ strtoupper($ro->payment_status) }}
                </span>
              </td>
              <td><span class="badge bg-light text-dark border text-uppercase">{{ $ro->order_status }}</span></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
@endsection
