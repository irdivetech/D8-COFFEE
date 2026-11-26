<!-- FRAME 1 — SPLASH SCREEN -->
<div class="splash-container">
  <!-- Exact D8 Logo -->
  <img src="<?= \App\Helpers\Url::asset('images/brand/d8-logo.png') ?>" alt="D8 Logo" class="splash-logo">
  
  <!-- Subtle loader -->
  <div class="splash-loader"></div>
  
  <div class="mt-4 text-center">
    <span class="text-d8-navy fw-bold tracking-wide small text-uppercase" style="letter-spacing: 2px;">DNEIGHTT COFFEE</span>
  </div>
</div>

<script>
  // Automatically transition to homepage after 2.2 seconds
  setTimeout(() => {
    window.location.href = "<?= \App\Helpers\Url::to('/home') ?>";
  }, 2200);
</script>
