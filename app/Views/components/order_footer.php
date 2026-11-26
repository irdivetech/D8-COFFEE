<!-- Sticky Bottom Ordering Footer (Frame 7) -->
<footer class="ordering-footer-fixed">
  <!-- Back Button -->
  <a href="<?= htmlspecialchars($backUrl ?? \App\Helpers\Url::to('/home')) ?>" class="footer-back-circle" title="Back">
    <i class="bi bi-chevron-left"></i>
  </a>

  <!-- Exact D8 Logo Box -->
  <div class="footer-logo-box">
    <img src="<?= \App\Helpers\Url::asset('images/brand/d8-logo.png') ?>" alt="D8 Logo" class="footer-logo-img">
  </div>

  <!-- Order Total Price -->
  <div class="footer-total-info">
    <span class="footer-total-label">Order Total</span>
    <span class="footer-total-amount" id="footerOrderTotal"><?= \App\Helpers\Format::rupiah((float) ($cartTotal ?? 0)) ?></span>
  </div>

  <!-- ORDER Button -->
  <a href="<?= \App\Helpers\Url::to('/cart') ?>" class="footer-btn-order" id="footerOrderBtn">
    ORDER <?= ($cartCount ?? 0) > 0 ? '(' . $cartCount . ')' : '' ?>
  </a>
</footer>
