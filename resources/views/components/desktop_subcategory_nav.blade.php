<!-- DESKTOP SUBCATEGORY NAVIGATION CHIPS -->
@if (($category ?? 'BEVERAGES') === 'BEVERAGES')
<div class="d-none d-lg-flex align-items-center gap-2 mb-3 py-2 overflow-x-auto desktop-subcat-nav">
  @php
    $currentSub = $subcategory ?? 'classic';
    $subs = [
      'classic' => ['label' => 'Classic', 'icon' => 'cat_classic.svg'],
      'slow_bar' => ['label' => 'Slow Bar', 'icon' => 'cat_slowbar.svg'],
      'cloud_series' => ['label' => 'Cloud Series', 'icon' => 'cat_cloud.svg'],
      'dirty_coffee' => ['label' => 'Dirty Coffee', 'icon' => 'cat_dirty.svg'],
      'sparkling_coffee' => ['label' => 'Sparkling Coffee', 'icon' => 'cat_sparkling.svg'],
      'tea' => ['label' => 'Tea', 'icon' => 'cat_tea.svg'],
    ];
  @endphp

  @foreach ($subs as $key => $sub)
    <a href="{{ route('menu', ['category' => 'BEVERAGES', 'subcategory' => $key]) }}" 
       class="desktop-subcat-chip text-decoration-none d-flex align-items-center gap-2 px-3 py-2 rounded-pill {{ $currentSub === $key ? 'active' : '' }}">
      <img src="{{ asset('assets/images/icons/' . $sub['icon']) }}" alt="{{ $sub['label'] }}" width="24" height="24">
      <span class="fw-semibold small">{{ $sub['label'] }}</span>
    </a>
  @endforeach
</div>
@endif
