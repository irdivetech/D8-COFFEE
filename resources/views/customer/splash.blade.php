@extends('layouts.blank')

@section('content')
<!-- FRAME 1 — SPLASH SCREEN -->
<div class="splash-container">
  <img src="{{ asset('assets/images/brand/d8-logo.png') }}" alt="D8 Logo" class="splash-logo">
  <div class="splash-loader"></div>
  <div class="mt-4 text-center">
    <span class="text-d8-navy fw-bold tracking-wide small text-uppercase" style="letter-spacing: 2px;">DNEIGHTT COFFEE</span>
  </div>
</div>

<script>
  setTimeout(() => {
    window.location.href = "{{ route('home') }}";
  }, 2200);
</script>
@endsection
