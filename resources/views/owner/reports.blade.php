@extends('layouts.staff')

@section('content')
<div class="container-fluid py-4 px-3 px-lg-4">

  <!-- Header Title & Export -->
  <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
    <div>
      <h1 class="fs-3 fw-bold text-d8-navy font-serif m-0">Laporan Penjualan &amp; Riwayat Transaksi</h1>
      <p class="text-muted small mb-0">Filter transaksi berdasarkan rentang tanggal dan metode pembayaran.</p>
    </div>

    <!-- Export Button -->
    <a href="{{ route('owner.reports.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-sm btn-success rounded-pill px-4 py-2 shadow-sm">
      <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export ke Excel / CSV
    </a>
  </div>

  <!-- Filter Card -->
  <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
    <form action="{{ route('owner.reports') }}" method="GET" class="row g-3 align-items-end">
      
      <div class="col-12 col-md-3">
        <label class="form-label small fw-bold">Dari Tanggal:</label>
        <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
      </div>

      <div class="col-12 col-md-3">
        <label class="form-label small fw-bold">Sampai Tanggal:</label>
        <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
      </div>

      <div class="col-12 col-md-3">
        <label class="form-label small fw-bold">Metode Bayar:</label>
        <select name="payment_method" class="form-select form-select-sm">
          <option value="all" {{ $paymentMethod === 'all' ? 'selected' : '' }}>Semua Metode</option>
          <option value="qris" {{ $paymentMethod === 'qris' ? 'selected' : '' }}>QRIS Digital</option>
          <option value="cash" {{ $paymentMethod === 'cash' ? 'selected' : '' }}>Tunai / Cash</option>
        </select>
      </div>

      <div class="col-12 col-md-3">
        <button type="submit" class="btn btn-sm btn-d8-navy w-100 py-2 rounded-pill text-d8-cream fw-bold">
          <i class="bi bi-funnel-fill me-1"></i> Terapkan Filter
        </button>
      </div>

    </form>
  </div>

  <!-- Summary Statistics for Filtered Range -->
  <div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
      <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
        <div class="small text-muted fw-bold">TOTAL OMZET TERSARING</div>
        <div class="fs-4 fw-bold text-success">{{ \App\Helpers\Format::rupiah((float) $filteredTotalRevenue) }}</div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
        <div class="small text-muted fw-bold">TOTAL TRANSAKSI</div>
        <div class="fs-4 fw-bold text-d8-navy">{{ $filteredTotalOrders }} Pesanan</div>
      </div>
    </div>
    <div class="col-12 col-md-4">
      <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
        <div class="small text-muted fw-bold">TRANSAKSI LUNAS</div>
        <div class="fs-4 fw-bold text-primary">{{ $filteredPaidOrders }} Lunas</div>
      </div>
    </div>
  </div>

  <!-- Orders Table -->
  <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light">
          <tr>
            <th>Kode Order</th>
            <th>Tanggal / Jam</th>
            <th>Meja</th>
            <th>Tamu</th>
            <th>Item Pesanan</th>
            <th>Subtotal</th>
            <th>Total</th>
            <th>Metode</th>
            <th>Status Bayar</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @if ($orders->isEmpty())
            <tr>
              <td colspan="10" class="text-center py-4 text-muted">
                Tidak ada data transaksi pada rentang tanggal ini.
              </td>
            </tr>
          @else
            @foreach ($orders as $ord)
              <tr>
                <td class="fw-bold text-d8-navy">{{ $ord->order_code }}</td>
                <td class="text-muted">{{ $ord->created_at ? $ord->created_at->format('d/m/Y H:i') : '' }}</td>
                <td>{{ $ord->delivery_table }}</td>
                <td>{{ $ord->customer_name }}</td>
                <td>
                  <span class="badge bg-light text-dark border">{{ count($ord->items) }} items</span>
                </td>
                <td>{{ \App\Helpers\Format::rupiah((float) $ord->subtotal) }}</td>
                <td class="fw-bold text-d8-caramel">{{ \App\Helpers\Format::rupiah((float) $ord->total) }}</td>
                <td>
                  <span class="badge bg-secondary text-uppercase">{{ $ord->payment_method }}</span>
                </td>
                <td>
                  <span class="badge {{ $ord->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                    {{ strtoupper($ord->payment_status) }}
                  </span>
                </td>
                <td class="text-end">
                  <a href="{{ route('cashier.orders.print', $ord->id) }}" target="_blank" class="btn btn-xs btn-outline-dark rounded-pill px-3 py-1">
                    <i class="bi bi-printer me-1"></i> Struk
                  </a>
                </td>
              </tr>
            @endforeach
          @endif
        </tbody>
      </table>
    </div>

    @if ($orders->hasPages())
      <div class="p-3 border-top d-flex justify-content-center">
        {{ $orders->withQueryString()->links() }}
      </div>
    @endif
  </div>

</div>
@endsection
