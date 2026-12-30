<!-- DESKTOP SUBCATEGORY NAVIGATION CHIPS -->
@php
  $currentCat = strtoupper($category ?? 'BEVERAGES');
  $dbSubs = \App\Models\Subcategory::whereHas('category', fn($q) => $q->where('name', $currentCat))
      ->orderBy('sort_order')
      ->get();
@endphp
@if ($dbSubs->isNotEmpty())
<div class="d-none d-lg-flex align-items-center gap-2 mb-3 py-2 overflow-x-auto desktop-subcat-nav">
  @php
    $currentSub = $subcategory ?? $dbSubs->first()->slug;
  @endphp

  @foreach ($dbSubs as $sub)
    <a href="{{ route('menu', ['category' => $currentCat, 'subcategory' => $sub->slug]) }}" 
       class="desktop-subcat-chip text-decoration-none d-flex align-items-center gap-2 px-3 py-2 rounded-pill {{ $currentSub === $sub->slug ? 'active' : '' }}">
      <img src="{{ asset('assets/images/icons/' . ($sub->icon_svg ?? 'cat_classic.svg')) }}" alt="{{ $sub->name }}" width="24" height="24">
      <span class="fw-semibold small">{{ $sub->name }}</span>
    </a>
  @endforeach
</div>
@endif
