/**
 * DNEIGHTT COFFEE — Client Application Scripts
 */
document.addEventListener('DOMContentLoaded', () => {

  // 1. Welcome Modal logic (Frame 6)
  const welcomeModalEl = document.getElementById('customerWelcomeModal');
  if (welcomeModalEl) {
    const welcomeModal = new bootstrap.Modal(welcomeModalEl);
    
    // Auto-open modal if flagged
    if (welcomeModalEl.dataset.autoShow === 'true') {
      welcomeModal.show();
    }

    // Table quick pick buttons
    document.querySelectorAll('.table-pick-btn').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const tableCode = e.currentTarget.dataset.table;
        const display = document.getElementById('modalTableDisplay');
        const input = document.getElementById('modalTableInput');
        if (display) display.textContent = tableCode;
        if (input) input.value = tableCode;

        document.querySelectorAll('.table-pick-btn').forEach(b => b.classList.remove('active', 'btn-dark'));
        e.currentTarget.classList.add('active', 'btn-dark');
      });
    });

    // Dismiss modal event
    welcomeModalEl.addEventListener('hidden.bs.modal', () => {
      fetch('/menu/dismiss-modal', { method: 'POST' }).catch(() => {});
    });
  }

  // 2. Touch Swipe & Auto-Rotation for Hero Carousel (Frames 2-4)
  const heroCarouselEl = document.getElementById('d8HeroCarousel');
  if (heroCarouselEl) {
    const carousel = new bootstrap.Carousel(heroCarouselEl, {
      interval: 4500,
      ride: 'carousel',
      pause: 'hover',
      touch: true,
      wrap: true
    });

    // Touch swipe support
    let touchStartX = 0;
    let touchEndX = 0;

    heroCarouselEl.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    heroCarouselEl.addEventListener('touchend', (e) => {
      touchEndX = e.changedTouches[0].screenX;
      handleSwipe();
    }, { passive: true });

    function handleSwipe() {
      const diff = touchStartX - touchEndX;
      if (Math.abs(diff) > 40) {
        if (diff > 0) {
          carousel.next();
        } else {
          carousel.prev();
        }
      }
    }
  }

  // 3. Search input auto-submit with debounce
  const searchInput = document.querySelector('.search-input-pill');
  if (searchInput) {
    let timeout = null;
    searchInput.addEventListener('input', () => {
      clearTimeout(timeout);
      timeout = setTimeout(() => {
        searchInput.form.submit();
      }, 500);
    });
  }

  // 4. Quantity Adjusters in Product Detail & Cart
  document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const targetId = e.currentTarget.dataset.target;
      const input = document.getElementById(targetId);
      if (!input) return;

      let val = parseInt(input.value) || 1;
      const isPlus = e.currentTarget.classList.contains('qty-plus');

      if (isPlus) {
        val++;
      } else {
        val = Math.max(1, val - 1);
      }
      input.value = val;

      // Trigger change event if needed
      input.dispatchEvent(new Event('change'));
    });
  });

});

