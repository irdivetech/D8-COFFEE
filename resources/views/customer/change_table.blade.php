@extends('layouts.main')

@section('content')
<!-- FRAME 15 — CHANGE TABLE -->

<div class="d8-sub-header">
  <a href="{{ route('order.track', ['code' => $order['order_code']]) }}" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">Change Destination Table</h1>
  <div style="width: 24px;"></div>
</div>

<div class="p-3" style="padding-bottom: 120px !important;">

  <div class="alert alert-light border shadow-sm small text-muted mb-3">
    <i class="bi bi-info-circle text-primary me-1"></i>
    Changing the table updates <strong>only this order ({{ $order['order_code'] }})</strong>. Other guest orders will remain unaffected.
  </div>

  <div class="bg-white border rounded-3 p-3 mb-4 shadow-sm">
    <div class="row align-items-center text-center">
      <div class="col-5">
        <div class="small text-muted fw-bold">PREVIOUS TABLE</div>
        <div class="fs-6 fw-bold text-danger">{{ $order['delivery_table'] }}</div>
      </div>
      <div class="col-2">
        <i class="bi bi-arrow-right fs-4 text-muted"></i>
      </div>
      <div class="col-5">
        <div class="small text-muted fw-bold">NEW TABLE</div>
        <div class="fs-6 fw-bold text-success" id="newTableDisplayPreview">Select Below</div>
      </div>
    </div>
  </div>

  <form action="{{ route('order.update-table', ['code' => $order['order_code']]) }}" method="POST" id="changeTableForm">
    @csrf
    <h3 class="fw-bold fs-6 text-d8-navy mb-2">Select Your Destination Table QR</h3>
    <p class="text-muted small mb-3">Choose the new table you have moved to:</p>

    <div class="row g-2 mb-4">
      @php
        $dbTables = \App\Models\DiningTable::where('is_active', true)->pluck('table_code')->toArray();
        $tableOptions = !empty($dbTables) ? $dbTables : [
          'LT1 OUTDOOR/001', 'LT1 OUTDOOR/002', 'LT1 OUTDOOR/003', 'LT1 OUTDOOR/005',
          'LT2 INDOOR/010', 'LT2 INDOOR/011', 'LT2 INDOOR/012', 'LT2 INDOOR/015'
        ];
      @endphp
      @foreach ($tableOptions as $t)
        @php
          $isCurrent = ($order['delivery_table'] === $t);
        @endphp
        <div class="col-6">
          <label class="btn btn-outline-dark w-100 py-3 text-start d-flex align-items-center justify-content-between rounded-3 {{ $isCurrent ? 'disabled opacity-50' : '' }}">
            <span class="fw-bold small">{{ $t }}</span>
            <input type="radio" name="new_table" value="{{ $t }}" class="form-check-input new-table-radio" {{ $isCurrent ? 'disabled' : '' }}>
          </label>
        </div>
      @endforeach
    </div>

    <div class="text-center mb-4">
      <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" onclick="simulateQRScan()">
        <i class="bi bi-qr-code-scan me-1"></i> Scan Table QR with Camera
      </button>
    </div>

    <button type="submit" class="btn btn-d8-navy py-3 fs-6 w-100 shadow" id="btnConfirmTableChange">
      CONFIRM TABLE CHANGE
    </button>
  </form>

</div>

@push('scripts')
<script>
  document.querySelectorAll('.new-table-radio').forEach(radio => {
    radio.addEventListener('change', (e) => {
      document.getElementById('newTableDisplayPreview').textContent = e.target.value;
    });
  });

  function simulateQRScan() {
    const randomTables = ['LT2 INDOOR/012', 'LT1 OUTDOOR/005', 'LT2 INDOOR/010'];
    const chosen = randomTables[Math.floor(Math.random() * randomTables.length)];
    const targetRadio = document.querySelector(`input[name="new_table"][value="${chosen}"]`);
    if (targetRadio) {
      targetRadio.checked = true;
      document.getElementById('newTableDisplayPreview').textContent = chosen;
      alert(`Scanned Table QR: ${chosen}`);
    }
  }
</script>
@endpush
@endsection
