<!-- Subcategory Vertical Navigation (Beverages) -->
<?php if (($category ?? 'BEVERAGES') === 'BEVERAGES'): ?>
<aside class="subcategory-sidebar">
  <?php
  $currentSub = $subcategory ?? 'classic';
  $subs = [
    'classic' => ['label' => 'Classic', 'icon' => 'cat_classic.svg'],
    'slow_bar' => ['label' => 'Slow Bar', 'icon' => 'cat_slowbar.svg'],
    'cloud_series' => ['label' => 'Cloud Series', 'icon' => 'cat_cloud.svg'],
    'dirty_coffee' => ['label' => 'Dirty Coffee', 'icon' => 'cat_dirty.svg'],
    'sparkling_coffee' => ['label' => 'Sparkling Coffee', 'icon' => 'cat_sparkling.svg'],
    'tea' => ['label' => 'Tea', 'icon' => 'cat_tea.svg'],
  ];

  foreach ($subs as $key => $sub):
    $activeClass = ($currentSub === $key) ? 'active' : '';
  ?>
    <a href="<?= \App\Helpers\Url::to('/menu', ['category' => 'BEVERAGES', 'subcategory' => $key]) ?>" class="subcat-btn <?= $activeClass ?>">
      <img src="<?= \App\Helpers\Url::asset('images/icons/' . $sub['icon']) ?>" alt="<?= htmlspecialchars($sub['label']) ?>" class="subcat-icon" width="38" height="38">
      <span class="subcat-label"><?= htmlspecialchars($sub['label']) ?></span>
    </a>
  <?php endforeach; ?>
</aside>
<?php endif; ?>
