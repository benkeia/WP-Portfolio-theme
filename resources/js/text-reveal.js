import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import SplitType from 'split-type';

gsap.registerPlugin(ScrollTrigger);

let splitInstances = [];
let revealTweens = [];

/**
 * Nettoie proprement les instances SplitType et les ScrollTriggers associés
 * sans casser les autres modules GSAP.
 */
export function cleanupTextReveal() {
    revealTweens.forEach(tween => {
        if (tween.scrollTrigger) tween.scrollTrigger.kill();
        tween.kill();
    });
    revealTweens = [];

    splitInstances.forEach(instance => {
        if (instance && typeof instance.revert === 'function') {
            try {
                instance.revert();
            } catch (e) {
                // Ignore if element was already detached
            }
        }
    });
    splitInstances = [];
}

/**
 * Initialise le reveal progressif au scroll, scopé au conteneur Barba actif.
 */
export function initTextReveal(scope = document) {
    cleanupTextReveal();
    if (!scope) return;

    const elements = scope.querySelectorAll('.reveal-type');
    if (elements.length === 0) return;

    elements.forEach(el => {
        const bg = el.dataset.bgColor || '#525252';
        const fg = el.dataset.fgColor || '#ffffff';

        const split = new SplitType(el, { types: 'words, chars' });
        splitInstances.push(split);

        if (!split.chars || split.chars.length === 0) return;

        const tween = gsap.fromTo(split.chars,
            { color: bg },
            {
                color: fg,
                duration: 0.3,
                stagger: 0.02,
                scrollTrigger: {
                    trigger: el,
                    start: 'top 80%',
                    end: 'top 20%',
                    scrub: true,
                    markers: false,
                },
            }
        );
        revealTweens.push(tween);
    });
}
