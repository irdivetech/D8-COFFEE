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

  // 2. Auto-Play Showcase for Hero (Frames 2-4, Automatic without manual swipe)
  const heroShowcaseEl = document.getElementById('d8HeroShowcase');
  if (heroShowcaseEl) {
    new bootstrap.Carousel(heroShowcaseEl, {
      interval: 3800,
      ride: 'carousel',
      pause: false,
      touch: false,
      wrap: true
    });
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

