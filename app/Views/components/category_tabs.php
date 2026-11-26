<!-- Category Tabs: BEVERAGES | PASTRY | FOODS -->
<nav class="category-tabs-container">
  <?php 
  $currentCat = strtoupper($category ?? 'BEVERAGES');
  $cats = ['BEVERAGES', 'PASTRY', 'FOODS'];
  foreach ($cats as $cat):
    $isActive = ($currentCat === $cat);
  ?>
    <a href="<?= \App\Helpers\Url::to('/menu', ['category' => $cat]) ?>" class="category-tab-item <?= $isActive ? 'active' : '' ?>">
      <?= $cat ?>
    </a>
  <?php endforeach; ?>
</nav>
