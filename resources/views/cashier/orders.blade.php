@extends('layouts.staff')

@section('content')
<div class="container-fluid py-4 px-3 px-lg-4">

  <!-- Header Title & Counts -->
  <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
    <div>
      <h1 class="fs-3 fw-bold text-d8-navy font-serif m-0">Live Orders &amp; Kitchen Display (KDS)</h1>
      <p class="text-muted small mb-0">Monitor pesanan masuk real-time dari self-order tamu QR meja.</p>
    </div>

    <!-- Quick Refresh Button -->
    <a href="{{ url()->current() }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-2">
      <i class="bi bi-arrow-clockwise me-1"></i> Refresh Pesanan
    </a>
  </div>

  <!-- Status Filter Tabs -->
  <div class="d-flex align-items-center gap-2 overflow-x-auto pb-2 mb-4">
    <a href="{{ route('cashier.orders', ['status' => 'all']) }}" 
       class="btn btn-sm {{ $currentStatus === 'all' ? 'btn-d8-navy text-d8-cream' : 'btn-white border' }} rounded-pill px-3 py-2 fw-semibold">
      Semua ({{ $counts['all'] }})
    </a>

    <a href="{{ route('cashier.orders', ['status' => 'unpaid_cash']) }}" 
       class="btn btn-sm {{ $currentStatus === 'unpaid_cash' ? 'btn-warning text-dark' : 'btn-white border text-warning-emphasis' }} rounded-pill px-3 py-2 fw-bold position-relative">
      <i class="bi bi-exclamation-triangle-fill me-1"></i> Perlu Bayar Kasir
      @if ($counts['unpaid_cash'] > 0)
        <span class="badge bg-danger rounded-pill ms-1">{{ $counts['unpaid_cash'] }}</span>
      @endif
    </a>

    <a href="{{ route('cashier.orders', ['status' => 'confirmed']) }}" 
       class="btn btn-sm {{ $currentStatus === 'confirmed' ? 'btn-d8-navy text-d8-cream' : 'btn-white border' }} rounded-pill px-3 py-2 fw-semibold">
      Menunggu Antrean ({{ $counts['confirmed'] }})
    </a>

    <a href="{{ route('cashier.orders', ['status' => 'preparing']) }}" 
       class="btn btn-sm {{ $currentStatus === 'preparing' ? 'btn-d8-navy text-d8-cream' : 'btn-white border' }} rounded-pill px-3 py-2 fw-semibold">
      Sedang Dibuat ({{ $counts['preparing'] }})
    </a>

    <a href="{{ route('cashier.orders', ['status' => 'ready']) }}" 
       class="btn btn-sm {{ $currentStatus === 'ready' ? 'btn-d8-navy text-d8-cream' : 'btn-white border' }} rounded-pill px-3 py-2 fw-semibold">
      Siap Saji ({{ $counts['ready'] }})
    </a>

    <a href="{{ route('cashier.orders', ['status' => 'delivering']) }}" 
       class="btn btn-sm {{ $currentStatus === 'delivering' ? 'btn-d8-navy text-d8-cream' : 'btn-white border' }} rounded-pill px-3 py-2 fw-semibold">
      Sedang Diantar ({{ $counts['delivering'] ?? 0 }})
    </a>

    <a href="{{ route('cashier.orders', ['status' => 'completed']) }}" 
       class="btn btn-sm {{ $currentStatus === 'completed' ? 'btn-d8-navy text-d8-cream' : 'btn-white border' }} rounded-pill px-3 py-2 fw-semibold">
      Selesai ({{ $counts['completed'] }})
    </a>
  </div>

  <!-- Orders Grid -->
  @if ($orders->isEmpty())
    <div class="card border-0 bg-white p-5 rounded-4 text-center shadow-sm">
      <i class="bi bi-inbox fs-1 text-muted opacity-50"></i>
      <div class="fw-bold text-d8-navy fs-5 mt-2">Tidak Ada Pesanan</div>
      <p class="text-muted small">Tidak ada transaksi yang cocok dengan filter status ini.</p>
    </div>
  @else
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
      @foreach ($orders as $ord)
        @php
          $isUnpaidCash = ($ord->payment_method === 'cash' && $ord->payment_status === 'pending');
          $statusColors = [
            'confirmed' => 'bg-secondary',
            'preparing' => 'bg-warning text-dark',
            'ready' => 'bg-info text-dark',
            'delivering' => 'bg-primary',
            'completed' => 'bg-success'
          ];
        @endphp

        <div class="col">
          <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden {{ $isUnpaidCash ? 'border-2 border-warning' : '' }}">
            
            <!-- Card Header -->
            <div class="p-3 {{ $isUnpaidCash ? 'bg-warning-subtle text-dark' : 'bg-light' }} border-bottom d-flex justify-content-between align-items-center">
              <div>
                <span class="fw-bold fs-6 text-d8-navy">{{ $ord->order_code }}</span>
                <div class="small text-muted" style="font-size: 0.75rem;">
                  {{ $ord->created_at ? $ord->created_at->diffForHumans() : 'Just now' }}
                </div>
              </div>
              
              <div class="text-end">
                <span class="badge bg-d8-navy text-d8-cream px-2 py-1">
                  Table {{ $ord->delivery_table }}
                </span>
                <div class="small fw-semibold mt-1">{{ $ord->customer_name }}</div>
              </div>
            </div>

            <!-- Card Body: Ordered Items -->
            <div class="card-body p-3">
              <!-- Payment Status Badge -->
              <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                <span class="small text-muted">Status Bayar:</span>
                @if ($isUnpaidCash)
                  <span class="badge bg-danger text-white px-2 py-1 pulse">
                    <i class="bi bi-exclamation-circle-fill me-1"></i> BELUM BAYAR (CASH KASIR)
                  </span>
                @else
                  <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                    <i class="bi bi-check-circle-fill me-1"></i> LUNAS ({{ strtoupper($ord->payment_method) }})
                  </span>
                @endif
              </div>

              <!-- Item List -->
              <div class="mb-3" style="max-height: 180px; overflow-y: auto;">
                @foreach ($ord->items as $item)
                  <div class="py-1 border-bottom-dashed">
                    <div class="d-flex justify-content-between small fw-bold text-d8-navy">
                      <span>{{ $item->quantity }}x {{ $item->name }}</span>
                      <span>{{ \App\Helpers\Format::rupiah((float) $item->total_price) }}</span>
                    </div>
                    @if (!empty($item->options))
                      <div class="text-muted" style="font-size: 0.72rem;">
                        {{ implode(', ', array_values($item->options)) }}
                      </div>
                    @endif
                    @if (!empty($item->notes))
                      <div class="badge bg-light text-muted border" style="font-size: 0.7rem; font-weight: normal;">
                        Note: {{ $item->notes }}
                      </div>
                    @endif
                  </div>
                @endforeach
              </div>

              <!-- Total Bill -->
              <div class="d-flex justify-content-between fw-bold text-d8-navy pt-2 border-top">
                <span>Total Pesanan</span>
                <span class="text-d8-caramel fs-5">{{ \App\Helpers\Format::rupiah((float) $ord->total) }}</span>
              </div>
            </div>

            <!-- Card Footer: Actions -->
            <div class="card-footer bg-white p-3 border-top">
              
              <!-- If Unpaid Cash: Confirm Payment Modal Trigger -->
              @if ($isUnpaidCash)
                <button type="button" class="btn btn-warning w-100 py-2 fw-bold mb-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#confirmPayModal{{ $ord->id }}">
                  <i class="bi bi-cash-coin me-1"></i> TERIMA BAYAR TUNAI ({{ \App\Helpers\Format::rupiah((float) $ord->total) }})
                </button>

                <!-- Modal Confirm Cash -->
                <div class="modal fade" id="confirmPayModal{{ $ord->id }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <form action="{{ route('cashier.orders.confirm-payment', $ord->id) }}" method="POST" class="modal-content rounded-4 border-0 shadow">
                      @csrf
                      <div class="modal-header bg-d8-navy text-white">
                        <h5 class="modal-title font-serif fs-6">Konfirmasi Pembayaran Tunai</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body p-4">
                        <div class="bg-light p-3 rounded-3 mb-3 text-center border">
                          <span class="small text-muted fw-bold">TOTAL TAGIHAN</span>
                          <div class="fs-2 fw-bold text-d8-caramel">{{ \App\Helpers\Format::rupiah((float) $ord->total) }}</div>
                          <span class="badge bg-dark">Order: {{ $ord->order_code }} • Table: {{ $ord->delivery_table }}</span>
                        </div>

                        <div class="mb-3">
                          <label class="form-label small fw-bold">Nominal Uang Tunai Diterima (Rp):</label>
                          <input type="number" name="cash_received" class="form-control form-control-lg fw-bold fs-5 text-center" 
                                 value="{{ (float) $ord->total }}" min="{{ (float) $ord->total }}" required>
                        </div>
                      </div>
                      <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">
                          <i class="bi bi-check-circle me-1"></i> Konfirmasi Lunas &amp; Cetak
                        </button>
                      </div>
                    </form>
                  </div>
                </div>
              @endif

              <!-- Kitchen Progression Buttons (5 stages matching Customer Tracking) -->
              <div class="d-flex gap-2">
                @if ($ord->payment_status !== 'paid')
                  <span class="btn btn-sm btn-light border w-100 py-2 text-muted disabled">
                    <i class="bi bi-lock-fill me-1"></i> Menunggu Pembayaran
                  </span>
                @elseif ($ord->order_status === 'confirmed')
                  <form action="{{ route('cashier.orders.update-status', $ord->id) }}" method="POST" class="flex-grow-1">
                    @csrf
                    <input type="hidden" name="order_status" value="preparing">
                    <button type="submit" class="btn btn-sm btn-outline-warning w-100 py-2 fw-bold text-dark">
                      <i class="bi bi-fire me-1"></i> Mulai Buat
                    </button>
                  </form>
                @elseif ($ord->order_status === 'preparing')
                  <form action="{{ route('cashier.orders.update-status', $ord->id) }}" method="POST" class="flex-grow-1">
                    @csrf
                    <input type="hidden" name="order_status" value="ready">
                    <button type="submit" class="btn btn-sm btn-outline-info w-100 py-2 fw-bold text-dark">
                      <i class="bi bi-bell-fill me-1"></i> Siap Saji
                    </button>
                  </form>
                @elseif ($ord->order_status === 'ready')
                  <form action="{{ route('cashier.orders.update-status', $ord->id) }}" method="POST" class="flex-grow-1">
                    @csrf
                    <input type="hidden" name="order_status" value="delivering">
                    <button type="submit" class="btn btn-sm btn-outline-primary w-100 py-2 fw-bold">
                      <i class="bi bi-person-walking me-1"></i> Antar ke Meja
                    </button>
                  </form>
                @elseif ($ord->order_status === 'delivering')
                  <form action="{{ route('cashier.orders.update-status', $ord->id) }}" method="POST" class="flex-grow-1">
                    @csrf
                    <input type="hidden" name="order_status" value="completed">
                    <button type="submit" class="btn btn-sm btn-success w-100 py-2 fw-bold">
                      <i class="bi bi-check-all me-1"></i> Selesaikan
                    </button>
                  </form>
                @else
                  <span class="btn btn-sm btn-light border w-100 py-2 text-muted disabled">
                    <i class="bi bi-check-circle-fill text-success me-1"></i> Order Selesai
                  </span>
                @endif

                <a href="{{ route('cashier.orders.print', $ord->id) }}" target="_blank" class="btn btn-sm btn-outline-dark px-3 py-2" title="Cetak Struk">
                  <i class="bi bi-printer"></i>
                </a>
              </div>

            </div>

          </div>
        </div>
      @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
      {{ $orders->withQueryString()->links() }}
    </div>
  @endif

</div>

@push('scripts')
<script>
  // Auto-refresh KDS every 10s when no payment modal is open
  setInterval(() => {
    const openModal = document.querySelector('.modal.show');
    if (!openModal) {
      window.location.reload();
    }
  }, 10000);
</script>
@endpush
@endsection
