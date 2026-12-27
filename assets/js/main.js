(() => {
  'use strict';

  // 1. Header scroll state
  const header = document.getElementById('siteHeader');
  if (header) {
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 12);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // 2. Mobile navigation drawer
  const mobileToggle = document.getElementById('mobileToggle');
  const mainNav = document.getElementById('mainNav');
  if (mobileToggle && mainNav) {
    mobileToggle.addEventListener('click', () => {
      const open = mainNav.classList.toggle('is-open');
      mobileToggle.setAttribute('aria-expanded', String(open));
    });
  }

  // 3. Language switcher UI + live i18n translation
  const langBtn = document.getElementById('langBtn');
  const langMenu = document.getElementById('langMenu');
  const currentLang = document.getElementById('currentLang');
  if (langBtn && langMenu && currentLang) {
    const saved = localStorage.getItem('meishuo_lang') || 'EN';
    currentLang.textContent = saved;
    if (window.applyLanguage) window.applyLanguage(saved);

    langBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const open = langMenu.classList.toggle('is-open');
      langBtn.setAttribute('aria-expanded', String(open));
    });

    langMenu.querySelectorAll('button[data-lang]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const code = btn.dataset.lang;
        currentLang.textContent = code;
        localStorage.setItem('meishuo_lang', code);
        if (window.applyLanguage) window.applyLanguage(code);
        langMenu.classList.remove('is-open');
        langBtn.setAttribute('aria-expanded', 'false');
      });
    });

    document.addEventListener('click', () => {
      langMenu.classList.remove('is-open');
      langBtn.setAttribute('aria-expanded', 'false');
    });
  }

  // 4. Equipment category tabs filter
  const tabs = document.querySelectorAll('.filter-tab');
  const cards = document.querySelectorAll('#productGrid .product-card');
  if (tabs.length && cards.length) {
    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const cat = tab.dataset.filter;
        tabs.forEach((t) => {
          const active = t === tab;
          t.classList.toggle('is-active', active);
          t.setAttribute('aria-selected', String(active));
        });
        cards.forEach((card) => {
          card.hidden = cat !== 'all' && card.dataset.category !== cat;
        });
      });
    });
  }

  // 5. Quote / Callback / Dealer Modal
  const modal = document.getElementById('inquiryModal');
  const modalClose = document.getElementById('modalClose');
  const modalTitle = document.getElementById('modalTitle');
  const modalSubtitle = document.getElementById('modalSubtitle');
  const inquiryType = document.getElementById('inquiryType');
  const msgInput = document.getElementById('inqMessage');
  const modalFeedback = document.getElementById('formFeedback');

  const modalCopy = {
    quote: {
      title: 'Order MEISHUO equipment',
      subtitle: 'Share your material, target capacity, and contact details for a tailored proposal.',
    },
    callback: {
      title: 'Request a callback',
      subtitle: 'Leave your phone number and our engineering specialist will reach out promptly.',
    },
    dealer: {
      title: 'Become a dealer',
      subtitle: 'Tell us about your region and equipment service capabilities to discuss partnership.',
    },
  };

  const openModal = (type, prefill) => {
    if (!modal) return;
    const mode = modalCopy[type] ? type : 'quote';
    if (inquiryType) inquiryType.value = mode;
    if (modalTitle) modalTitle.textContent = modalCopy[mode].title;
    if (modalSubtitle) modalSubtitle.textContent = modalCopy[mode].subtitle;
    if (msgInput && prefill) msgInput.value = `Interested in: ${prefill}\n`;
    if (modalFeedback) {
      modalFeedback.textContent = '';
      modalFeedback.className = 'form-feedback';
    }
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  };

  const closeModal = () => {
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  };

  document.querySelectorAll('[data-open-modal]').forEach((el) => {
    el.addEventListener('click', () => openModal(el.dataset.openModal, el.dataset.prefill || ''));
  });

  if (modalClose) modalClose.addEventListener('click', closeModal);
  if (modal) {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });
  }

  // 6. Async inquiry submission to api/inquiry.php
  document.querySelectorAll('.inquiry-form').forEach((form) => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const feedback = form.querySelector('.form-feedback');
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;
      if (feedback) {
        feedback.textContent = 'Sending...';
        feedback.className = 'form-feedback';
      }

      try {
        const res = await fetch('api/inquiry.php', {
          method: 'POST',
          body: new FormData(form),
        });
        const data = await res.json();
        if (feedback) {
          feedback.textContent = data.ok ? data.message : (data.error || 'Submission failed.');
          feedback.className = data.ok ? 'form-feedback is-ok' : 'form-feedback is-err';
        }
        if (data.ok) form.reset();
      } catch {
        if (feedback) {
          feedback.textContent = 'Network error. Please try again.';
          feedback.className = 'form-feedback is-err';
        }
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  });

  // 7. Cookie consent bar
  const cookieBar = document.getElementById('cookieBar');
  const cookieAccept = document.getElementById('cookieAccept');
  if (cookieBar && cookieAccept) {
    if (!localStorage.getItem('meishuo_cookie_ok')) {
      cookieBar.hidden = false;
    }
    cookieAccept.addEventListener('click', () => {
      localStorage.setItem('meishuo_cookie_ok', '1');
      cookieBar.hidden = true;
    });
  }
})();
