<!-- FRAME 16 — ORDER COMPLETED -->

<div class="d8-sub-header">
  <div style="width: 24px;"></div>
  <h1 class="d8-sub-title">Order Finished</h1>
  <div style="width: 24px;"></div>
</div>

<div class="p-3 text-center" style="padding-bottom: 120px !important;">

  <div class="py-4">
    <div class="mb-3 text-d8-caramel" style="font-size: 4rem;">
      <i class="bi bi-cup-hot-fill"></i>
    </div>
    
    <h2 class="fw-bold text-d8-navy fs-3 mb-1">Enjoy Your Coffee!</h2>
    <p class="text-muted small mb-4">Your order has been fully served. Thank you for dining with DNEIGHTT Coffee.</p>

    <!-- Receipt Summary -->
    <div class="bg-white border rounded-3 p-3 text-start shadow-sm mb-4">
      <div class="d-flex justify-content-between py-2 border-bottom">
        <span class="text-muted small">Order Code</span>
        <span class="fw-bold text-d8-navy"><?= htmlspecialchars($order['order_code']) ?></span>
      </div>
      <div class="d-flex justify-content-between py-2 border-bottom">
        <span class="text-muted small">Customer</span>
        <span class="fw-bold text-d8-navy"><?= htmlspecialchars($order['customer_name']) ?></span>
      </div>
      <div class="d-flex justify-content-between py-2 border-bottom">
        <span class="text-muted small">Served At Table</span>
        <span class="fw-bold text-d8-navy"><?= htmlspecialchars($order['delivery_table']) ?></span>
      </div>

      <div class="pt-2">
        <div class="small text-muted fw-bold mb-1">Items Served:</div>
        <?php foreach ($order['items'] as $item): ?>
          <div class="d-flex justify-content-between small text-muted">
            <span><?= $item['quantity'] ?>x <?= htmlspecialchars($item['name']) ?></span>
            <span><?= \App\Helpers\Format::rupiah((float) $item['total_price']) ?></span>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="d-flex justify-content-between pt-3 border-top mt-2 fw-bold text-d8-navy">
        <span>Total Paid</span>
        <span class="text-success"><?= \App\Helpers\Format::rupiah((float) $order['total']) ?></span>
      </div>
    </div>

    <!-- Actions -->
    <a href="<?= \App\Helpers\Url::to('/home') ?>" class="btn btn-d8-cream py-3 fs-6 w-100 shadow mb-2 text-d8-navy fw-bold">
      RETURN TO HOMEPAGE
    </a>
    
    <a href="<?= \App\Helpers\Url::to('/menu') ?>" class="btn btn-d8-navy py-3 fs-6 w-100 shadow">
      ORDER AGAIN
    </a>

  </div>

</div>
