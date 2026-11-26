<!-- Frame 7 Header: Dine-in, Table Info, Avatar -->
<header class="menu-top-header">
  <div class="d-flex align-items-center justify-content-between">
    <div>
      <div class="menu-dinein-label text-uppercase">Dine-in</div>
      <div class="menu-table-label">
        DNEIGHTT <span class="fw-normal"><?= htmlspecialchars($table ?? 'LT1 OUTDOOR/003') ?></span>
      </div>
    </div>
    
    <div class="d-flex align-items-center gap-2">
      <div class="text-end">
        <span class="menu-guest-greeting">Hi, <?= htmlspecialchars($customerName ?? 'Guest') ?></span>
      </div>
      <a href="<?= \App\Helpers\Url::to('/menu', ['welcome' => 1]) ?>" class="text-decoration-none" title="Change Name or Table">
        <div class="bg-d8-navy text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
          <i class="bi bi-person-fill fs-5"></i>
        </div>
      </a>
    </div>
  </div>

  <!-- Search Bar -->
  <div class="search-wrapper">
    <i class="bi bi-search search-icon"></i>
    <form action="<?= \App\Helpers\Url::to('/menu') ?>" method="GET" id="searchMenuForm">
      <?php if (!empty($category)): ?>
        <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
      <?php endif; ?>
      <?php if (!empty($subcategory)): ?>
        <input type="hidden" name="subcategory" value="<?= htmlspecialchars($subcategory) ?>">
      <?php endif; ?>
      <input type="text" name="search" class="search-input-pill" placeholder="Search your favorite menu..." value="<?= htmlspecialchars($search ?? '') ?>" autocomplete="off">
    </form>
  </div>
</header>
