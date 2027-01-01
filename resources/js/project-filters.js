import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

/**
 * Système de filtrage & tri dynamique pour l'archive Projets.
 *
 * - Correspondance exacte des classes / data-attributes (fix du bug .includes)
 * - Tri réel par année (ACF `annee`) + date de publication, nom A-Z / Z-A, ou ordre manuel WP
 * - Compteurs dynamiques sur chaque filtre selon l'autre filtre actif
 * - État vide propre + bouton Réinitialiser
 * - Persistance dans l'URL (?domaine=...&tech=...&tri=...)
 * - Compatible transitions SPA Barba.js
 */
class ProjectFilters {
    constructor(container = document) {
        this.root = container;
        this.grid = container.querySelector('#projects-grid');
        this.countEl = container.querySelector('#projects-count');
        this.emptyEl = container.querySelector('#projects-empty');
        this.resetBtn = container.querySelector('#projects-reset-btn');
        this.resetInlineBtns = container.querySelectorAll('[data-reset-filters]');
        this.filterBtns = container.querySelectorAll('.filter-btn');

        if (!this.grid || this.filterBtns.length === 0) return;
        if (this.grid.dataset.filtersBound === 'true') return;
        this.grid.dataset.filtersBound = 'true';

        this.allProjects = Array.from(this.grid.querySelectorAll('.project-card'));
        this.activeFilters = {
            domaine: '*',
            technologie: '*'
        };
        this.currentSort = 'date-desc';
        this.isAnimating = false;
        this.prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        this.init();
    }

    init() {
        // Hydrater les filtres depuis les query params de l'URL si présents
        const params = new URLSearchParams(window.location.search);
        const urlDomaine = params.get('domaine');
        const urlTech = params.get('tech');
        const urlSort = params.get('tri');

        if (urlDomaine && this.hasButton('domaine', urlDomaine)) {
            this.activeFilters.domaine = urlDomaine;
        }
        if (urlTech && this.hasButton('technologie', urlTech)) {
            this.activeFilters.technologie = urlTech;
        }
        if (urlSort && this.root.querySelector(`[data-sort="${urlSort}"]`)) {
            this.currentSort = urlSort;
        }

        // Brancher les clics sur les filtres & tris
        this.filterBtns.forEach(btn => {
            btn.addEventListener('click', (e) => this.handleFilterClick(e));
        });

        // Brancher les boutons Réinitialiser
        if (this.resetBtn) {
            this.resetBtn.addEventListener('click', () => this.resetAll());
        }
        this.resetInlineBtns.forEach(btn => {
            btn.addEventListener('click', () => this.resetAll());
        });

        this.syncActiveButtons();
        this.updateDynamicCounts();
        this.updateResetVisibility();
        this.updateIndicators(false);

        // Recalculer les barres si la fenêtre change de taille ou après chargement des fonts
        this.handleResize = () => {
            if (!this.grid.isConnected) {
                window.removeEventListener('resize', this.handleResize);
                return;
            }
            this.updateIndicators(false);
        };
        window.addEventListener('resize', this.handleResize);
        requestAnimationFrame(() => this.updateIndicators(false));
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(() => this.updateIndicators(false));
        }

