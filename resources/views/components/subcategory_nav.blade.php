<!-- Subcategory Vertical Navigation (Beverages) -->
@if (($category ?? 'BEVERAGES') === 'BEVERAGES')
<aside class="subcategory-sidebar">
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
    <a href="{{ route('menu', ['category' => 'BEVERAGES', 'subcategory' => $key]) }}" class="subcat-btn {{ $currentSub === $key ? 'active' : '' }}">
      <img src="{{ asset('assets/images/icons/' . $sub['icon']) }}" alt="{{ $sub['label'] }}" class="subcat-icon" width="38" height="38">
      <span class="subcat-label">{{ $sub['label'] }}</span>
    </a>
  @endforeach
</aside>
@endif
