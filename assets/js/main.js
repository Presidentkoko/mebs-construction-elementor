(() => {
  'use strict';

  const root = document.documentElement;
  const body = document.body;
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(pointer: fine)').matches;

  const ready = () => {
    requestAnimationFrame(() => root.classList.add('is-ready'));
  };
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', ready, { once: true });
  } else {
    ready();
  }

  const header = document.querySelector('[data-site-header]');
  let previousScroll = window.scrollY;
  let headerTicking = false;
  const updateHeader = () => {
    const current = window.scrollY;
    header?.classList.toggle('is-scrolled', current > 24);
    header?.classList.toggle('is-hidden', current > previousScroll && current > 240 && !body.classList.contains('nav-open'));
    previousScroll = current;
    headerTicking = false;
  };
  window.addEventListener('scroll', () => {
    if (!headerTicking) {
      requestAnimationFrame(updateHeader);
      headerTicking = true;
    }
  }, { passive: true });
  updateHeader();

  const navToggle = document.querySelector('.nav-toggle');
  const menu = document.getElementById('primary-menu');
  const closeMenu = () => {
    body.classList.remove('nav-open');
    navToggle?.setAttribute('aria-expanded', 'false');
  };
  navToggle?.addEventListener('click', () => {
    const open = body.classList.toggle('nav-open');
    navToggle.setAttribute('aria-expanded', String(open));
  });
  menu?.addEventListener('click', (event) => {
    if (event.target.closest('a')) closeMenu();
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeMenu();
  });

  const revealItems = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !reduced) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    revealItems.forEach((item) => observer.observe(item));
  } else {
    revealItems.forEach((item) => item.classList.add('is-visible'));
  }

  const particleHost = document.querySelector('[data-particles]');
  if (particleHost && !reduced && window.innerWidth > 820) {
    const fragment = document.createDocumentFragment();
    for (let index = 0; index < 26; index += 1) {
      const particle = document.createElement('i');
      particle.style.left = `${Math.random() * 100}%`;
      particle.style.top = `${Math.random() * 100}%`;
      particle.style.setProperty('--duration', `${8 + Math.random() * 12}s`);
      particle.style.setProperty('--x', `${-60 + Math.random() * 120}px`);
      particle.style.setProperty('--y', `${-80 + Math.random() * 100}px`);
      fragment.appendChild(particle);
    }
    particleHost.appendChild(fragment);
  }

  const scene = document.querySelector('[data-depth-scene]');
  if (scene && finePointer && !reduced) {
    const hero = scene.closest('[data-hero]');
    hero?.addEventListener('pointermove', (event) => {
      const rect = hero.getBoundingClientRect();
      const x = (event.clientX - rect.left) / rect.width - 0.5;
      const y = (event.clientY - rect.top) / rect.height - 0.5;
      scene.style.transform = `rotateX(${y * -7}deg) rotateY(${x * 9}deg) translate3d(${x * 9}px, ${y * 9}px, 0)`;
    });
    hero?.addEventListener('pointerleave', () => { scene.style.transform = ''; });
  }

  if (!reduced) {
    const media = Array.from(document.querySelectorAll('.parallax-media img'));
    let parallaxTicking = false;
    const updateParallax = () => {
      media.forEach((image) => {
        const rect = image.parentElement.getBoundingClientRect();
        if (rect.bottom > 0 && rect.top < window.innerHeight) {
          const offset = ((rect.top + rect.height / 2) - window.innerHeight / 2) / window.innerHeight;
          image.style.transform = `scale(1.08) translateY(${offset * -24}px)`;
        }
      });
      parallaxTicking = false;
    };
    window.addEventListener('scroll', () => {
      if (!parallaxTicking) { requestAnimationFrame(updateParallax); parallaxTicking = true; }
    }, { passive: true });
    updateParallax();
  }

  if (finePointer && !reduced) {
    document.querySelectorAll('.tilt-card').forEach((card) => {
      card.addEventListener('pointermove', (event) => {
        const rect = card.getBoundingClientRect();
        const rx = ((event.clientY - rect.top) / rect.height - .5) * -5;
        const ry = ((event.clientX - rect.left) / rect.width - .5) * 7;
        card.style.transform = `perspective(700px) rotateX(${rx}deg) rotateY(${ry}deg) translateY(-5px)`;
      });
      card.addEventListener('pointerleave', () => { card.style.transform = ''; });
    });

    const cursor = document.querySelector('.cursor');
    window.addEventListener('pointermove', (event) => {
      if (cursor) cursor.style.transform = `translate3d(${event.clientX}px, ${event.clientY}px, 0) translate(-50%, -50%)`;
    }, { passive: true });
    document.querySelectorAll('a, button, summary, input, textarea, select').forEach((item) => {
      item.addEventListener('pointerenter', () => cursor?.classList.add('is-active'));
      item.addEventListener('pointerleave', () => cursor?.classList.remove('is-active'));
    });
  }

  document.querySelectorAll('[data-contact-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      const required = Array.from(form.querySelectorAll('[required]'));
      const firstInvalid = required.find((field) => !field.checkValidity());
      if (firstInvalid) {
        event.preventDefault();
        firstInvalid.focus();
        firstInvalid.reportValidity();
      }
    });
  });
})();
