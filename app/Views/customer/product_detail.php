<!-- FRAME 8 — PRODUCT DETAIL -->

<!-- Navigation Header -->
<div class="d8-sub-header">
  <a href="<?= \App\Helpers\Url::to('/menu') ?>" class="text-d8-navy text-decoration-none fs-5">
    <i class="bi bi-arrow-left"></i>
  </a>
  <h1 class="d8-sub-title">Product Detail</h1>
  <div style="width: 24px;"></div>
</div>

<form action="<?= \App\Helpers\Url::to('/cart/add') ?>" method="POST" id="addToCartForm">
  <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

  <!-- Large Product Image -->
  <div style="height: 280px; background-color: #EFEFEF; overflow: hidden; position: relative;">
    <img src="<?= \App\Helpers\Url::asset('images/' . $product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
  </div>

  <div class="p-4 bg-white" style="padding-bottom: 110px !important;">
    
    <!-- Title & Price -->
    <div class="d-flex align-items-start justify-content-between mb-2">
      <div>
        <span class="badge bg-light text-muted border text-uppercase mb-1" style="font-size: 0.75rem;">
          <?= htmlspecialchars($product['category']) ?> <?= !empty($product['subcategory']) ? '• ' . htmlspecialchars($product['subcategory']) : '' ?>
        </span>
        <h2 class="fw-bold fs-3 text-d8-navy mb-1"><?= htmlspecialchars($product['name']) ?></h2>
      </div>
      <div class="fw-bold fs-4 text-d8-navy">
        <?= \App\Helpers\Format::rupiah((float) $product['price']) ?>
      </div>
    </div>

    <!-- Description -->
    <p class="text-muted mb-4" style="line-height: 1.5; font-size: 0.95rem;">
      <?= htmlspecialchars($product['description']) ?>
    </p>

    <!-- Customization Options -->
    <?php if (!empty($product['options'])): ?>
      <div class="border-top pt-3 mb-4">
        <h3 class="fw-bold fs-6 text-d8-navy mb-3">Customization</h3>
        
        <?php foreach ($product['options'] as $optKey => $optValues): ?>
          <div class="mb-3">
            <label class="d8-form-label text-capitalize mb-2" style="font-size: 0.85rem;">
              <?= htmlspecialchars($optKey) ?>
            </label>
            <div class="d-flex flex-wrap gap-2">
              <?php foreach ($optValues as $idx => $val): ?>
                <label class="btn btn-sm btn-outline-dark rounded-pill px-3 py-2 text-start">
                  <input type="radio" name="options[<?= htmlspecialchars($optKey) ?>]" value="<?= htmlspecialchars($val) ?>" <?= $idx === 0 ? 'checked' : '' ?> class="me-1">
                  <?= htmlspecialchars($val) ?>
                </label>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Individual Item Notes -->
    <div class="border-top pt-3 mb-4">
      <label class="d8-form-label mb-1" for="itemNotesInput">
        <i class="bi bi-pencil-square me-1"></i> Special Instructions / Notes:
      </label>
      <p class="text-muted small mb-2">Add custom requests for this item (e.g. Less sugar, extra hot, no straw).</p>
      <textarea name="notes" id="itemNotesInput" class="form-control rounded-3" rows="2" placeholder="e.g. Less sweet, extra ice..." style="border: 1.5px solid var(--d8-navy);"></textarea>
    </div>

    <!-- Quantity Selector -->
    <div class="border-top pt-3 d-flex align-items-center justify-content-between mb-4">
      <span class="fw-bold text-d8-navy">Quantity</span>
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-outline-dark rounded-circle qty-btn qty-minus" data-target="productQty" style="width: 40px; height: 40px; padding: 0;">
          <i class="bi bi-dash fs-5"></i>
        </button>
        <input type="number" id="productQty" name="quantity" value="1" min="1" max="50" class="form-control text-center fw-bold fs-5" style="width: 60px; border: none; background: transparent;" readonly>
        <button type="button" class="btn btn-outline-dark rounded-circle qty-btn qty-plus" data-target="productQty" style="width: 40px; height: 40px; padding: 0;">
          <i class="bi bi-plus fs-5"></i>
        </button>
      </div>
    </div>

  </div>

  <!-- Sticky Bottom Add to Cart Footer -->
  <footer class="ordering-footer-fixed justify-content-between">
    <div class="d-flex flex-column">
      <span class="footer-total-label">Unit Price</span>
      <span class="footer-total-amount" id="productDetailTotal"><?= \App\Helpers\Format::rupiah((float) $product['price']) ?></span>
    </div>

    <button type="submit" class="footer-btn-order px-4 shadow">
      <i class="bi bi-bag-plus me-1"></i> ADD TO CART
    </button>
  </footer>
</form>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const qtyInput = document.getElementById('productQty');
    const totalEl = document.getElementById('productDetailTotal');
    const basePrice = <?= (float) $product['price'] ?>;

    function updateTotal() {
      const qty = parseInt(qtyInput.value) || 1;
      const total = basePrice * qty;
      totalEl.textContent = 'RP ' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    qtyInput.addEventListener('change', updateTotal);
  });
</script>
