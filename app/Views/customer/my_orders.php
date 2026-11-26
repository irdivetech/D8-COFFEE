<!-- MY ORDERS — GUEST ORDER LOOKUP -->

<div class="d8-sub-header">
  <a href="<?= \App\Helpers\Url::to('/home') ?>" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">My Orders</h1>
  <div style="width: 24px;"></div>
</div>

<div class="p-3" style="padding-bottom: 120px !important;">

  <!-- Search by Order Code Form -->
  <div class="bg-white border rounded-3 p-3 mb-4 shadow-sm">
    <label class="d8-form-label mb-2" for="searchOrderInput">
      <i class="bi bi-search me-1"></i> Look Up Order Code
    </label>
    <form action="<?= \App\Helpers\Url::to('/my-orders') ?>" method="GET" class="d-flex gap-2">
      <input type="text" name="code" id="searchOrderInput" class="form-control rounded-pill px-3" placeholder="e.g. D8-261126-A1B2" value="<?= htmlspecialchars($searchCode ?? '') ?>" style="text-transform: uppercase;">
      <button type="submit" class="btn btn-d8-navy rounded-pill px-4">Find</button>
    </form>
  </div>

  <!-- Search Result if Searched -->
  <?php if (!empty($searchCode)): ?>
    <h3 class="fw-bold fs-6 text-d8-navy mb-2">Search Result</h3>
    <?php if ($searchedOrder): ?>
      <div class="bg-white border rounded-3 p-3 mb-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="fw-bold text-d8-navy"><?= htmlspecialchars($searchedOrder['order_code']) ?></span>
          <span class="badge bg-primary text-uppercase"><?= htmlspecialchars($searchedOrder['order_status']) ?></span>
        </div>
        <div class="small text-muted mb-2">
          Table: <?= htmlspecialchars($searchedOrder['delivery_table']) ?> • Customer: <?= htmlspecialchars($searchedOrder['customer_name']) ?>
        </div>
        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
          <span class="fw-bold text-d8-navy"><?= \App\Helpers\Format::rupiah((float) $searchedOrder['total']) ?></span>
          <a href="<?= \App\Helpers\Url::to('/order/track/' . $searchedOrder['order_code']) ?>" class="btn btn-sm btn-d8-navy rounded-pill px-3">
            Track Order &raquo;
          </a>
        </div>
      </div>
    <?php else: ?>
      <div class="alert alert-warning small mb-4">
        No order found with code "<?= htmlspecialchars($searchCode) ?>".
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <!-- Current Session Guest Orders List -->
  <h3 class="fw-bold fs-6 text-d8-navy mb-3">Your Recent Orders</h3>

  <?php if (empty($orders)): ?>
    <div class="text-center py-5">
      <i class="bi bi-clock-history text-muted" style="font-size: 3rem;"></i>
      <p class="text-muted mt-3 small">You have no active guest orders yet.</p>
      <a href="<?= \App\Helpers\Url::to('/menu') ?>" class="btn btn-d8-cream text-d8-navy fw-bold rounded-pill px-4">
        START AN ORDER
      </a>
    </div>
  <?php else: ?>
    <div class="d-flex flex-column gap-3">
      <?php foreach ($orders as $ord): ?>
        <div class="bg-white border rounded-3 p-3 shadow-sm">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-bold text-d8-navy fs-6"><?= htmlspecialchars($ord['order_code']) ?></span>
            <span class="badge bg-dark-subtle text-dark text-uppercase"><?= htmlspecialchars($ord['order_status']) ?></span>
          </div>

          <div class="small text-muted mb-2">
            Table <?= htmlspecialchars($ord['delivery_table']) ?> • <?= date('d M Y, H:i', strtotime($ord['created_at'])) ?>
          </div>

          <div class="d-flex justify-content-between align-items-center pt-2 border-top">
            <span class="fw-bold text-d8-navy"><?= \App\Helpers\Format::rupiah((float) $ord['total']) ?></span>
            <a href="<?= \App\Helpers\Url::to('/order/track/' . $ord['order_code']) ?>" class="btn btn-sm btn-d8-navy rounded-pill px-3">
              Track Order &raquo;
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>
