<!-- FRAME 9 — SHOPPING CART -->

<!-- Top Navigation -->
<div class="d8-sub-header">
  <a href="<?= \App\Helpers\Url::to('/menu') ?>" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">Your Order Cart</h1>
  <span class="badge bg-d8-navy text-d8-cream rounded-pill px-3 py-2"><?= $count ?> items</span>
</div>

<div class="p-3" style="padding-bottom: 120px !important;">

  <!-- Destination Table Banner -->
  <div class="bg-d8-cream rounded-3 p-3 mb-3 d-flex align-items-center justify-content-between">
    <div>
      <div class="small text-muted fw-bold">DELIVERING TO</div>
      <div class="fw-bold text-d8-navy fs-6"><?= htmlspecialchars($table) ?></div>
    </div>
    <div class="text-end">
      <div class="small text-muted fw-bold">ORDER FOR</div>
      <div class="fw-bold text-d8-navy fs-6"><?= htmlspecialchars($customerName) ?></div>
    </div>
  </div>

  <?php if (empty($items)): ?>
    <div class="text-center py-5">
      <div class="mb-3 text-muted" style="font-size: 3.5rem;">
        <i class="bi bi-cart-x"></i>
      </div>
      <h3 class="fw-bold text-d8-navy fs-5">Your cart is empty</h3>
      <p class="text-muted small">Explore our signature roasts and treats.</p>
      <a href="<?= \App\Helpers\Url::to('/menu') ?>" class="btn btn-d8-navy rounded-pill px-4 mt-2">
        BROWSE MENU
      </a>
    </div>
  <?php else: ?>

    <!-- Cart Item Cards -->
    <div class="cart-items-container mb-4">
      <?php foreach ($items as $itemId => $item): ?>
        <div class="cart-card-item shadow-sm">
          <div class="d-flex gap-3">
            <div style="width: 70px; height: 70px; border-radius: 12px; background: #EEE; overflow: hidden; flex-shrink: 0;">
              <img src="<?= \App\Helpers\Url::asset('images/' . $item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
            </div>

            <div class="flex-grow-1">
              <div class="d-flex justify-content-between align-items-start">
                <h3 class="fw-bold fs-6 text-d8-navy mb-1"><?= htmlspecialchars($item['name']) ?></h3>
                
                <!-- Remove Button -->
                <form action="<?= \App\Helpers\Url::to('/cart/remove') ?>" method="POST" class="d-inline">
                  <input type="hidden" name="item_id" value="<?= htmlspecialchars($itemId) ?>">
                  <button type="submit" class="btn btn-sm text-danger p-0 border-0" title="Remove item">
                    <i class="bi bi-trash3 fs-6"></i>
                  </button>
                </form>
              </div>

              <div class="text-d8-navy fw-bold mb-2">
                <?= \App\Helpers\Format::rupiah((float) $item['unit_price']) ?>
              </div>

              <!-- Selected Options -->
              <?php if (!empty($item['options'])): ?>
                <div class="small text-muted mb-2">
                  <?php foreach ($item['options'] as $k => $v): ?>
                    <span class="badge bg-light text-dark border me-1 mb-1"><?= htmlspecialchars($v) ?></span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>

              <!-- Item Notes Badge & Inline Edit -->
              <div class="mb-2">
                <?php if (!empty($item['notes'])): ?>
                  <div class="cart-note-badge mb-2">
                    <i class="bi bi-card-text me-1"></i> Note: "<?= htmlspecialchars($item['notes']) ?>"
                  </div>
                <?php endif; ?>

                <!-- Editable Notes Modal trigger or quick edit -->
                <button type="button" class="btn btn-sm btn-link text-decoration-none p-0 small text-muted" data-bs-toggle="collapse" data-bs-target="#editNote_<?= md5($itemId) ?>">
                  <i class="bi bi-pencil small"></i> <?= empty($item['notes']) ? '+ Add note' : 'Edit note' ?>
                </button>

                <div class="collapse mt-2" id="editNote_<?= md5($itemId) ?>">
                  <form action="<?= \App\Helpers\Url::to('/cart/update') ?>" method="POST">
                    <input type="hidden" name="item_id" value="<?= htmlspecialchars($itemId) ?>">
                    <input type="hidden" name="quantity" value="<?= $item['quantity'] ?>">
                    <div class="input-group input-group-sm">
                      <input type="text" name="notes" class="form-control" value="<?= htmlspecialchars($item['notes'] ?? '') ?>" placeholder="Item instructions...">
                      <button class="btn btn-d8-navy" type="submit">Save</button>
                    </div>
                  </form>
                </div>
              </div>

              <!-- Quantity Controls -->
              <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                <span class="small text-muted fw-bold">Qty:</span>
                <form action="<?= \App\Helpers\Url::to('/cart/update') ?>" method="POST" class="d-flex align-items-center gap-2">
                  <input type="hidden" name="item_id" value="<?= htmlspecialchars($itemId) ?>">
                  
                  <button type="submit" name="quantity" value="<?= max(0, $item['quantity'] - 1) ?>" class="btn btn-sm btn-outline-dark rounded-circle" style="width: 28px; height: 28px; padding: 0;">
                    <i class="bi bi-dash"></i>
                  </button>

                  <span class="fw-bold px-2"><?= $item['quantity'] ?></span>

                  <button type="submit" name="quantity" value="<?= $item['quantity'] + 1 ?>" class="btn btn-sm btn-outline-dark rounded-circle" style="width: 28px; height: 28px; padding: 0;">
                    <i class="bi bi-plus"></i>
                  </button>
                </form>

                <span class="fw-bold text-d8-navy">
                  <?= \App\Helpers\Format::rupiah((float) $item['total_price']) ?>
                </span>
              </div>

            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Order Summary Recap -->
    <div class="bg-white border rounded-3 p-3 mb-4 shadow-sm">
      <h3 class="fw-bold fs-6 text-d8-navy mb-3">Order Payment Summary</h3>
      
      <div class="d-flex justify-content-between text-muted mb-2">
        <span>Items Subtotal</span>
        <span class="fw-bold text-dark"><?= \App\Helpers\Format::rupiah((float) $total) ?></span>
      </div>

      <div class="d-flex justify-content-between text-muted mb-2">
        <span>Service & Table Dine-in</span>
        <span class="text-success fw-bold">FREE</span>
      </div>

      <hr class="my-2">

      <div class="d-flex justify-content-between fs-5 fw-bold text-d8-navy">
        <span>Total Amount</span>
        <span><?= \App\Helpers\Format::rupiah((float) $total) ?></span>
      </div>
    </div>

    <!-- Continue & Checkout Actions -->
    <div class="d-flex flex-column gap-2">
      <a href="<?= \App\Helpers\Url::to('/checkout') ?>" class="btn btn-d8-navy py-3 fs-6 w-100">
        PROCEED TO CHECKOUT
      </a>
      <a href="<?= \App\Helpers\Url::to('/menu') ?>" class="btn btn-outline-dark rounded-pill py-2 w-100">
        + Continue Shopping
      </a>
    </div>

  <?php endif; ?>

</div>
