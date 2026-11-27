@extends('layouts.blank')

@section('content')
<!-- FRAME 2-4 — HOMEPAGE HERO CAROUSEL -->
<div class="hero-carousel-container">
  <div id="d8HeroCarousel" class="carousel slide carousel-fade h-100" data-bs-ride="carousel" data-bs-interval="4500">
    
    <div class="carousel-indicators hero-indicators">
      <button type="button" data-bs-target="#d8HeroCarousel" data-bs-slide-to="0" class="hero-dot active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#d8HeroCarousel" data-bs-slide-to="1" class="hero-dot" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#d8HeroCarousel" data-bs-slide-to="2" class="hero-dot" aria-label="Slide 3"></button>
    </div>

    <div class="carousel-inner h-100">
      
      <!-- Slide 1 (Frame 2): Spessial Coofe Ice -->
      <div class="carousel-item active h-100">
        <div class="hero-slide" style="background-image: url('{{ asset('assets/images/promotions/hero-slide-1.jpg') }}');">
          <div class="hero-header"></div>
          <div class="hero-actions">
            <div class="d-flex flex-column flex-md-row gap-3 justify-content-center w-100" style="max-width: 540px; margin: 0 auto;">
              <a href="{{ route('my-orders') }}" class="btn btn-d8-navy w-100 py-3 fs-6">MY ORDERS</a>
              <a href="{{ route('menu', ['welcome' => 1]) }}" class="btn btn-d8-cream w-100 py-3 fs-6 shadow-lg">ORDER NOW</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 2 (Frame 3): Spessial Matcha -->
      <div class="carousel-item h-100">
        <div class="hero-slide" style="background-image: url('{{ asset('assets/images/promotions/hero-slide-2.jpg') }}');">
          <div class="hero-header"></div>
          <div class="hero-actions">
            <div class="d-flex flex-column flex-md-row gap-3 justify-content-center w-100" style="max-width: 540px; margin: 0 auto;">
              <a href="{{ route('my-orders') }}" class="btn btn-d8-navy w-100 py-3 fs-6">MY ORDERS</a>
              <a href="{{ route('menu', ['welcome' => 1]) }}" class="btn btn-d8-cream w-100 py-3 fs-6 shadow-lg">ORDER NOW</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 3 (Frame 4): Spessial Coofe Ice Honeycomb/Biscoff -->
      <div class="carousel-item h-100">
        <div class="hero-slide" style="background-image: url('{{ asset('assets/images/promotions/hero-slide-3.jpg') }}');">
          <div class="hero-header"></div>
          <div class="hero-actions">
            <div class="d-flex flex-column flex-md-row gap-3 justify-content-center w-100" style="max-width: 540px; margin: 0 auto;">
              <a href="{{ route('my-orders') }}" class="btn btn-d8-navy w-100 py-3 fs-6">MY ORDERS</a>
              <a href="{{ route('menu', ['welcome' => 1]) }}" class="btn btn-d8-cream w-100 py-3 fs-6 shadow-lg">ORDER NOW</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
