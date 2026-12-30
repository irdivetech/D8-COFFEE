<!-- Subcategory Vertical Navigation (Beverages) -->
@php
  $currentCat = strtoupper($category ?? 'BEVERAGES');
  $dbSubs = \App\Models\Subcategory::whereHas('category', fn($q) => $q->where('name', $currentCat))
      ->orderBy('sort_order')
      ->get();
@endphp
@if ($dbSubs->isNotEmpty())
<aside class="subcategory-sidebar">
  @php
    $currentSub = $subcategory ?? $dbSubs->first()->slug;
  @endphp

  @foreach ($dbSubs as $sub)
    <a href="{{ route('menu', ['category' => $currentCat, 'subcategory' => $sub->slug]) }}" class="subcat-btn {{ $currentSub === $sub->slug ? 'active' : '' }}">
      <img src="{{ asset('assets/images/icons/' . ($sub->icon_svg ?? 'cat_classic.svg')) }}" alt="{{ $sub->name }}" class="subcat-icon" width="38" height="38">
      <span class="subcat-label">{{ $sub->name }}</span>
    </a>
  @endforeach
</aside>
@endif
