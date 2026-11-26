<!-- FRAME 13 — PAYMENT RESULT -->

<div class="d8-sub-header">
  <div style="width: 24px;"></div>
  <h1 class="d8-sub-title">Payment Status</h1>
  <div style="width: 24px;"></div>
</div>

<div class="p-3 text-center" style="padding-bottom: 120px !important;">

  <?php if ($status === 'success' || ($order['payment_status'] ?? '') === 'paid'): ?>
    <!-- SUCCESS STATE -->
    <div class="py-4">
      <div class="mb-3 text-success" style="font-size: 4rem;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <h2 class="fw-bold text-d8-navy fs-3 mb-1">Payment Successful!</h2>
      <p class="text-muted small mb-4">Your order has been confirmed and forwarded to our baristas.</p>

      <!-- Receipt Card -->
      <div class="bg-white border rounded-3 p-3 text-start shadow-sm mb-4">
        <div class="d-flex justify-content-between py-2 border-bottom">
          <span class="text-muted small">Order Code</span>
          <span class="fw-bold text-d8-navy"><?= htmlspecialchars($order['order_code']) ?></span>
        </div>
        <div class="d-flex justify-content-between py-2 border-bottom">
          <span class="text-muted small">Table Destination</span>
          <span class="fw-bold text-d8-navy"><?= htmlspecialchars($order['delivery_table']) ?></span>
        </div>
        <div class="d-flex justify-content-between py-2 border-bottom">
          <span class="text-muted small">Customer</span>
          <span class="fw-bold text-d8-navy"><?= htmlspecialchars($order['customer_name']) ?></span>
        </div>
        <div class="d-flex justify-content-between py-2">
          <span class="text-muted small">Total Paid</span>
          <span class="fw-bold text-success fs-5"><?= \App\Helpers\Format::rupiah((float) $order['total']) ?></span>
        </div>
      </div>

      <a href="<?= \App\Helpers\Url::to('/order/track/' . $order['order_code']) ?>" class="btn btn-d8-navy py-3 fs-6 w-100 shadow mb-2">
        <i class="bi bi-radar me-1"></i> TRACK YOUR ORDER
      </a>
      <a href="<?= \App\Helpers\Url::to('/menu') ?>" class="btn btn-outline-dark rounded-pill py-2 w-100">
        Back to Menu
      </a>
    </div>

  <?php elseif ($status === 'failed'): ?>
    <!-- FAILED STATE -->
    <div class="py-4">
      <div class="mb-3 text-danger" style="font-size: 4rem;">
        <i class="bi bi-x-circle-fill"></i>
      </div>
      <h2 class="fw-bold text-d8-navy fs-3 mb-1">Payment Failed</h2>
      <p class="text-muted small mb-4">The payment transaction was cancelled or declined by your provider.</p>

      <a href="<?= \App\Helpers\Url::to('/payment/detail/' . $order['order_code']) ?>" class="btn btn-d8-navy py-3 fs-6 w-100 shadow mb-2">
        TRY PAYMENT AGAIN
      </a>
      <a href="<?= \App\Helpers\Url::to('/payment/select') ?>" class="btn btn-outline-dark rounded-pill py-2 w-100">
        Change Payment Method
      </a>
    </div>

  <?php else: ?>
    <!-- EXPIRED STATE -->
    <div class="py-4">
      <div class="mb-3 text-warning" style="font-size: 4rem;">
        <i class="bi bi-hourglass-bottom"></i>
      </div>
      <h2 class="fw-bold text-d8-navy fs-3 mb-1">Payment Session Expired</h2>
      <p class="text-muted small mb-4">The QRIS code reached its time limit. Please generate a new order.</p>

      <a href="<?= \App\Helpers\Url::to('/menu') ?>" class="btn btn-d8-navy py-3 fs-6 w-100 shadow">
        RESTART ORDER
      </a>
    </div>
  <?php endif; ?>

</div>
