<!-- FRAME 11 — PAYMENT SELECTION -->

<div class="d8-sub-header">
  <a href="<?= \App\Helpers\Url::to('/checkout') ?>" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">Select Payment</h1>
  <div style="width: 24px;"></div>
</div>

<div class="p-3" style="padding-bottom: 120px !important;">

  <!-- Amount Due Card -->
  <div class="bg-d8-navy text-white rounded-3 p-3 mb-4 shadow">
    <div class="small text-white-50">TOTAL PAYMENT DUE</div>
    <div class="fs-3 fw-bold text-d8-cream"><?= \App\Helpers\Format::rupiah((float) $total) ?></div>
    <div class="small text-white-50 mt-1">Table: <?= htmlspecialchars($table) ?> • <?= htmlspecialchars($customerName) ?></div>
  </div>

  <form action="<?= \App\Helpers\Url::to('/payment/proceed') ?>" method="POST" id="paymentMethodForm">
    <h3 class="fw-bold fs-6 text-d8-navy mb-3">Choose Payment Method</h3>

    <!-- QRIS Option -->
    <label class="card mb-3 p-3 border-2 border-primary rounded-3 cursor-pointer shadow-sm d-flex flex-row align-items-center gap-3">
      <input type="radio" name="payment_method" value="qris" checked class="form-check-input mt-0 fs-5">
      <div style="width: 48px; height: 48px; background: #FFF3E0; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
        <i class="bi bi-qr-code text-warning-emphasis fs-3"></i>
      </div>
      <div class="flex-grow-1">
        <div class="d-flex align-items-center justify-content-between">
          <span class="fw-bold text-d8-navy">QRIS Digital Payment</span>
          <span class="badge bg-success">Instant</span>
        </div>
        <div class="small text-muted">BCA, Mandiri, GoPay, OVO, Dana, ShopeePay</div>
      </div>
    </label>

    <!-- Cash at Cashier Option -->
    <label class="card mb-4 p-3 border rounded-3 cursor-pointer shadow-sm d-flex flex-row align-items-center gap-3">
      <input type="radio" name="payment_method" value="cash" class="form-check-input mt-0 fs-5">
      <div style="width: 48px; height: 48px; background: #E8F5E9; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
        <i class="bi bi-cash-stack text-success fs-3"></i>
      </div>
      <div class="flex-grow-1">
        <div class="d-flex align-items-center justify-content-between">
          <span class="fw-bold text-d8-navy">Cash at Cashier</span>
          <span class="badge bg-secondary">Counter</span>
        </div>
        <div class="small text-muted">Pay with cash directly at the bar counter</div>
      </div>
    </label>

    <button type="submit" class="btn btn-d8-navy py-3 fs-6 w-100 shadow">
      PROCEED TO PAYMENT
    </button>
  </form>

</div>
