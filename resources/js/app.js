import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

// Enregistrement centralisé des plugins GSAP (singleton partagé).
gsap.registerPlugin(ScrollTrigger);

import './page-transition.js';
import './keypad-404.js';
import { initProjectFilters } from './project-filters.js';

function handleMenuDisplay() {
    const mainNavigation = document.getElementById('primary-navigation');
    if (!mainNavigation) return;
    if (window.innerWidth >= 768) {
        mainNavigation.classList.remove('hidden');
    } else {
        mainNavigation.classList.add('hidden');
    }
}

function initMenuToggle() {
    const mainNavigation = document.getElementById('primary-navigation');
    const mainNavigationToggle = document.getElementById('primary-menu-toggle');
    const mainNavigationClose = document.getElementById('primary-menu-close');

    if (mainNavigation && mainNavigationToggle) {
        mainNavigationToggle.onclick = (e) => {
            e.preventDefault();
            if (window.innerWidth < 768) {
                mainNavigation.classList.remove('hidden');
                mainNavigation.classList.add('flex');
            }
        };
    }

    if (mainNavigation && mainNavigationClose) {
        mainNavigationClose.onclick = (e) => {
            e.preventDefault();
            mainNavigation.classList.add('hidden');
            mainNavigation.classList.remove('flex');
        };
    }

    handleMenuDisplay();
}

window.addEventListener('resize', handleMenuDisplay, { passive: true });
window.initMenuToggle = initMenuToggle;

// Sécurité ultime (au cas où un script bloque) : garantit que la page est visible après 2.5s.
window.addEventListener('load', () => {
    initMenuToggle();
    initProjectFilters(document);

    setTimeout(() => {
        const loader = document.querySelector('.site-loader');
        if (loader) loader.remove();

        const gridContainer = document.querySelector('.tt-page-transition');
        if (gridContainer) gridContainer.style.display = 'none';

        const barbaContainer = document.querySelector('[data-barba="container"]');
        if (barbaContainer) {
            barbaContainer.style.opacity = '1';
            barbaContainer.style.visibility = 'visible';
        }
    }, 2500);
}, { once: true });
