import barba from "@barba/core";
import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { initTypewriter } from "./typewritter.js";
import { initHeroTextResize, cleanupFitty } from "./hero-text-resize.js";
import { initTextReveal, cleanupTextReveal } from "./text-reveal.js";
import { initGallery, cleanupGallery } from "./gallery.js";
import { initAboutReveal, cleanupAboutReveal } from "./about-reveal.js";
import { initProjectFilters } from "./project-filters.js";

// --- CONFIG ---
const TRANSITION_EL = ".tt-page-transition";
const ITEM_CLASS = ".tt-ptr-item";
const GRID_ROWS = 4;
const GRID_COLS = 6;
const ITEM_COUNT = GRID_ROWS * GRID_COLS; // 24 tuiles GPU au lieu de 72

// --- STATE ---
let legoSimulationInstance = null;
let legoLoading = false;
let legoObserver = null;
let legoTimer = null;

// --- HELPERS ---
function ensureGridOverlay() {
  const container = document.querySelector(TRANSITION_EL);
  if (!container) return [];
  if (container.childElementCount !== ITEM_COUNT) {
    container.textContent = "";
    const frag = document.createDocumentFragment();
    for (let i = 0; i < ITEM_COUNT; i++) {
      const div = document.createElement("div");
      div.className = "tt-ptr-item";
      frag.appendChild(div);
    }
    container.appendChild(frag);
  }
  return container.querySelectorAll(ITEM_CLASS);
}

function updateActiveMenu(nextUrl) {
  let currentPath = "/";
  try {
    currentPath = new URL(nextUrl).pathname.replace(/\/$/, "") || "/";
  } catch {
    return;
  }

  document.querySelectorAll('#primary-navigation .menu-item a').forEach(link => {
    try {
      const linkPath = new URL(link.href, window.location.origin).pathname.replace(/\/$/, "") || "/";
      const parentLi = link.closest('.menu-item');
      if (parentLi) {
        parentLi.classList.toggle('current-menu-item', linkPath === currentPath);
      }
    } catch {
      // Ignore non-HTTP links (mailto:, tel:, etc.)
    }
  });
}

function removeLoader() {
  const loader = document.querySelector('.site-loader');
  if (loader) loader.remove();
}

function loadLegoSimulation(container) {
  if (!container || legoSimulationInstance || legoLoading) return;

  const conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
  if (conn && (conn.saveData || conn.effectiveType === '2g' || conn.effectiveType === 'slow-2g')) {
    return;
  }

  legoLoading = true;
  import("./lego-scene.js")
    .then(({ LegoSimulation }) => {
      requestAnimationFrame(() => {
        if (!document.body.contains(container)) {
          legoLoading = false;
          return;
        }
        legoSimulationInstance = new LegoSimulation(container);
        window.legoSimulation = legoSimulationInstance;
        legoLoading = false;
      });
    })
    .catch(err => {
      console.error('[Lego] Failed to load:', err);
      legoLoading = false;
    });
}

function initLegoSceneIfNeeded(scope = document) {
  if (!scope) return;
  const container = scope.querySelector('#lego-canvas-container');
  if (!container || legoSimulationInstance || legoLoading) return;

  if (legoObserver) {
    legoObserver.disconnect();
    legoObserver = null;
  }

  if ('IntersectionObserver' in window) {
    legoObserver = new IntersectionObserver((entries, observer) => {
      if (entries.some(entry => entry.isIntersecting)) {
        observer.disconnect();
        legoObserver = null;
        loadLegoSimulation(container);
      }
    }, { rootMargin: '250px 0px' });
    legoObserver.observe(container);
  } else {
    loadLegoSimulation(container);
  }
}

function scheduleLegoInit(scope = document, delay = 250) {
  if (legoTimer) clearTimeout(legoTimer);
  legoTimer = setTimeout(() => {
    legoTimer = null;
    if ('requestIdleCallback' in window) {
      requestIdleCallback(() => initLegoSceneIfNeeded(scope), { timeout: 2500 });
    } else {
      initLegoSceneIfNeeded(scope);
    }
  }, delay);
}

function destroyLegoScene() {
  if (legoTimer) {
    clearTimeout(legoTimer);
    legoTimer = null;
  }
  if (legoObserver) {
    legoObserver.disconnect();
    legoObserver = null;
  }
  if (legoSimulationInstance) {
    legoSimulationInstance.destroy();
    legoSimulationInstance = null;
    window.legoSimulation = null;
  }
}

function initPageFeatures(scope = document) {
  try { initTypewriter(); } catch (e) { console.warn('[Page] initTypewriter error:', e); }
  try { initGallery(); } catch (e) { console.warn('[Page] initGallery error:', e); }
  try { initAboutReveal(); } catch (e) { console.warn('[Page] initAboutReveal error:', e); }
  try { initProjectFilters(scope); } catch (e) { console.warn('[Page] initProjectFilters error:', e); }
  try { if (window.initMenuToggle) window.initMenuToggle(); } catch (e) { console.warn('[Page] initMenuToggle error:', e); }
}

function initFittyWhenReady(scope = document) {
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(() => {
      if (document.body.contains(scope)) {
        initHeroTextResize(scope);
      }
    });
  } else {
    initHeroTextResize(scope);
  }
}

