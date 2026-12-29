@extends('layouts.blank')

@section('content')
<!-- FRAME 2-4 — AUTO-PLAY HERO SHOWCASE (PLUSENAMDUA STYLE) -->
@php
  $slides = [
      [
          'title' => "SEA SALT\nCLOUD LATTE",
          'subtitle' => 'Signature Iced Espresso Blend with Sea Salt Cream Foam',
          'image' => asset('assets/images/products/cloud_latte.jpg'),
      ],
      [
          'title' => "D8 DIRTY\nESPRESSO",
          'subtitle' => 'Double Ristretto Shot Over Chilled Secret Milk Blend',
          'image' => asset('assets/images/products/dirty_coffee.jpg'),
      ],
      [
          'title' => "YUZU SPARKLING\nESPRESSO",
          'subtitle' => 'Japanese Yuzu Puree with Effervescent Soda & Crisp Espresso',
          'image' => asset('assets/images/products/sparkling_coffee.jpg'),
      ],
  ];
@endphp

<div class="hero-showcase-container">
  
  <!-- Fixed Top Brand Logo -->
  <div class="hero-top-brand">
    <img src="{{ asset('assets/images/brand/d8-logo-white.png') }}" alt="DNEIGHTT" class="hero-top-logo">
  </div>

  <!-- Auto-Sliding Showcase (No Manual Controls / No Swipe) -->
  <div id="d8HeroShowcase" class="carousel slide carousel-fade h-100" data-bs-ride="carousel" data-bs-interval="3800" data-bs-pause="false" data-bs-touch="false">
    <div class="carousel-inner h-100">
      @foreach ($slides as $idx => $slide)
        <div class="carousel-item h-100 {{ $idx === 0 ? 'active' : '' }}">
          <div class="hero-showcase-slide">
            <!-- Animated Moving Background Photo -->
            <div class="hero-showcase-bg" style="background-image: url('{{ $slide['image'] }}');"></div>
            <!-- Warm Espresso Gradient Overlay -->
            <div class="hero-showcase-overlay"></div>

            <!-- Centered Headline & Subtitle -->
            <div class="hero-showcase-copy">
              <h1 class="hero-showcase-title">{!! nl2br(e($slide['title'])) !!}</h1>
              <p class="hero-showcase-subtitle">{{ $slide['subtitle'] }}</p>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <!-- Bottom Action Area -->
  <div class="hero-bottom-cta">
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

</div>
@endsection
