<!-- Category Tabs: BEVERAGES | PASTRY | FOODS -->
<nav class="category-tabs-container">
  @php 
    $currentCat = strtoupper($category ?? 'BEVERAGES');
    $cats = ['BEVERAGES', 'PASTRY', 'FOODS'];
  @endphp
  @foreach ($cats as $cat)
    <a href="{{ route('menu', ['category' => $cat]) }}" class="category-tab-item {{ $currentCat === $cat ? 'active' : '' }}">
      {{ $cat }}
    </a>
  @endforeach
</nav>
