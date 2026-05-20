/* ══════════════════════════════════════════════════════════
   STREAMLINE — main.js
   Handles: sticky nav, mobile menu, portfolio filter,
            pricing tabs, smooth scroll, scroll-spy,
            contact form AJAX submission
══════════════════════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', () => {

  /* ── 1. STICKY NAVBAR ─────────────────────────────────── */
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 20);
  }, { passive: true });

  /* ── 2. SMOOTH SCROLL helper ─────────────────────────── */
  function scrollTo(id) {
    const el = document.getElementById(id.toLowerCase());
    if (el) el.scrollIntoView({ behavior: 'smooth' });
  }

  // Nav links
  document.querySelectorAll('.nav-link[data-target]').forEach(btn => {
    btn.addEventListener('click', () => scrollTo(btn.dataset.target));
  });

  // CTA buttons anywhere on page
  document.querySelectorAll('[data-scroll]').forEach(btn => {
    btn.addEventListener('click', () => scrollTo(btn.dataset.scroll));
  });

  /* ── 3. MOBILE MENU ──────────────────────────────────── */
  const hamburger  = document.getElementById('hamburger');
  const mobileMenu = document.getElementById('mobile-menu');

  hamburger?.addEventListener('click', () => {
    mobileMenu.classList.toggle('open');
    hamburger.innerHTML = mobileMenu.classList.contains('open')
      ? icons.x(22)
      : icons.menu(22);
  });

  // Close mobile menu on link click
  document.querySelectorAll('.mobile-nav-link').forEach(link => {
    link.addEventListener('click', () => {
      mobileMenu.classList.remove('open');
      hamburger.innerHTML = icons.menu(22);
      scrollTo(link.dataset.target);
    });
  });

  /* ── 4. SCROLL SPY ───────────────────────────────────── */
  const sections = ['services','portfolio','process','pricing','team','contact'];
  window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(id => {
      const el = document.getElementById(id);
      if (el && el.getBoundingClientRect().top <= 90) current = id;
    });
    document.querySelectorAll('.nav-link[data-target]').forEach(btn => {
      btn.classList.toggle('active', btn.dataset.target === current);
    });
  }, { passive: true });

  /* ── 5. PORTFOLIO FILTER ──────────────────────────────── */
  const filterTabs = document.querySelectorAll('.filter-tab');
  const portItems  = document.querySelectorAll('.port-item');

  filterTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      filterTabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      const cat = tab.dataset.cat;
      portItems.forEach(item => {
        const show = cat === 'All' || item.dataset.cat === cat;
        item.classList.toggle('hidden', !show);
      });
    });
  });

  /* ── 6. PRICING TABS ─────────────────────────────────── */
  const pricingTabs = document.querySelectorAll('.pricing-tab');
  const projectGrid = document.getElementById('pricing-project');
  const maintGrid   = document.getElementById('pricing-maintenance');

  pricingTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      pricingTabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      if (tab.dataset.tab === 'project') {
        projectGrid.classList.remove('hidden');
        maintGrid.classList.add('hidden');
      } else {
        maintGrid.classList.remove('hidden');
        projectGrid.classList.add('hidden');
      }
    });
  });

  /* ── 7. CONTACT FORM (AJAX → PHP) ─────────────────────── */
  const form        = document.getElementById('contact-form');
  const alertOk     = document.getElementById('alert-success');
  const alertErr    = document.getElementById('alert-error');
  const submitBtn   = document.getElementById('form-submit');

  form?.addEventListener('submit', async (e) => {
    e.preventDefault();
    alertOk.classList.remove('show');
    alertErr.classList.remove('show');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Sending…';

    try {
      const data = new FormData(form);
      const res  = await fetch('contact.php', { method: 'POST', body: data });
      const json = await res.json();

      if (json.success) {
        alertOk.textContent = json.message || '✓ Message sent! We\'ll get back to you within 24 hours.';
        alertOk.classList.add('show');
        form.reset();
      } else {
        alertErr.textContent = json.message || 'Something went wrong. Please try again.';
        alertErr.classList.add('show');
      }
    } catch (err) {
      alertErr.textContent = 'Network error. Please email us directly at team@streamline.ph';
      alertErr.classList.add('show');
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = 'Send Message →';
    }
  });

});

/* ══════════════════════════════════════════════════════════
   INLINE SVG ICON LIBRARY (Lucide-style)
   Usage: icons.zap(size, color)
══════════════════════════════════════════════════════════ */
const icons = {
  _svg: (size, color, path) =>
    `<svg class="icon" xmlns="http://www.w3.org/2000/svg" width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color || 'currentColor'}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${path}</svg>`,

  zap:     (s,c) => icons._svg(s,c, '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>'),
  globe:   (s,c) => icons._svg(s,c, '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>'),
  monitor: (s,c) => icons._svg(s,c, '<rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>'),
  phone:   (s,c) => icons._svg(s,c, '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.15 9.79 19.79 19.79 0 0 1 1.07 1.16 2 2 0 0 1 3.05 1h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.71 2.81a2 2 0 0 1-.45 2.11L7.09 8.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.35 1.85.58 2.81.71A2 2 0 0 1 21 16h1z"/>'),
  smartphone:(s,c)=>icons._svg(s,c,'<rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/>'),
  mail:    (s,c) => icons._svg(s,c, '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>'),
  mappin:  (s,c) => icons._svg(s,c, '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>'),
  check:   (s,c) => icons._svg(s,c, '<polyline points="20 6 9 17 4 12"/>'),
  clock:   (s,c) => icons._svg(s,c, '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>'),
  arrow:   (s,c) => icons._svg(s,c, '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>'),
  chevdown:(s,c) => icons._svg(s,c, '<polyline points="6 9 12 15 18 9"/>'),
  menu:    (s,c) => icons._svg(s,c, '<line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>'),
  x:       (s,c) => icons._svg(s,c, '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>'),
  coffee:  (s,c) => icons._svg(s,c, '<path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>'),
  code2:   (s,c) => icons._svg(s,c, '<path d="m18 16 4-4-4-4"/><path d="m6 8-4 4 4 4"/><path d="m14.5 4-5 16"/>'),
  layers:  (s,c) => icons._svg(s,c, '<polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/>'),
  shield:  (s,c) => icons._svg(s,c, '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>'),
  msg:     (s,c) => icons._svg(s,c, '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>'),
  briefcase:(s,c)=>icons._svg(s,c,'<rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>'),
  heart:   (s,c) => icons._svg(s,c, '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>'),
  barchart:(s,c) => icons._svg(s,c, '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>'),
  creditcard:(s,c)=>icons._svg(s,c,'<rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/>'),
  package: (s,c) => icons._svg(s,c, '<line x1="16.5" y1="9.4" x2="7.5" y2="4.21"/><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>'),
  users:   (s,c) => icons._svg(s,c, '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'),
  calendar:(s,c) => icons._svg(s,c, '<rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>'),
  cart:    (s,c) => icons._svg(s,c, '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>'),
  settings:(s,c) => icons._svg(s,c, '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>'),
};
