/**
 * Capital Wealth – Main JavaScript
 */

(function () {
  'use strict';

  // =====================================================
  // MOBILE MENU TOGGLE
  // =====================================================
  const menuToggle = document.getElementById('menu-toggle');
  const primaryMenu = document.getElementById('primary-menu');

  if (menuToggle && primaryMenu) {
    menuToggle.addEventListener('click', function () {
      const isOpen = primaryMenu.classList.toggle('is-open');
      menuToggle.setAttribute('aria-expanded', String(isOpen));
      menuToggle.setAttribute(
        'aria-label',
        isOpen ? 'Fechar menu' : 'Abrir menu'
      );
    });
  }

  // =====================================================
  // READING PROGRESS BAR
  // =====================================================
  const progressBar = document.getElementById('reading-progress');

  if (progressBar) {
    function updateProgress() {
      const scrollTop = window.scrollY || document.documentElement.scrollTop;
      const docHeight =
        document.documentElement.scrollHeight -
        document.documentElement.clientHeight;
      const progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
      progressBar.style.width = Math.min(100, progress) + '%';
    }

    window.addEventListener('scroll', updateProgress, { passive: true });
    updateProgress();
  }

  // =====================================================
  // MARKET TICKER – pause on hover
  // =====================================================
  const tickerTrack = document.querySelector('.market-ticker__track');

  if (tickerTrack) {
    tickerTrack.addEventListener('mouseenter', function () {
      tickerTrack.style.animationPlayState = 'paused';
    });
    tickerTrack.addEventListener('mouseleave', function () {
      tickerTrack.style.animationPlayState = 'running';
    });
  }

  // =====================================================
  // NEWSLETTER FORM (AJAX)
  // =====================================================
  function handleNewsletterForm(form) {
    if (!form) return;

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      const emailInput = form.querySelector('input[type="email"]');
      const btn = form.querySelector('button[type="submit"]');
      const email = emailInput ? emailInput.value.trim() : '';

      if (!email) return;

      const originalText = btn ? btn.textContent : '';
      if (btn) btn.disabled = true;
      if (btn) btn.textContent = 'Enviando…';

      const formData = new FormData();
      formData.append('action', 'capital_wealth_newsletter');
      formData.append('email', email);
      formData.append('nonce', (window.capitalWealth && window.capitalWealth.nonce) || '');

      fetch((window.capitalWealth && window.capitalWealth.ajaxUrl) || '/wp-admin/admin-ajax.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
      })
        .then(function (res) { return res.json(); })
        .then(function (data) {
          if (data.success) {
            showNotification(data.data.message || 'Inscrição realizada!', 'success');
            if (emailInput) emailInput.value = '';
          } else {
            showNotification(data.data.message || 'Erro. Tente novamente.', 'error');
          }
        })
        .catch(function () {
          showNotification('Erro de conexão. Tente novamente.', 'error');
        })
        .finally(function () {
          if (btn) btn.disabled = false;
          if (btn) btn.textContent = originalText;
        });
    });
  }

  handleNewsletterForm(document.getElementById('sidebar-newsletter-form'));
  handleNewsletterForm(document.getElementById('footer-newsletter-form'));

  // =====================================================
  // NOTIFICATION TOAST
  // =====================================================
  function showNotification(message, type) {
    type = type || 'success';

    const existing = document.getElementById('cw-notification');
    if (existing) existing.remove();

    const el = document.createElement('div');
    el.id = 'cw-notification';
    el.setAttribute('role', 'alert');
    el.setAttribute('aria-live', 'polite');
    el.style.cssText =
      'position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;' +
      'padding:1rem 1.5rem;border-radius:10px;font-size:0.9375rem;' +
      'font-weight:600;max-width:360px;box-shadow:0 8px 24px rgba(0,0,0,0.15);' +
      'transform:translateY(8px);opacity:0;transition:all 0.25s ease;' +
      (type === 'success'
        ? 'background:#047630;color:#fff;'
        : 'background:#CB1010;color:#fff;');

    el.textContent = message;
    document.body.appendChild(el);

    requestAnimationFrame(function () {
      el.style.transform = 'translateY(0)';
      el.style.opacity = '1';
    });

    setTimeout(function () {
      el.style.transform = 'translateY(8px)';
      el.style.opacity = '0';
      setTimeout(function () { el.remove(); }, 300);
    }, 4000);
  }

  // =====================================================
  // LAZY LOAD IMAGES (native fallback)
  // =====================================================
  if ('loading' in HTMLImageElement.prototype) {
    document.querySelectorAll('img[data-src]').forEach(function (img) {
      img.src = img.dataset.src;
    });
  }

  // =====================================================
  // SMOOTH SCROLL FOR ANCHOR LINKS
  // =====================================================
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // =====================================================
  // HEADER SEARCH EXPAND (mobile)
  // =====================================================
  const headerSearch = document.querySelector('.header-search input');
  if (headerSearch) {
    headerSearch.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        headerSearch.blur();
      }
    });
  }

  // =====================================================
  // STICKY HEADER SHADOW ON SCROLL
  // =====================================================
  const siteHeader = document.getElementById('masthead');
  if (siteHeader) {
    window.addEventListener(
      'scroll',
      function () {
        if (window.scrollY > 10) {
          siteHeader.style.boxShadow = '0 4px 20px rgba(0,0,0,0.12)';
        } else {
          siteHeader.style.boxShadow = '0 1px 3px rgba(0,0,0,0.08)';
        }
      },
      { passive: true }
    );
  }

  // =====================================================
  // ARTICLE CARD KEYBOARD ACCESSIBILITY
  // =====================================================
  document.querySelectorAll('.article-card').forEach(function (card) {
    card.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        const link = card.querySelector('a');
        if (link) link.click();
      }
    });
  });

})();
