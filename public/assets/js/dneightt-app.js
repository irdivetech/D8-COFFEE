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

  // 2. Smooth Crossfade Auto-Play Stage for Hero (Frames 2-4, Automatic without manual swipe)
  const heroStage = document.getElementById('d8HeroAutoStage');
  if (heroStage) {
    const mobileLayers = heroStage.querySelectorAll('.hero-slide-layer');
    const desktopTextSlides = heroStage.querySelectorAll('.hero-desktop-text-slide');
    const desktopPhotoSlides = heroStage.querySelectorAll('.hero-desktop-photo-slide');
    const totalSlides = Math.max(mobileLayers.length, desktopPhotoSlides.length);
    let currentSlide = 0;

    if (totalSlides > 1) {
      setInterval(() => {
        const nextSlide = (currentSlide + 1) % totalSlides;

        [mobileLayers, desktopTextSlides, desktopPhotoSlides].forEach(group => {
          if (group.length > 0) {
            if (group[currentSlide]) group[currentSlide].classList.remove('active');
            if (group[nextSlide]) group[nextSlide].classList.add('active');
          }
        });

        currentSlide = nextSlide;
      }, 4000);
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