        // Application initiale sans animation de sortie
        const initialProjects = this.getFilteredAndSortedProjects();
        this.applyDomOrder(initialProjects);
        this.updateResultUI(initialProjects.length);
    }

    updateIndicators(animate = true) {
        this.positionIndicator('domaine', animate);
        this.positionIndicator('sort', animate);
    }

    positionIndicator(groupName, animate = true) {
        const group = this.root.querySelector(`[data-filter-group="${groupName}"]`);
        const indicator = this.root.querySelector(`[data-indicator="${groupName}"]`);
        if (!group || !indicator) return;

        const activeBtn = group.querySelector('.filter-btn.active');
        if (!activeBtn) {
            gsap.set(indicator, { opacity: 0 });
            return;
        }

        const groupRect = group.getBoundingClientRect();
        const btnRect = activeBtn.getBoundingClientRect();
        const x = btnRect.left - groupRect.left;
        const y = btnRect.bottom - groupRect.bottom; // gère le retour à la ligne sur mobile
        const width = btnRect.width;

        if (!animate || this.prefersReducedMotion) {
            gsap.set(indicator, { x, y, width, opacity: 1 });
        } else {
            gsap.to(indicator, {
                x,
                y,
                width,
                opacity: 1,
                duration: 0.35,
                ease: 'power3.out',
                overwrite: 'auto'
            });
        }
    }

    hasButton(type, value) {
        return Boolean(this.root.querySelector(`[data-type="${type}"][data-filter="${value}"]`));
    }

    getProjectTerms(project, attr) {
        const raw = (project.getAttribute(attr) || '').trim();
        return raw ? raw.split(',').filter(Boolean) : [];
    }

    matchesFilter(project, type, value) {
        if (value === '*') return true;
        const attr = type === 'domaine' ? 'data-domaines' : 'data-techs';
        return this.getProjectTerms(project, attr).includes(value);
    }

    shouldShowProject(project) {
        return (
            this.matchesFilter(project, 'domaine', this.activeFilters.domaine) &&
            this.matchesFilter(project, 'technologie', this.activeFilters.technologie)
        );
    }

    getFilteredAndSortedProjects() {
        const visible = this.allProjects.filter(project => this.shouldShowProject(project));

        visible.sort((a, b) => {
            if (this.currentSort === 'date-desc' || this.currentSort === 'date-asc') {
                const dir = this.currentSort === 'date-desc' ? -1 : 1;
                const yearA = parseInt(a.getAttribute('data-sort-year'), 10) || 0;
                const yearB = parseInt(b.getAttribute('data-sort-year'), 10) || 0;
                if (yearA !== yearB) return (yearA - yearB) * dir;

                const tsA = parseInt(a.getAttribute('data-sort-date'), 10) || 0;
                const tsB = parseInt(b.getAttribute('data-sort-date'), 10) || 0;
                return (tsA - tsB) * dir;
            }

            if (this.currentSort === 'title-asc' || this.currentSort === 'title-desc') {
                const dir = this.currentSort === 'title-asc' ? 1 : -1;
                const titleA = (a.getAttribute('data-sort-title') || '').trim();
                const titleB = (b.getAttribute('data-sort-title') || '').trim();
                return titleA.localeCompare(titleB, 'fr', { sensitivity: 'base' }) * dir;
            }

            // 'order' = ordre manuel défini dans WordPress
            const idxA = parseInt(a.getAttribute('data-original-index'), 10) || 0;
            const idxB = parseInt(b.getAttribute('data-original-index'), 10) || 0;
            return idxA - idxB;
        });

        return visible;
    }

    handleFilterClick(e) {
        if (this.isAnimating) return;

        const btn = e.currentTarget;
        const sortValue = btn.getAttribute('data-sort');
        const filterType = btn.getAttribute('data-type');
        const filterValue = btn.getAttribute('data-filter');

        if (sortValue) {
            if (this.currentSort === sortValue) return;
            this.currentSort = sortValue;
        } else if (filterType && filterValue) {
            // Re-cliquer sur un filtre actif (hors "*") le réinitialise vers "*"
            if (this.activeFilters[filterType] === filterValue && filterValue !== '*') {
                this.activeFilters[filterType] = '*';
            } else if (this.activeFilters[filterType] === filterValue) {
                return;
            } else {
                this.activeFilters[filterType] = filterValue;
            }
        }

        this.syncActiveButtons();
        this.updateUrl();
        this.updateDynamicCounts();
        this.updateResetVisibility();
        this.updateIndicators(true);
        this.applyFilters();
    }

    resetAll() {
        if (this.isAnimating) return;

        this.activeFilters = {
            domaine: '*',
            technologie: '*'
        };
        this.currentSort = 'date-desc';

        this.syncActiveButtons();
        this.updateUrl();
        this.updateDynamicCounts();
        this.updateResetVisibility();
        this.updateIndicators(true);
        this.applyFilters();
    }

    syncActiveButtons() {
        this.root.querySelectorAll('[data-type="domaine"]').forEach(btn => {
            const active = btn.getAttribute('data-filter') === this.activeFilters.domaine;
            btn.classList.toggle('active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        this.root.querySelectorAll('[data-type="technologie"]').forEach(btn => {
            const active = btn.getAttribute('data-filter') === this.activeFilters.technologie;
            btn.classList.toggle('active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        this.root.querySelectorAll('[data-sort]').forEach(btn => {
            const active = btn.getAttribute('data-sort') === this.currentSort;
            btn.classList.toggle('active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    }

    updateDynamicCounts() {
        ['domaine', 'technologie'].forEach(type => {
            const otherType = type === 'domaine' ? 'technologie' : 'domaine';
            const otherValue = this.activeFilters[otherType];
            const subset = this.allProjects.filter(p => this.matchesFilter(p, otherType, otherValue));

            this.root.querySelectorAll(`[data-type="${type}"]`).forEach(btn => {
                const value = btn.getAttribute('data-filter');
                const count = value === '*'
                    ? subset.length
                    : subset.filter(p => this.matchesFilter(p, type, value)).length;

                const badge = btn.querySelector('.count');
                if (badge) badge.textContent = String(count);

                btn.classList.toggle('is-empty', value !== '*' && count === 0);
            });
        });
    }

    updateResetVisibility() {
        const isDirty = (
            this.activeFilters.domaine !== '*' ||
            this.activeFilters.technologie !== '*' ||
            this.currentSort !== 'date-desc'
        );
        if (this.resetBtn) {
            this.resetBtn.classList.toggle('hidden', !isDirty);
        }
    }

    updateUrl() {
        const url = new URL(window.location.href);
        if (this.activeFilters.domaine !== '*') {
            url.searchParams.set('domaine', this.activeFilters.domaine);
        } else {
            url.searchParams.delete('domaine');
        }
        if (this.activeFilters.technologie !== '*') {
            url.searchParams.set('tech', this.activeFilters.technologie);
        } else {
            url.searchParams.delete('tech');
        }
        if (this.currentSort !== 'date-desc') {
            url.searchParams.set('tri', this.currentSort);
        } else {
            url.searchParams.delete('tri');
        }
        window.history.replaceState({}, '', url.toString());
    }

    updateResultUI(visibleCount) {
        if (this.countEl) {
            const total = this.allProjects.length;
            if (visibleCount === total) {
                this.countEl.textContent = `${total} ${total > 1 ? 'projets affichés' : 'projet affiché'}`;
            } else {
                this.countEl.textContent = `${visibleCount} ${visibleCount > 1 ? 'projets' : 'projet'} sur ${total}`;
            }
        }

        if (this.emptyEl) {
            this.emptyEl.classList.toggle('hidden', visibleCount > 0);
        }
        this.grid.classList.toggle('hidden', visibleCount === 0);
    }

    applyDomOrder(visibleProjects) {
        this.allProjects.forEach(p => {
            p.style.display = 'none';
        });
        visibleProjects.forEach(p => {
            p.style.display = '';
            this.grid.appendChild(p);
        });
    }

    applyFilters() {
        const visibleProjects = this.getFilteredAndSortedProjects();

        if (this.prefersReducedMotion) {
            this.applyDomOrder(visibleProjects);
            this.updateResultUI(visibleProjects.length);
            if (ScrollTrigger) ScrollTrigger.refresh();
            return;
        }

        this.animateReorganize(visibleProjects);
    }

    animateReorganize(visibleProjects) {
        this.isAnimating = true;
        const currentVisible = this.allProjects.filter(p => p.style.display !== 'none');

        const finish = () => {
            this.isAnimating = false;
            if (visibleProjects.length > 0) {
                gsap.set(visibleProjects, { clearProps: 'opacity,transform' });
            }
            if (ScrollTrigger) ScrollTrigger.refresh();
        };

        const revealNext = () => {
            this.applyDomOrder(visibleProjects);
            this.updateResultUI(visibleProjects.length);

            if (visibleProjects.length === 0) {
                finish();
                return;
            }

            gsap.fromTo(visibleProjects,
                { opacity: 0, y: 18, scale: 0.97 },
                {
                    opacity: 1,
                    y: 0,
                    scale: 1,
                    duration: 0.35,
                    stagger: { amount: 0.16, from: 'start' },
                    ease: 'power2.out',
                    onComplete: finish
                }
            );
        };

        if (currentVisible.length === 0) {
            revealNext();
            return;
        }

        gsap.to(currentVisible, {
            opacity: 0,
            y: -12,
            scale: 0.97,
            duration: 0.2,
            stagger: { amount: 0.08, from: 'start' },
            ease: 'power2.in',
            onComplete: revealNext
        });
    }
}

export function initProjectFilters(container = document) {
    if (!container) return null;
    if (!container.querySelector('#projects-grid')) return null;
    return new ProjectFilters(container);
}

export default ProjectFilters;
