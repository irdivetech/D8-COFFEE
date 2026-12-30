@extends('layouts.admin')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
  <div>
    <h1 class="fs-3 fw-bold text-d8-navy font-serif m-0">Laporan Keuangan &amp; Audit Shift Kasir</h1>
    <p class="text-muted small mb-0">Rekap penjualan, pajak/servis terkumpul, export CSV, dan audit buka-tutup laci kasir.</p>
  </div>

  <a href="{{ route('admin.reports.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-sm btn-success rounded-pill px-4 py-2 shadow-sm">
    <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel / CSV
  </a>
</div>

<!-- Tabs -->
<ul class="nav nav-pills gap-2 mb-4">
  <li class="nav-item">
    <a class="nav-link rounded-pill px-4 {{ $tab === 'transactions' ? 'bg-d8-navy text-d8-cream fw-bold' : 'bg-white text-dark border' }}" 
       href="{{ route('admin.reports', ['tab' => 'transactions', 'start_date' => $startDate, 'end_date' => $endDate, 'payment_method' => $paymentMethod]) }}">
      <i class="bi bi-receipt me-1"></i> Riwayat Transaksi
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link rounded-pill px-4 {{ $tab === 'shifts' ? 'bg-d8-navy text-d8-cream fw-bold' : 'bg-white text-dark border' }}" 
       href="{{ route('admin.reports', ['tab' => 'shifts']) }}">
      <i class="bi bi-safe me-1"></i> Audit Shift Kasir
    </a>
  </li>
</ul>

@if ($tab === 'shifts')
  <!-- TAB 2: CASHIER SHIFT AUDIT -->
  <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light">
          <tr>
            <th>Kasir</th>
            <th>Waktu Buka</th>
            <th>Waktu Tutup</th>
            <th>Modal Awal</th>
            <th>Penjualan Tunai</th>
            <th>Penjualan QRIS</th>
            <th>Ekspektasi Kas</th>
            <th>Kas Aktual</th>
            <th>Selisih</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @if ($shifts->isEmpty())
            <tr>
              <td colspan="10" class="text-center py-5 text-muted">
                Belum ada catatan shift kasir. Shift akan tercatat saat kasir membuka &amp; menutup shift di layar POS.
              </td>
            </tr>
          @else
            @foreach ($shifts as $sh)
              <tr>
                <td class="fw-bold text-d8-navy">{{ $sh->user->name ?? 'Kasir' }}</td>
                <td class="text-muted">{{ $sh->opened_at ? $sh->opened_at->format('d/m/Y H:i') : '-' }}</td>
                <td class="text-muted">{{ $sh->closed_at ? $sh->closed_at->format('d/m/Y H:i') : '-' }}</td>
                <td>{{ \App\Helpers\Format::rupiah((float) $sh->opening_cash) }}</td>
                <td class="text-success fw-semibold">{{ \App\Helpers\Format::rupiah((float) $sh->cash_sales_total) }}</td>
                <td class="text-primary fw-semibold">{{ \App\Helpers\Format::rupiah((float) $sh->qris_sales_total) }}</td>
                <td class="fw-bold">{{ \App\Helpers\Format::rupiah((float) $sh->expected_cash) }}</td>
                <td class="fw-bold">{{ $sh->actual_cash !== null ? \App\Helpers\Format::rupiah((float) $sh->actual_cash) : '-' }}</td>
                <td>
                  @if ($sh->cash_difference !== null)
                    <span class="fw-bold {{ $sh->cash_difference < 0 ? 'text-danger' : ($sh->cash_difference > 0 ? 'text-primary' : 'text-success') }}">
                      {{ \App\Helpers\Format::rupiah((float) $sh->cash_difference) }}
                    </span>
                  @else
                    -
                  @endif
                </td>
                <td>
                  <span class="badge {{ $sh->status === 'open' ? 'bg-warning text-dark' : 'bg-success' }} text-uppercase">
                    {{ $sh->status }}
                  </span>
                </td>
              </tr>
            @endforeach
          @endif
        </tbody>
      </table>
    </div>
    @if ($shifts->hasPages())
      <div class="p-3 border-top d-flex justify-content-center">{{ $shifts->withQueryString()->links() }}</div>
    @endif
  </div>
@else
  <!-- TAB 1: TRANSACTIONS REPORT -->
  <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
    <form action="{{ route('admin.reports') }}" method="GET" class="row g-3 align-items-end">
      <input type="hidden" name="tab" value="transactions">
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

  <div class="row g-3 mb-4">
    <div class="col-12 col-md-3">
      <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
        <div class="small text-muted fw-bold">OMZET TERSARING</div>
        <div class="fs-4 fw-bold text-success">{{ \App\Helpers\Format::rupiah((float) $filteredTotalRevenue) }}</div>
      </div>
    </div>
    <div class="col-12 col-md-3">
      <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
        <div class="small text-muted fw-bold">PAJAK TERKUMPUL</div>
        <div class="fs-4 fw-bold text-d8-caramel">{{ \App\Helpers\Format::rupiah((float) $filteredTotalTax) }}</div>
      </div>
    </div>
    <div class="col-12 col-md-3">
      <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
        <div class="small text-muted fw-bold">TOTAL TRANSAKSI</div>
        <div class="fs-4 fw-bold text-d8-navy">{{ $filteredTotalOrders }} Pesanan</div>
      </div>
    </div>
    <div class="col-12 col-md-3">
      <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
        <div class="small text-muted fw-bold">TRANSAKSI LUNAS</div>
        <div class="fs-4 fw-bold text-primary">{{ $filteredPaidOrders }} Lunas</div>
      </div>
    </div>
  </div>

  <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light">
          <tr>
            <th>Kode Order</th>
            <th>Tanggal / Jam</th>
            <th>Meja</th>
            <th>Tamu</th>
            <th>Subtotal</th>
            <th>Pajak/Servis</th>
            <th>Total</th>
            <th>Metode</th>
            <th>Status</th>
            <th class="text-end">Struk</th>
          </tr>
        </thead>
        <tbody>
          @if ($orders->isEmpty())
            <tr>
              <td colspan="10" class="text-center py-4 text-muted">Tidak ada data transaksi pada rentang tanggal ini.</td>
            </tr>
          @else
            @foreach ($orders as $ord)
              <tr>
                <td class="fw-bold text-d8-navy">{{ $ord->order_code }}</td>
                <td class="text-muted">{{ $ord->created_at ? $ord->created_at->format('d/m/Y H:i') : '' }}</td>
                <td>{{ $ord->delivery_table }}</td>
                <td>{{ $ord->customer_name }}</td>
                <td>{{ \App\Helpers\Format::rupiah((float) $ord->subtotal) }}</td>
                <td class="text-muted">{{ \App\Helpers\Format::rupiah((float) ($ord->tax_amount + $ord->service_amount)) }}</td>
                <td class="fw-bold text-d8-caramel">{{ \App\Helpers\Format::rupiah((float) $ord->total) }}</td>
                <td><span class="badge bg-secondary text-uppercase">{{ $ord->payment_method }}</span></td>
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
      <div class="p-3 border-top d-flex justify-content-center">{{ $orders->withQueryString()->links() }}</div>
    @endif
  </div>
@endif
@endsection
