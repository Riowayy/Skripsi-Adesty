(() => {
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const {gsap, ScrollTrigger, SplitText, Lenis, Motion} = window;
  if (!gsap || !ScrollTrigger) return;

  gsap.registerPlugin(ScrollTrigger);
  if (SplitText) gsap.registerPlugin(SplitText);

  let lenis;
  if (Lenis && !prefersReducedMotion) {
    lenis = new Lenis({autoRaf: false, anchors: true});
    lenis.on('scroll', ScrollTrigger.update);

    const syncLenis = (time) => lenis.raf(time * 1000);
    gsap.ticker.add(syncLenis);
    gsap.ticker.lagSmoothing(0);
    window.addEventListener('pagehide', () => {
      gsap.ticker.remove(syncLenis);
      lenis.destroy();
    }, {once: true});
  }

  const hero = document.querySelector('[data-purpose="hero-section"], [data-purpose="hero-banner"]');
  const title = hero?.querySelector('h1, h2');

  if (title && SplitText && !prefersReducedMotion) {
    document.fonts.ready.then(() => {
      SplitText.create(title, {
        type: 'words',
        mask: 'words',
        aria: 'auto',
        autoSplit: true,
        onSplit: (split) => gsap.from(split.words, {
          yPercent: 105,
          autoAlpha: 0,
          duration: 0.72,
          stagger: 0.035,
          ease: 'power3.out',
        }),
      });
    });
  } else if (title) {
    gsap.from(title, {autoAlpha: 0, duration: 0.2, ease: 'none'});
  }

  if (hero) {
    const heroCopy = [...hero.querySelectorAll('p, a[href]')];

    if (prefersReducedMotion || !Motion?.animate) {
      heroCopy.forEach((element, index) => {
        gsap.from(element, {
          autoAlpha: 0,
          y: prefersReducedMotion ? 0 : 14,
          duration: prefersReducedMotion ? 0.2 : 0.62,
          delay: index * (prefersReducedMotion ? 0.03 : 0.08),
          ease: prefersReducedMotion ? 'none' : 'power2.out',
        });
      });
    } else {
      heroCopy.forEach((element, index) => {
        Motion.animate(element, {opacity: [0, 1], y: [14, 0]}, {
          duration: 0.62,
          delay: 0.18 + index * 0.08,
          ease: 'easeOut',
        });
      });
    }
  }

  const revealTargets = document.querySelectorAll([
    '[data-purpose="operating-hours"]',
    '[data-purpose="about-store-banner"]',
    '[data-purpose="store-address"]',
    '[data-purpose="contact-banner"]',
    '[data-purpose="search-and-filters"]',
    '[data-purpose="results-meta"]',
    '[data-purpose="order-form-container"] > article',
    '[data-purpose="order-summary-sidebar"]',
  ].join(','));

  revealTargets.forEach((element) => {
    gsap.from(element, {
      y: prefersReducedMotion ? 0 : 18,
      autoAlpha: 0,
      duration: prefersReducedMotion ? 0.2 : 0.62,
      ease: prefersReducedMotion ? 'none' : 'power2.out',
      scrollTrigger: {trigger: element, start: 'top 88%', once: true},
    });
  });

  document.querySelectorAll('[data-purpose="product-list"], [data-purpose="product-catalog-grid"]').forEach((grid) => {
    const cards = [...grid.querySelectorAll(':scope > article')];
    if (!cards.length) return;

    const homePreview = grid.dataset.purpose === 'product-list';
    gsap.from(cards, {
      y: prefersReducedMotion ? 0 : 20,
      ...(homePreview ? {opacity: 0.8, immediateRender: false} : {autoAlpha: 0}),
      duration: prefersReducedMotion ? 0.2 : 0.58,
      stagger: prefersReducedMotion ? 0.02 : 0.035,
      ease: prefersReducedMotion ? 'none' : 'power2.out',
      scrollTrigger: {trigger: grid, start: 'top 88%', once: true},
    });

    if (!prefersReducedMotion) {
      cards.forEach((card) => {
        const image = card.querySelector('img');
        if (!image) return;

        gsap.fromTo(image, {objectPosition: '50% 42%'}, {
          objectPosition: '50% 58%',
          ease: 'none',
          scrollTrigger: {trigger: card, start: 'top bottom', end: 'bottom top', scrub: true},
        });
      });
    }
  });

  if (!prefersReducedMotion) {
    document.querySelectorAll('[data-customer-parallax]').forEach((visual) => {
      if (visual instanceof HTMLImageElement) {
        gsap.fromTo(visual, {yPercent: -3, scale: 1.08}, {
          yPercent: 3,
          scale: 1.08,
          ease: 'none',
          scrollTrigger: {trigger: visual.closest('section') || visual.parentElement, start: 'top top', end: 'bottom top', scrub: true},
        });
      } else {
        gsap.fromTo(visual, {backgroundPositionY: '44%'}, {
          backgroundPositionY: '56%',
          ease: 'none',
          scrollTrigger: {trigger: visual.closest('section') || visual, start: 'top top', end: 'bottom top', scrub: true},
        });
      }
    });
  }
})();
