<!-- FRAME 12 — PAYMENT DETAILS -->

<div class="d8-sub-header">
  <a href="<?= \App\Helpers\Url::to('/menu') ?>" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">Payment Details</h1>
  <div style="width: 24px;"></div>
</div>

<div class="p-3" style="padding-bottom: 120px !important;">

  <!-- Order & Total Card -->
  <div class="bg-white border rounded-3 p-3 mb-3 text-center shadow-sm">
    <div class="small text-muted fw-bold">ORDER CODE</div>
    <div class="fs-4 fw-bold text-d8-navy letter-spacing-1"><?= htmlspecialchars($order['order_code']) ?></div>
    <div class="fs-3 fw-bold text-d8-caramel mt-1"><?= \App\Helpers\Format::rupiah((float) $order['total']) ?></div>
    <div class="badge bg-light text-dark border mt-2">
      Table <?= htmlspecialchars($order['delivery_table']) ?> • <?= htmlspecialchars($order['customer_name']) ?>
    </div>
  </div>

  <?php if ($order['payment_method'] === 'qris'): ?>
    <!-- QRIS Detail Section -->
    <div class="bg-white border rounded-3 p-4 mb-4 text-center shadow-sm">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="fw-bold text-d8-navy">QRIS National Standard</span>
        <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i> 14:59</span>
      </div>

      <!-- QR Code Placeholder graphic -->
      <div class="p-3 bg-light rounded-3 d-inline-block border mb-3 position-relative">
        <svg width="200" height="200" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect width="200" height="200" fill="white"/>
          <!-- Mock QR matrix pattern -->
          <rect x="15" y="15" width="45" height="45" rx="4" fill="#13152E"/>
          <rect x="25" y="25" width="25" height="25" rx="2" fill="white"/>
          <rect x="30" y="30" width="15" height="15" fill="#13152E"/>
          
          <rect x="140" y="15" width="45" height="45" rx="4" fill="#13152E"/>
          <rect x="150" y="25" width="25" height="25" rx="2" fill="white"/>
          <rect x="155" y="30" width="15" height="15" fill="#13152E"/>

          <rect x="15" y="140" width="45" height="45" rx="4" fill="#13152E"/>
          <rect x="25" y="150" width="25" height="25" rx="2" fill="white"/>
          <rect x="30" y="155" width="15" height="15" fill="#13152E"/>

          <!-- Centered D8 brand icon inside QR -->
          <circle cx="100" cy="100" r="24" fill="#F9F7CD" stroke="#13152E" stroke-width="2"/>
          <text x="100" y="106" font-family="serif" font-weight="bold" font-size="16" fill="#13152E" text-anchor="middle">D8</text>

          <!-- Random QR blocks -->
          <rect x="75" y="20" width="10" height="10" fill="#13152E"/>
          <rect x="95" y="30" width="15" height="10" fill="#13152E"/>
          <rect x="115" y="20" width="10" height="15" fill="#13152E"/>
          <rect x="70" y="55" width="20" height="10" fill="#13152E"/>
          <rect x="100" y="60" width="10" height="15" fill="#13152E"/>
          <rect x="120" y="55" width="15" height="10" fill="#13152E"/>
          <rect x="20" y="75" width="15" height="10" fill="#13152E"/>
          <rect x="45" y="80" width="10" height="20" fill="#13152E"/>
          <rect x="145" y="75" width="25" height="10" fill="#13152E"/>
          <rect x="175" y="90" width="10" height="20" fill="#13152E"/>
          <rect x="70" y="140" width="15" height="10" fill="#13152E"/>
          <rect x="95" y="145" width="20" height="10" fill="#13152E"/>
          <rect x="125" y="140" width="10" height="15" fill="#13152E"/>
          <rect x="75" y="165" width="25" height="15" fill="#13152E"/>
          <rect x="110" y="170" width="15" height="15" fill="#13152E"/>
          <rect x="140" y="155" width="20" height="10" fill="#13152E"/>
          <rect x="170" y="165" width="15" height="20" fill="#13152E"/>
        </svg>
      </div>

      <div class="d-flex align-items-center justify-content-center gap-2 mb-2 text-primary fw-bold small">
        <div class="spinner-border spinner-border-sm" role="status"></div>
        <span>Waiting for payment confirmation...</span>
      </div>

      <p class="text-muted small mb-0">Open any banking or e-wallet app and scan the QR code above.</p>
    </div>

  <?php else: ?>
    <!-- Cash at Cashier Section -->
    <div class="bg-white border rounded-3 p-4 mb-4 text-center shadow-sm">
      <div style="width: 60px; height: 60px; border-radius: 50%; background: #E8F5E9; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
        <i class="bi bi-shop text-success fs-2"></i>
      </div>

      <h3 class="fw-bold fs-5 text-d8-navy mb-2">Proceed to Cashier Counter</h3>
      <p class="text-muted small mb-3">
        Show this Order Code to our cashier barista to complete your cash payment.
      </p>

      <div class="p-3 bg-light rounded-3 border mb-3">
        <div class="small text-muted">SHOW THIS CODE AT CASHIER</div>
        <div class="fs-2 fw-bold text-d8-navy tracking-wide"><?= htmlspecialchars($order['order_code']) ?></div>
      </div>

      <div class="alert alert-warning small mb-0">
        <i class="bi bi-clock-history me-1"></i> Your coffee will enter brewing as soon as the cashier confirms your payment.
      </div>
    </div>
  <?php endif; ?>

  <!-- DEMONSTRATION & TEST SIMULATOR PANEL -->
  <div class="card border-warning bg-light p-3 rounded-3 shadow-sm">
    <div class="d-flex align-items-center gap-2 mb-2 text-warning-emphasis fw-bold small">
      <i class="bi bi-sliders fs-5"></i>
      <span>Payment Demonstration Simulator (Phase 1)</span>
    </div>
    <p class="text-muted small mb-3">
      This is a clean UI simulation of payment gateway callbacks & cashier confirmations.
    </p>

    <form action="<?= \App\Helpers\Url::to('/payment/simulate/' . $order['order_code']) ?>" method="POST" class="d-flex flex-column gap-2">
      <button type="submit" name="action" value="success" class="btn btn-success btn-sm py-2 fw-bold">
        <i class="bi bi-check-circle-fill me-1"></i> <?= $order['payment_method'] === 'cash' ? 'Simulate Cashier Confirmed' : 'Simulate Payment Success' ?>
      </button>

      <?php if ($order['payment_method'] === 'qris'): ?>
        <div class="d-flex gap-2">
          <button type="submit" name="action" value="failed" class="btn btn-outline-danger btn-sm py-2 flex-fill">
            <i class="bi bi-x-circle me-1"></i> Simulate Failed
          </button>
          <button type="submit" name="action" value="expired" class="btn btn-outline-secondary btn-sm py-2 flex-fill">
            <i class="bi bi-hourglass-bottom me-1"></i> Simulate Expired
          </button>
        </div>
      <?php endif; ?>
    </form>
  </div>

</div>