// --- GUARD (Hostinger / LiteSpeed Cache) ---
if (!window.__barbaInitialized) {
  window.__barbaInitialized = true;

  ensureGridOverlay();
  updateActiveMenu(window.location.href);

  // --- MOBILE (pas de transition grille, légèreté max) ---
  function initMobileFeatures() {
    removeLoader();
    initFittyWhenReady(document);
    initTextReveal(document);
    initPageFeatures(document);
  }

  if (window.innerWidth < 768) {
    if (document.readyState === 'loading') {
      document.addEventListener("DOMContentLoaded", initMobileFeatures, { once: true });
    } else {
      initMobileFeatures();
    }
  } else {
    // --- DESKTOP (Barba SPA avec grille GPU 6x4) ---
    barba.init({
      debug: false,
      timeout: 7000,

      prevent: ({ el }) => {
        return el.classList.contains('no-barba') || Boolean(el.closest('#wpadminbar'));
      },

      transitions: [{
        name: "grid-transition",

        once(data) {
          initFittyWhenReady(data.next.container);
          initTextReveal(data.next.container);
          initPageFeatures(data.next.container);

          const tl = gsap.timeline({
            onComplete: () => {
              removeLoader();
              ScrollTrigger.refresh();
              scheduleLegoInit(data.next.container, 250);
            }
          });

          const loader = document.querySelector('.site-loader');
          if (loader) {
            tl.to(loader, { duration: 0.45, autoAlpha: 0, ease: "power2.out" });
          }

          tl.from('header', { y: -14, autoAlpha: 0, duration: 0.5, ease: "power3.out", clearProps: 'transform,opacity,visibility' }, loader ? "-=0.3" : 0);

          if (data.next.namespace === 'home') {
            const titleTarget = data.next.container.querySelector('#name-element')?.parentNode;
            const metas = data.next.container.querySelectorAll('#typewriter, .grid p');
            if (titleTarget) {
              tl.fromTo(titleTarget, { y: 30, autoAlpha: 0 }, { y: 0, autoAlpha: 1, duration: 0.65, ease: "power3.out", clearProps: 'transform' }, "-=0.35");
            }
            if (metas.length > 0) {
              tl.fromTo(metas, { y: 16, autoAlpha: 0 }, { y: 0, autoAlpha: 1, duration: 0.45, stagger: 0.08, ease: "power2.out", clearProps: 'transform' }, "-=0.45");
            }
          } else {
            tl.fromTo(data.next.container, { y: 18, autoAlpha: 0 }, { y: 0, autoAlpha: 1, duration: 0.45, ease: "power2.out", clearProps: 'transform' }, "-=0.3");
          }
        },

        beforeLeave() {
          try { destroyLegoScene(); } catch (e) { console.warn('[Barba] destroyLegoScene error:', e); }
          try { cleanupTextReveal(); } catch (e) { console.warn('[Barba] cleanupTextReveal error:', e); }
          try { cleanupGallery(); } catch (e) { console.warn('[Barba] cleanupGallery error:', e); }
          try { cleanupAboutReveal(); } catch (e) { console.warn('[Barba] cleanupAboutReveal error:', e); }
        },

        leave() {
          const items = ensureGridOverlay();
          const container = document.querySelector(TRANSITION_EL);
          if (!container || items.length === 0) return Promise.resolve();

          gsap.killTweensOf(items);
          gsap.set(container, { display: "grid" });
          gsap.set(items, { opacity: 0 });

          return gsap.to(items, {
            opacity: 1,
            stagger: { amount: 0.16, from: "random", grid: [GRID_ROWS, GRID_COLS] },
            duration: 0.18,
            ease: "power2.out",
            onComplete: () => {
              try { cleanupFitty(); } catch (e) { console.warn('[Barba] cleanupFitty error:', e); }
            }
          });
        },

        beforeEnter(data) {
          gsap.set(data.current.container, { display: "none" });
          updateActiveMenu(data.next.url.href);
          // Scroll instantané (évite un smooth-scroll lent derrière le rideau)
          window.scrollTo({ top: 0, behavior: 'instant' });
          gsap.set(data.next.container, { autoAlpha: 1, y: 16 });
        },

        enter(data) {
          const items = ensureGridOverlay();
          const container = document.querySelector(TRANSITION_EL);
          const tl = gsap.timeline();

          if (container && items.length > 0) {
            gsap.killTweensOf(items);
            tl.to(items, {
              opacity: 0,
              stagger: { amount: 0.14, from: "random", grid: [GRID_ROWS, GRID_COLS] },
              duration: 0.18,
              ease: "power2.in",
              onComplete: () => gsap.set(container, { display: "none" })
            });
          }

          tl.to(data.next.container, {
            y: 0,
            duration: 0.35,
            ease: "power3.out",
            clearProps: "transform"
          }, "-=0.14");

          return tl;
        },

        after(data) {
          initFittyWhenReady(data.next.container);
          try { initTextReveal(data.next.container); } catch (e) { console.warn('[Barba] initTextReveal error:', e); }
          initPageFeatures(data.next.container);

          // Un seul refresh ScrollTrigger après le rendu complet
          requestAnimationFrame(() => ScrollTrigger.refresh());
          scheduleLegoInit(data.next.container, 150);
        }
      }]
    });
  }
}
