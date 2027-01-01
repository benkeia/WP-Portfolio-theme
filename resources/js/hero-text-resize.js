import fitty from 'fitty';

let fittyInstances = [];

export function cleanupFitty() {
    fittyInstances.forEach(instance => {
        if (instance && typeof instance.unsubscribe === 'function') {
            try {
                instance.unsubscribe();
            } catch (e) {
                // Ignore if element was already detached
            }
        }
    });
    fittyInstances = [];
}

/**
 * Initialise Fitty uniquement sur le conteneur actif (évite de cibler
 * l'ancien container Barba encore présent dans le DOM pendant le swap).
 */
export function initHeroTextResize(scope = document) {
    cleanupFitty();
    if (!scope) return;

    const nameElement = scope.querySelector('#name-element');
    if (nameElement) {
        fittyInstances.push(fitty(nameElement, {
            minSize: 24,
            maxSize: 220,
            multiLine: false,
            observeMutations: false,
        }));
    }

    const projectTitleElement = scope.querySelector('#project-title-element');
    if (projectTitleElement) {
        fittyInstances.push(fitty(projectTitleElement, {
            minSize: 32,
            maxSize: 120,
            multiLine: false,
            observeMutations: false,
        }));
    }
}
