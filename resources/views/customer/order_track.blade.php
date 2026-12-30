@extends('layouts.main')

@section('content')
<!-- FRAME 14 — ORDER TRACKING -->

@include('components.desktop_header', [
    'table' => $order['delivery_table'],
    'customerName' => $order['customer_name']
])

<div class="d8-sub-header d-flex d-lg-none">
  <a href="{{ route('menu') }}" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">Order Tracking</h1>
  <a href="{{ route('my-orders') }}" class="text-d8-navy text-decoration-none fs-5" title="All My Orders">
    <i class="bi bi-receipt"></i>
  </a>
</div>

<div class="container-lg py-lg-4 px-3 px-lg-4" style="padding-bottom: 120px !important;">

  <div class="d-none d-lg-flex align-items-center gap-2 mb-4 text-muted small">
    <a href="{{ route('menu') }}" class="text-muted text-decoration-none"><i class="bi bi-chevron-left me-1"></i> Back to Menu</a>
    <span>/</span>
    <span class="fw-bold text-d8-navy">Track Order {{ $order['order_code'] }}</span>
  </div>

  @if (request()->has('table_changed'))
    <div class="alert alert-success alert-dismissible fade show small mb-3" role="alert">
      <i class="bi bi-check-circle-fill me-1"></i> Delivery table successfully updated to <strong>{{ $order['delivery_table'] }}</strong>!
      <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="row g-4">
    
    <!-- Left Column: Order Details & Preparation Timeline -->
    <div class="col-12 col-lg-7">
      
      <!-- Order Info Card -->
      <div class="bg-white border rounded-4 p-4 mb-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div>
            <span class="small text-muted fw-bold">ORDER CODE</span>
            <div class="fs-4 fw-bold text-d8-navy">{{ $order['order_code'] }}</div>
          </div>
          <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fs-6">
            <i class="bi bi-patch-check-fill me-1"></i> {{ strtoupper($order['payment_status'] ?? 'PAID') }}
          </span>
        </div>

        <div class="d-flex justify-content-between align-items-center py-3 border-top border-bottom my-2">
          <div>
            <div class="small text-muted">Customer Name</div>
            <div class="fw-bold text-d8-navy fs-6">{{ $order['customer_name'] }}</div>
          </div>
          <div class="text-end">
            <div class="small text-muted">Delivery Table</div>
            <div class="fw-bold text-d8-navy fs-6 text-d8-caramel">{{ $order['delivery_table'] }}</div>
          </div>
        </div>

        <div class="text-end pt-2">
          <a href="{{ route('order.change-table', ['code' => $order['order_code']]) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-2">
            <i class="bi bi-geo-alt me-1"></i> Change Table
          </a>
        </div>
      </div>

      <!-- Preparation Timeline Card -->
      <div class="timeline-track-card rounded-4 p-4 mb-4 shadow-sm">
        <h3 class="fw-bold fs-5 text-d8-navy font-serif mb-4">Kitchen Preparation Timeline</h3>

        @php
          $stages = [
            'confirmed' => ['title' => 'Order Confirmed', 'desc' => 'Your order is verified and in queue.'],
            'preparing' => ['title' => 'Brewing & Preparing', 'desc' => 'Our baristas are crafting your order.'],
            'ready' => ['title' => 'Ready for Serving', 'desc' => 'Freshly brewed and packed for delivery.'],
            'delivering' => ['title' => 'Delivering to Table', 'desc' => 'Runner is bringing items to your table.'],
            'completed' => ['title' => 'Order Completed', 'desc' => 'Enjoy your specialty coffee!']
          ];
          $currentStatus = $order['order_status'] ?? 'confirmed';
          $stageKeys = array_keys($stages);
          $currentIdx = array_search($currentStatus, $stageKeys);
          if ($currentIdx === false) $currentIdx = 0;
        @endphp

        <div class="timeline-stepper">
          @foreach ($stages as $key => $info)
            @php
              $idx = array_search($key, $stageKeys);
              $isCompleted = ($idx < $currentIdx);
              $isActive = ($idx === $currentIdx);
              $stepClass = $isCompleted ? 'completed' : ($isActive ? 'active' : '');
            @endphp
            <div class="timeline-step-item {{ $stepClass }}">
              <div class="timeline-step-dot">
                @if ($isCompleted)
                  <i class="bi bi-check"></i>
                @elseif ($isActive)
                  <i class="bi bi-clock-fill" style="font-size: 0.6rem;"></i>
                @else
                  {{ $idx + 1 }}
                @endif
              </div>
              <div class="timeline-step-title fw-bold">{{ $info['title'] }}</div>
              <div class="timeline-step-desc">{{ $info['desc'] }}</div>
            </div>
          @endforeach
        </div>
      </div>

    </div>

    <!-- Right Column: Ordered Items List & Progression Simulator -->
    <div class="col-12 col-lg-5">
      
      <div class="bg-white border rounded-4 p-4 mb-4 shadow-sm" style="position: sticky; top: 96px;">
        <h3 class="fw-bold fs-5 text-d8-navy font-serif mb-3">Ordered Items</h3>
        
        <div style="max-height: 320px; overflow-y: auto;">
          @foreach ($order['items'] as $item)
            <div class="py-2 border-bottom">
              <div class="d-flex justify-content-between fw-bold text-d8-navy">
                <span>{{ $item['quantity'] }}x {{ $item['name'] }}</span>
                <span>{{ \App\Helpers\Format::rupiah((float) $item['total_price']) }}</span>
              </div>
              @if (!empty($item['options']))
                <div class="small text-muted">{{ implode(', ', array_values($item['options'])) }}</div>
              @endif
              @if (!empty($item['notes']))
                <div class="cart-note-badge mt-1" style="font-size: 0.75rem;">
                  Note: {{ $item['notes'] }}
                </div>
              @endif
            </div>
          @endforeach
        </div>

        <div class="d-flex justify-content-between pt-3 fw-bold text-d8-navy fs-5 border-top mt-3">
          <span>Total Paid</span>
          <span class="text-d8-caramel">{{ \App\Helpers\Format::rupiah((float) $order['total']) }}</span>
        </div>

        <!-- Simulator Tool Card -->
        <div class="card border-info bg-light p-3 rounded-3 shadow-sm mt-4 mb-3">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <div class="fw-bold text-info-emphasis small"><i class="bi bi-arrow-right-circle me-1"></i> Kitchen Simulator</div>
              <div class="small text-muted" style="font-size: 0.75rem;">Advance timeline to test flow.</div>
            </div>
            <form action="{{ route('order.advance', ['code' => $order['order_code']]) }}" method="POST" class="m-0">
              @csrf
              <button type="submit" class="btn btn-sm btn-info text-dark fw-bold px-3">
                Next Stage &raquo;
              </button>
            </form>
          </div>
        </div>

        <div class="text-center mt-3">
          <a href="{{ route('menu') }}" class="btn btn-outline-dark rounded-pill py-2 w-100">
            Order More Items
          </a>
        </div>

      </div>

    </div>

  </div>

</div>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const statusUrl = @json(route('order.status', ['code' => $order['order_code']]));
    const completedUrl = @json(route('order.completed', ['code' => $order['order_code']]));
    let lastOrderStatus = @json($order['order_status'] ?? 'confirmed');
    let lastPaymentStatus = @json($order['payment_status'] ?? 'pending');
    let lastTable = @json($order['delivery_table']);

    setInterval(() => {
      fetch(statusUrl, { headers: { 'Accept': 'application/json' } })
        .then(res => res.ok ? res.json() : null)
        .then(data => {
          if (!data || !data.found) return;
          if (data.order_status === 'completed') {
            window.location.href = completedUrl;
            return;
          }
          if (
            data.order_status !== lastOrderStatus ||
            data.payment_status !== lastPaymentStatus ||
            data.delivery_table !== lastTable
          ) {
            window.location.reload();
          }
        })
        .catch(() => {});
    }, 4000);
  });
</script>
@endpush
@endsection
