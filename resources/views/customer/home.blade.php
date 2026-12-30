@extends('layouts.blank')

@section('content')
<!-- FRAME 2-4 — AUTO-PLAY HERO SHOWCASE (MOBILE VERTICAL + DESKTOP SMOOTH SPLIT STAGE) -->
@php
  $slides = [
      [
          'tag' => 'SIGNATURE SERIES',
          'title' => "SEA SALT\nCLOUD LATTE",
          'subtitle' => 'Signature Iced Espresso Blend with Sea Salt Cream Foam',
          'image' => asset('assets/images/products/cloud_latte.jpg'),
      ],
      [
          'tag' => 'BARISTA FAVORITE',
          'title' => "D8 DIRTY\nESPRESSO",
          'subtitle' => 'Double Ristretto Shot Over Chilled Secret Milk Blend',
          'image' => asset('assets/images/products/dirty_coffee.jpg'),
      ],
      [
          'tag' => 'REFRESHING BREW',
          'title' => "YUZU SPARKLING\nESPRESSO",
          'subtitle' => 'Japanese Yuzu Puree with Effervescent Soda & Crisp Espresso',
          'image' => asset('assets/images/products/sparkling_coffee.jpg'),
      ],
  ];
@endphp

<div class="hero-showcase-container" id="d8HeroAutoStage">
  
  <!-- Mobile Fixed Top Brand Logo (< 992px) -->
  <div class="hero-top-brand d-flex d-lg-none">
    <img src="{{ asset('assets/images/brand/d8-logo-white.png') }}" alt="DNEIGHTT" class="hero-top-logo">
  </div>

  <!-- Desktop Fixed Top Brand & Table Info (>= 992px) -->
  <div class="hero-desktop-topbar d-none d-lg-flex">
    <div class="d-flex align-items-center gap-3">
      <img src="{{ asset('assets/images/brand/d8-logo-cream.png') }}" alt="DNEIGHTT" height="40">
      <div>
        <div class="fw-bold text-d8-cream font-serif letter-spacing-1" style="font-size: 1.05rem;">DNEIGHTT COFFEE</div>
        <div class="text-white-50" style="font-size: 0.7rem; letter-spacing: 2px;">SPECIALTY COFFEE &amp; SLOW BAR</div>
      </div>
    </div>
    <div class="badge rounded-pill px-3 py-2 border border-secondary text-d8-cream" style="background: rgba(19, 21, 46, 0.55);">
      <i class="bi bi-geo-alt-fill text-d8-caramel me-1"></i> TABLE: {{ $table ?? 'LT1 OUTDOOR/003' }}
    </div>
  </div>

  <!-- ========================================== -->
  <!-- 1. MOBILE SMOOTH CROSSFADE (< 992px)       -->
  <!-- ========================================== -->
  <div class="hero-mobile-stage d-block d-lg-none">
    @foreach ($slides as $idx => $slide)
      <div class="hero-slide-layer {{ $idx === 0 ? 'active' : '' }}" data-slide-index="{{ $idx }}">
        <div class="hero-showcase-slide">
          <div class="hero-showcase-bg" style="background-image: url('{{ $slide['image'] }}');"></div>
          <div class="hero-showcase-overlay"></div>

          <div class="hero-showcase-copy">
            <h1 class="hero-showcase-title">{!! nl2br(e($slide['title'])) !!}</h1>
            <p class="hero-showcase-subtitle">{{ $slide['subtitle'] }}</p>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <!-- Mobile Bottom Action Area (< 992px) -->
  <div class="hero-bottom-cta d-block d-lg-none">
    <div class="d-flex flex-column gap-2 w-100" style="max-width: 400px; margin: 0 auto;">
      @if (!empty($hasActiveOrders))
        <a href="{{ route('my-orders') }}" class="btn btn-hero-myorders w-100 py-2">
          <i class="bi bi-receipt me-1"></i> MY ORDERS
        </a>
      @endif
      <a href="{{ route('menu', ['welcome' => 1]) }}" class="btn btn-hero-ordernow w-100 py-3 shadow-lg">
        ORDER NOW
      </a>
    </div>
  </div>

  <!-- ========================================== -->
  <!-- 2. DESKTOP SMOOTH SPLIT STAGE (>= 992px)   -->
  <!-- ========================================== -->
  <div class="hero-desktop-split d-none d-lg-flex">
    
    <!-- Left Column: Fixed-Height Text Stage + Static CTA -->
    <div class="hero-desktop-left">
      <div class="hero-desktop-text-stage">
        @foreach ($slides as $idx => $slide)
          <div class="hero-desktop-text-slide {{ $idx === 0 ? 'active' : '' }}" data-slide-index="{{ $idx }}">
            <span class="hero-desktop-tag">{{ $slide['tag'] }}</span>
            <h1 class="hero-desktop-title">{!! nl2br(e($slide['title'])) !!}</h1>
            <p class="hero-desktop-subtitle">{{ $slide['subtitle'] }}</p>
          </div>
        @endforeach
      </div>

      <!-- Static CTA Buttons (Never move or fade) -->
      <div class="d-flex align-items-center gap-3 mt-4">
        <a href="{{ route('menu', ['welcome' => 1]) }}" class="btn btn-hero-ordernow px-5 py-3 shadow-lg">
          ORDER NOW
        </a>
        @if (!empty($hasActiveOrders))
          <a href="{{ route('my-orders') }}" class="btn btn-hero-myorders px-4 py-3">
            <i class="bi bi-receipt me-1"></i> MY ORDERS
          </a>
        @endif
      </div>
    </div>

    <!-- Right Column: Smooth Crossfading Photo Frame -->
    <div class="hero-desktop-right">
      <div class="hero-desktop-frame shadow-lg">
        @foreach ($slides as $idx => $slide)
          <div class="hero-desktop-photo-slide {{ $idx === 0 ? 'active' : '' }}" data-slide-index="{{ $idx }}">
            <div class="hero-desktop-photo" style="background-image: url('{{ $slide['image'] }}');"></div>
          </div>
        @endforeach
        <div class="hero-desktop-photo-vignette"></div>
      </div>
    </div>

  </div>

</div>
@endsection
