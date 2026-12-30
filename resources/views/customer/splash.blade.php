@extends('layouts.blank')

@section('content')
<!-- FRAME 1 — MINIMALIST SPLASH SCREEN -->
<div class="splash-container">
  <img src="{{ asset('assets/images/brand/d8-logo.png') }}" alt="D8 Logo" class="splash-logo">
</div>

<script>
  setTimeout(() => {
    window.location.href = "{{ route('home') }}";
  }, 1800);
</script>
@endsection
