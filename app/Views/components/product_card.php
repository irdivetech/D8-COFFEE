<!-- Product Card Item -->
<a href="<?= \App\Helpers\Url::to('/product/' . ($product['id'] ?? 1)) ?>" class="product-card-item">
  <div class="product-thumb-box">
    <img src="<?= \App\Helpers\Url::asset('images/' . ($product['image'] ?? 'products/cappuccino.png')) ?>" alt="<?= htmlspecialchars($product['name'] ?? 'Product') ?>" class="product-thumb-img" loading="lazy">
  </div>
  
  <div class="product-info-box">
    <div>
      <h3 class="product-item-title"><?= htmlspecialchars($product['name'] ?? '') ?></h3>
      <p class="product-item-desc"><?= htmlspecialchars($product['description'] ?? '') ?></p>
    </div>
    
    <div class="d-flex align-items-center justify-content-between">
      <div class="product-item-price"><?= \App\Helpers\Format::rupiah((float) ($product['price'] ?? 0)) ?></div>
      <span class="badge rounded-pill bg-light text-dark border px-2 py-1 small">
        <i class="bi bi-plus-lg"></i> Select
      </span>
    </div>
  </div>
</a>
