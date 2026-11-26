<!-- FRAME 10 — CHECKOUT -->

<!-- Top Navigation -->
<div class="d8-sub-header">
  <a href="<?= \App\Helpers\Url::to('/cart') ?>" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">Order Checkout</h1>
  <div style="width: 24px;"></div>
</div>

<div class="p-3" style="padding-bottom: 120px !important;">

  <!-- Customer & Destination Card -->
  <div class="bg-white border rounded-3 p-3 mb-3 shadow-sm">
    <div class="d-flex align-items-center justify-content-between mb-2">
      <h3 class="fw-bold fs-6 text-d8-navy mb-0">Delivery Details</h3>
      <span class="badge bg-success-subtle text-success border border-success-subtle">Dine-in Verified</span>
    </div>
    
    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
      <span class="text-muted small">Customer Name</span>
      <span class="fw-bold text-d8-navy"><?= htmlspecialchars($customerName) ?></span>
    </div>

    <div class="d-flex justify-content-between align-items-center py-2">
      <span class="text-muted small">Table QR Destination</span>
      <span class="fw-bold text-d8-navy"><?= htmlspecialchars($table) ?></span>
    </div>
  </div>

  <!-- Item Breakdown Recap -->
  <div class="bg-white border rounded-3 p-3 mb-3 shadow-sm">
    <h3 class="fw-bold fs-6 text-d8-navy mb-3">Order Items (<?= count($items) ?>)</h3>
    
    <?php foreach ($items as $item): ?>
      <div class="d-flex justify-content-between align-items-start py-2 border-bottom">
        <div>
          <div class="fw-bold text-d8-navy">
            <?= $item['quantity'] ?>x <?= htmlspecialchars($item['name']) ?>
          </div>
          <?php if (!empty($item['options'])): ?>
            <div class="text-muted small">
              <?= implode(', ', array_values($item['options'])) ?>
            </div>
          <?php endif; ?>
          <?php if (!empty($item['notes'])): ?>
            <div class="cart-note-badge mt-1" style="font-size: 0.75rem;">
              Note: <?= htmlspecialchars($item['notes']) ?>
            </div>
          <?php endif; ?>
        </div>
        <div class="fw-bold text-d8-navy text-end">
          <?= \App\Helpers\Format::rupiah((float) $item['total_price']) ?>
        </div>
      </div>
    <?php endforeach; ?>

    <div class="d-flex justify-content-between align-items-center pt-3 fs-5 fw-bold text-d8-navy">
      <span>Total Amount</span>
      <span><?= \App\Helpers\Format::rupiah((float) $total) ?></span>
    </div>
  </div>

  <!-- Business Notice -->
  <div class="alert alert-light border small text-muted mb-4">
    <i class="bi bi-info-circle text-primary me-1"></i>
    Each order is an independent transaction. Orders are prepared immediately upon payment confirmation.
  </div>

  <!-- Confirm Order Action -->
  <a href="<?= \App\Helpers\Url::to('/payment/select') ?>" class="btn btn-d8-navy py-3 fs-6 w-100 shadow">
    CONFIRM ORDER & CHOOSE PAYMENT
  </a>

</div>
