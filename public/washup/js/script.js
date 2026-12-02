const menuToggle = document.querySelector('#menu-toggle-state');
const primaryNav = document.querySelector('#primary-nav');

menuToggle.addEventListener('change', () => {
  primaryNav.classList.toggle('is-open', menuToggle.checked);
});

primaryNav.querySelectorAll('a').forEach((link) => {
  link.addEventListener('click', () => {
    menuToggle.checked = false;
    primaryNav.classList.remove('is-open');
  });
});

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

if (!reducedMotion.matches) {
  document.documentElement.classList.add('motion-ready');
  document.querySelectorAll('.hero-collage, .hero-copy > *').forEach((element, index) => {
    element.style.setProperty('--intro-order', index);
    element.classList.add('intro-reveal');
  });

  requestAnimationFrame(() => {
    document.documentElement.classList.add('page-loaded');
  });

  const revealElements = document.querySelectorAll(
    '.section-heading, .service-card, .care-visual, .care-copy, .price-card, .booking-copy, .booking-form, .footer-main'
  );

  revealElements.forEach((element, index) => {
    element.style.setProperty('--reveal-order', index % 3);
    element.classList.add('scroll-reveal');
  });

  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.12,
      rootMargin: '0px 0px -35px 0px',
    });

    revealElements.forEach((element) => revealObserver.observe(element));
  } else {
    revealElements.forEach((element) => element.classList.add('is-visible'));
  }
}
