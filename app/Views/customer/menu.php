<!-- FRAME 7 — MENU CATALOG -->

<!-- Top Header with Dine-in, Table, Avatar & Search -->
<?php \App\Core\View::component('header_dinein', [
    'table' => $table,
    'customerName' => $customerName,
    'category' => $category,
    'subcategory' => $subcategory,
    'search' => $search
]); ?>

<!-- Categories: BEVERAGES | PASTRY | FOODS -->
<?php \App\Core\View::component('category_tabs', [
    'category' => $category
]); ?>

<!-- Main Catalog Body (2-Column) -->
<main class="menu-body-layout">
  
  <!-- Subcategory Sidebar for Beverages -->
  <?php \App\Core\View::component('subcategory_nav', [
      'category' => $category,
      'subcategory' => $subcategory
  ]); ?>

  <!-- Product Catalog List -->
  <section class="product-catalog-area">
    
    <h2 class="catalog-section-title">
      <?php 
      if (!empty($search)) {
          echo 'Search Results for "' . htmlspecialchars($search) . '"';
      } elseif ($category === 'BEVERAGES') {
          $subLabels = [
              'classic' => 'Classic',
              'slow_bar' => 'Slow Bar',
              'cloud_series' => 'Cloud Series',
              'dirty_coffee' => 'Dirty Coffee',
              'sparkling_coffee' => 'Sparkling Coffee',
              'tea' => 'Tea'
          ];
          echo htmlspecialchars($subLabels[$subcategory] ?? 'Classic');
      } else {
          echo htmlspecialchars(ucfirst(strtolower($category)));
      }
      ?>
    </h2>

    <?php if (empty($products)): ?>
      <div class="text-center py-5">
        <i class="bi bi-cup-hot text-muted" style="font-size: 3rem;"></i>
        <p class="text-muted mt-3">No menu items found in this section.</p>
        <a href="<?= \App\Helpers\Url::to('/menu') ?>" class="btn btn-sm btn-d8-navy mt-2">Reset Menu</a>
      </div>
    <?php else: ?>
      <div class="product-list">
        <?php foreach ($products as $product): ?>
          <?php \App\Core\View::component('product_card', ['product' => $product]); ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </section>

</main>

<!-- FRAME 7 — Bottom Sticky Ordering Footer -->
<?php \App\Core\View::component('order_footer', [
    'cartCount' => $cartCount,
    'cartTotal' => $cartTotal,
    'backUrl' => \App\Helpers\Url::to('/home')
]); ?>

<!-- FRAME 6 — Customer Welcome Modal Overlay -->
<div id="welcomeModalContainer" data-auto-show="<?= $showWelcomeModal ? 'true' : 'false' ?>">
  <?php \App\Core\View::component('welcome_modal', [
      'table' => $table,
      'customerName' => $customerName,
      'previousName' => $previousName
  ]); ?>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('welcomeModalContainer');
    if (container && container.dataset.autoShow === 'true') {
      const modalEl = document.getElementById('customerWelcomeModal');
      if (modalEl) {
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
      }
    }
  });
</script>
