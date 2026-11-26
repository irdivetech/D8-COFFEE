<!-- FRAME 14 — ORDER TRACKING -->

<div class="d8-sub-header">
  <a href="<?= \App\Helpers\Url::to('/menu') ?>" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">Order Tracking</h1>
  <a href="<?= \App\Helpers\Url::to('/my-orders') ?>" class="text-d8-navy text-decoration-none fs-5" title="All My Orders">
    <i class="bi bi-receipt"></i>
  </a>
</div>

<div class="p-3" style="padding-bottom: 120px !important;">

  <?php if (isset($_GET['table_changed'])): ?>
    <div class="alert alert-success alert-dismissible fade show small" role="alert">
      <i class="bi bi-check-circle-fill me-1"></i> Delivery table successfully updated to <strong><?= htmlspecialchars($order['delivery_table']) ?></strong>!
      <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <!-- Order Info Header Card -->
  <div class="bg-white border rounded-3 p-3 mb-3 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div>
        <span class="small text-muted fw-bold">ORDER CODE</span>
        <div class="fs-5 fw-bold text-d8-navy"><?= htmlspecialchars($order['order_code']) ?></div>
      </div>
      <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
        <i class="bi bi-patch-check-fill me-1"></i> <?= strtoupper($order['payment_status'] ?? 'PAID') ?>
      </span>
    </div>

    <div class="d-flex justify-content-between align-items-center py-2 border-top border-bottom my-2">
      <div>
        <div class="small text-muted">Customer Name</div>
        <div class="fw-bold text-d8-navy"><?= htmlspecialchars($order['customer_name']) ?></div>
      </div>
      <div class="text-end">
        <div class="small text-muted">Delivery Table</div>
        <div class="fw-bold text-d8-navy fs-6"><?= htmlspecialchars($order['delivery_table']) ?></div>
      </div>
    </div>

    <!-- Frame 15 link: Change Table button -->
    <div class="text-end pt-1">
      <a href="<?= \App\Helpers\Url::to('/order/change-table/' . $order['order_code']) ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3">
        <i class="bi bi-geo-alt me-1"></i> Change Table
      </a>
    </div>
  </div>

  <!-- Live 5-Stage Timeline Card -->
  <div class="timeline-track-card mb-3">
    <h3 class="fw-bold fs-6 text-d8-navy mb-4">Preparation Timeline</h3>

    <?php
    $stages = [
      'confirmed' => ['title' => 'Order Confirmed', 'desc' => 'Your order is verified and in queue.'],
      'preparing' => ['title' => 'Brewing & Preparing', 'desc' => 'Our baristas are crafting your order.'],
      'ready' => ['title' => 'Order Ready', 'desc' => 'Freshly brewed and ready for service.'],
      'delivering' => ['title' => 'Delivering to Table', 'desc' => 'Our floor team is bringing your coffee to table.'],
      'completed' => ['title' => 'Order Completed', 'desc' => 'Enjoy your specialty coffee experience!'],
    ];

    $stageKeys = array_keys($stages);
    $currentIdx = array_search($order['order_status'], $stageKeys);
    if ($currentIdx === false) $currentIdx = 0;
    ?>

    <div class="timeline-stepper">
      <?php foreach ($stageKeys as $idx => $stg):
        $info = $stages[$stg];
        $isCompleted = ($idx < $currentIdx);
        $isActive = ($idx === $currentIdx);
        $statusClass = $isCompleted ? 'completed' : ($isActive ? 'active' : '');
      ?>
        <div class="timeline-step <?= $statusClass ?>">
          <div class="timeline-step-dot">
            <?php if ($isCompleted): ?>
              <i class="bi bi-check"></i>
            <?php elseif ($isActive): ?>
              <i class="bi bi-clock-fill" style="font-size: 0.6rem;"></i>
            <?php else: ?>
              <?= $idx + 1 ?>
            <?php endif; ?>
          </div>
          <div class="timeline-step-title"><?= htmlspecialchars($info['title']) ?></div>
          <div class="timeline-step-desc"><?= htmlspecialchars($info['desc']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Item Recap with Individual Notes -->
  <div class="bg-white border rounded-3 p-3 mb-4 shadow-sm">
    <h3 class="fw-bold fs-6 text-d8-navy mb-3">Ordered Items</h3>
    
    <?php foreach ($order['items'] as $item): ?>
      <div class="py-2 border-bottom">
        <div class="d-flex justify-content-between fw-bold text-d8-navy">
          <span><?= $item['quantity'] ?>x <?= htmlspecialchars($item['name']) ?></span>
          <span><?= \App\Helpers\Format::rupiah((float) $item['total_price']) ?></span>
        </div>
        <?php if (!empty($item['options'])): ?>
          <div class="small text-muted"><?= implode(', ', array_values($item['options'])) ?></div>
        <?php endif; ?>
        <?php if (!empty($item['notes'])): ?>
          <div class="cart-note-badge" style="font-size: 0.75rem;">
            Note: <?= htmlspecialchars($item['notes']) ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>

    <div class="d-flex justify-content-between pt-2 fw-bold text-d8-navy">
      <span>Total Paid</span>
      <span><?= \App\Helpers\Format::rupiah((float) $order['total']) ?></span>
    </div>
  </div>

  <!-- Interactive Timeline Simulation Bar -->
  <div class="card border-info bg-light p-3 rounded-3 shadow-sm mb-3">
    <div class="d-flex align-items-center justify-content-between">
      <div>
        <div class="fw-bold text-info-emphasis small"><i class="bi bi-arrow-right-circle me-1"></i> Kitchen Progression Simulator</div>
        <div class="small text-muted">Advance timeline status to test flow.</div>
      </div>
      <form action="<?= \App\Helpers\Url::to('/order/advance/' . $order['order_code']) ?>" method="POST" class="m-0">
        <button type="submit" class="btn btn-sm btn-info text-dark fw-bold px-3">
          Next Stage &raquo;
        </button>
      </form>
    </div>
  </div>

  <div class="text-center">
    <a href="<?= \App\Helpers\Url::to('/menu') ?>" class="btn btn-outline-dark rounded-pill py-2 w-100">
      Order More Items
    </a>
  </div>

</div>
