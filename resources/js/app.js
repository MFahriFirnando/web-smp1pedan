/**
 * Public site and admin CMS behaviours (Frontend UI/UX PRD §9, §11).
 *
 * Progressive enhancement only: every feature degrades gracefully —
 * navigation, forms, and content remain fully usable without JavaScript.
 * Vanilla JS keeps the bundle small; no animation libraries are used.
 */

/* Mark the document as JS-enhanced so CSS can opt into reveal states
 * without hiding content when JavaScript is unavailable. */
document.documentElement.classList.add('js');

/**
 * Lock body scroll while an overlay (drawer, lightbox) is open.
 * @param {boolean} lock
 */
function lockScroll(lock) {
    document.body.classList.toggle('overflow-hidden', lock);
}

/**
 * Keep keyboard focus inside a container while it is open.
 * @param {HTMLElement} container
 * @returns {() => void} disposer that removes the listener
 */
function trapFocus(container) {
    const selector = [
        'a[href]',
        'button:not([disabled])',
        'input:not([disabled])',
        'select:not([disabled])',
        'textarea:not([disabled])',
        '[tabindex]:not([tabindex="-1"])',
    ].join(',');

    const handler = (event) => {
        if (event.key !== 'Tab') {
            return;
        }

        const focusable = Array.from(container.querySelectorAll(selector)).filter(
            (el) => el.offsetParent !== null || el === document.activeElement
        );

        if (focusable.length === 0) {
            return;
        }

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    };

    container.addEventListener('keydown', handler);

    return () => container.removeEventListener('keydown', handler);
}

/**
 * Mobile navigation drawer with a backdrop, scroll containment, Escape
 * support, focus trapping, and focus restoration (PRD §8.1, §11).
 */
function initDrawer() {
    const toggle = document.querySelector('[data-drawer-toggle]');
    const drawer = document.querySelector('[data-drawer]');

    if (!toggle || !drawer) {
        return;
    }

    const closeBtn = drawer.querySelector('[data-drawer-close]');

    /* A quiet backdrop that closes the drawer on click. */
    const backdrop = document.createElement('div');
    backdrop.className =
        'fixed inset-0 z-40 hidden bg-brand-900/40 opacity-0 transition-opacity duration-200';
    backdrop.setAttribute('aria-hidden', 'true');
    drawer.parentElement?.appendChild(backdrop);

    let releaseTrap = null;

    const open = () => {
        drawer.classList.remove('hidden');
        drawer.classList.add('flex');
        backdrop.classList.remove('hidden');
        requestAnimationFrame(() => backdrop.classList.add('opacity-100'));
        toggle.setAttribute('aria-expanded', 'true');
        lockScroll(true);
        releaseTrap = trapFocus(drawer);
        (closeBtn ?? drawer).focus();
    };

    const close = () => {
        drawer.classList.add('hidden');
        drawer.classList.remove('flex');
        backdrop.classList.remove('opacity-100');
        backdrop.classList.add('opacity-0');
        /* Wait for the fade before hiding the backdrop. */
        window.setTimeout(() => backdrop.classList.add('hidden'), 200);
        toggle.setAttribute('aria-expanded', 'false');
        lockScroll(false);
        releaseTrap?.();
        releaseTrap = null;
        toggle.focus();
    };

    toggle.addEventListener('click', () => {
        drawer.classList.contains('hidden') ? open() : close();
    });

    closeBtn?.addEventListener('click', close);
    backdrop.addEventListener('click', close);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !drawer.classList.contains('hidden')) {
            close();
        }
    });
}

/**
 * Desktop navigation dropdowns (PRD §8.1): pointer, click/tap, and
 * keyboard operation with visible expanded states. Hover opens the menu
 * for pointer users; Enter/Space and click toggle it for everyone.
 */
function initDropdowns() {
    document.querySelectorAll('[data-dropdown]').forEach((wrapper) => {
        const button = wrapper.querySelector('[data-dropdown-button]');
        const panel = wrapper.querySelector('[data-dropdown-panel]');

        if (!button || !panel) {
            return;
        }

        const setState = (open) => {
            button.setAttribute('aria-expanded', String(open));
            panel.classList.toggle('invisible', !open);
            panel.classList.toggle('opacity-0', !open);
            panel.classList.toggle('visible', open);
            panel.classList.toggle('opacity-100', open);
            wrapper.classList.toggle('is-open', open);
        };

        setState(false);

        /* Pointer intent: open on hover, close when the pointer leaves. */
        wrapper.addEventListener('mouseenter', () => setState(true));
        wrapper.addEventListener('mouseleave', () => setState(false));

        /* Click/tap and keyboard activation toggle the menu. */
        button.addEventListener('click', () => {
            const open = button.getAttribute('aria-expanded') === 'true';
            setState(!open);
        });

        /* Escape closes the menu and returns focus to its trigger. */
        wrapper.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
                setState(false);
                button.focus();
            }
        });

        /* Close when focus or pointer moves away from the wrapper. */
        wrapper.addEventListener('focusout', (event) => {
            if (!wrapper.contains(event.relatedTarget)) {
                setState(false);
            }
        });
    });

    /* Clicking anywhere else closes open menus. */
    document.addEventListener('click', (event) => {
        document.querySelectorAll('[data-dropdown]').forEach((wrapper) => {
            if (!wrapper.contains(event.target)) {
                const button = wrapper.querySelector('[data-dropdown-button]');
                button?.setAttribute('aria-expanded', 'false');
                const panel = wrapper.querySelector('[data-dropdown-panel]');
                panel?.classList.add('invisible', 'opacity-0');
                panel?.classList.remove('visible', 'opacity-100');
                wrapper.classList.remove('is-open');
            }
        });
    });
}

/**
 * Gallery lightbox (PRD §8.6, §11): full-size overlay with previous/next
 * navigation, captions, keyboard support, focus trapping, focus
 * restoration, and body scroll locking.
 */
function initLightbox() {
    const items = Array.from(document.querySelectorAll('[data-lightbox]'));

    if (items.length === 0) {
        return;
    }

    const overlay = document.createElement('div');
    overlay.className =
        'fixed inset-0 z-50 hidden items-center justify-center bg-brand-900/95 p-4 opacity-0 transition-opacity duration-200 sm:p-8';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', 'Pratinjau gambar galeri');
    overlay.innerHTML = `
        <button type="button" data-lightbox-close
            class="absolute end-4 top-4 z-10 rounded-lg bg-white/10 p-2.5 text-white transition-colors duration-150 hover:bg-white/20"
            aria-label="Tutup pratinjau">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path d="M18 6 6 18M6 6l12 12" />
            </svg>
        </button>
        <button type="button" data-lightbox-prev
            class="absolute start-2 top-1/2 z-10 -translate-y-1/2 rounded-lg bg-white/10 p-2.5 text-white transition-colors duration-150 hover:bg-white/20 sm:start-4"
            aria-label="Gambar sebelumnya">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path d="m15 18-6-6 6-6" />
            </svg>
        </button>
        <button type="button" data-lightbox-next
            class="absolute end-2 top-1/2 z-10 -translate-y-1/2 rounded-lg bg-white/10 p-2.5 text-white transition-colors duration-150 hover:bg-white/20 sm:end-4"
            aria-label="Gambar berikutnya">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path d="m9 18 6-6-6-6" />
            </svg>
        </button>
        <figure class="flex max-h-full max-w-5xl flex-col items-center">
            <img data-lightbox-image src="" alt=""
                class="max-h-[80vh] w-auto max-w-full rounded-lg object-contain" />
            <figcaption class="mt-4 flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-center text-sm text-sand-200">
                <span data-lightbox-caption></span>
                <span data-lightbox-counter class="text-xs tabular-nums text-sand-300"></span>
            </figcaption>
        </figure>
    `;

    document.body.appendChild(overlay);

    const image = overlay.querySelector('[data-lightbox-image]');
    const caption = overlay.querySelector('[data-lightbox-caption]');
    const counter = overlay.querySelector('[data-lightbox-counter]');
    const closeBtn = overlay.querySelector('[data-lightbox-close]');
    const prevBtn = overlay.querySelector('[data-lightbox-prev]');
    const nextBtn = overlay.querySelector('[data-lightbox-next]');

    const slides = items.map((item) => {
        const img = item.querySelector('img');

        return {
            src: item.getAttribute('data-lightbox') || img?.getAttribute('src') || '',
            alt: img?.getAttribute('alt') || 'Gambar galeri',
            caption: item.getAttribute('data-lightbox-caption') ?? '',
            trigger: item,
        };
    });

    let current = 0;
    let releaseTrap = null;

    const render = () => {
        const slide = slides[current];
        image.setAttribute('src', slide.src);
        image.setAttribute('alt', slide.alt);
        caption.textContent = slide.caption;
        counter.textContent = `${current + 1} / ${slides.length}`;

        const multiple = slides.length > 1;
        prevBtn.classList.toggle('hidden', !multiple);
        nextBtn.classList.toggle('hidden', !multiple);
    };

    const show = (index) => {
        current = (index + slides.length) % slides.length;
        render();
    };

    const open = (index) => {
        show(index);
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        requestAnimationFrame(() => overlay.classList.add('opacity-100'));
        lockScroll(true);
        releaseTrap = trapFocus(overlay);
        closeBtn.focus();
    };

    const close = () => {
        overlay.classList.remove('opacity-100');
        overlay.classList.add('opacity-0');
        overlay.classList.remove('flex');
        overlay.classList.add('hidden');
        lockScroll(false);
        releaseTrap?.();
        releaseTrap = null;
        slides[current]?.trigger.focus();
    };

    items.forEach((item, index) => {
        item.addEventListener('click', (event) => {
            event.preventDefault();
            open(index);
        });
    });

    closeBtn.addEventListener('click', close);
    prevBtn.addEventListener('click', () => show(current - 1));
    nextBtn.addEventListener('click', () => show(current + 1));

    /* Clicking the backdrop (but not the figure) closes the preview. */
    overlay.addEventListener('click', (event) => {
        if (event.target === overlay) {
            close();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (overlay.classList.contains('hidden')) {
            return;
        }

        if (event.key === 'Escape') {
            close();
        } else if (event.key === 'ArrowLeft') {
            show(current - 1);
        } else if (event.key === 'ArrowRight') {
            show(current + 1);
        }
    });
}

/**
 * Share controls (PRD §8.5): native share when available, clipboard
 * fallback otherwise, with visible button feedback.
 */
function initShare() {
    document.querySelectorAll('[data-share]').forEach((button) => {
        button.addEventListener('click', async () => {
            const url = button.getAttribute('data-share') || window.location.href;
            const title = button.getAttribute('data-share-title') || document.title;

            if (navigator.share) {
                try {
                    await navigator.share({ title, url });
                    return;
                } catch {
                    // Fall through to clipboard.
                }
            }

            try {
                await navigator.clipboard.writeText(url);
                const original = button.textContent;
                button.textContent = 'Tautan disalin';
                button.setAttribute('aria-live', 'polite');
                window.setTimeout(() => {
                    button.textContent = original;
                }, 2000);
            } catch {
                // Clipboard unavailable; share via mailto fallback.
                window.location.href = `mailto:?subject=${encodeURIComponent(title)}&body=${encodeURIComponent(url)}`;
            }
        });
    });
}

/**
 * Scroll reveal: each block inside a section rises in as it enters the
 * viewport. Items that appear together are staggered. Grids and lists
 * reveal their children one by one, so Blade files need no extra markup.
 */
function initReveal() {
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const scopes = document.querySelectorAll(
        '#konten section .container-site > *, #konten article.container-site > *, #konten > .container-site > *'
    );

    const targets = [...new Set(scopes)].flatMap((el) =>
        el.matches('ul, ol, .grid') && el.children.length ? [...el.children] : [el]
    );

    const observer = new IntersectionObserver(
        (entries) => {
            entries
                .filter((entry) => entry.isIntersecting)
                .forEach((entry, index) => {
                    entry.target.style.setProperty('--i', Math.min(index, 5));
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                });
        },
        { rootMargin: '0px 0px -8% 0px' }
    );

    targets.forEach((el) => {
        el.classList.add('reveal');
        observer.observe(el);
    });
}

/**
 * Subtle sticky-header surface change after scrolling (PRD §9.1): a
 * hairline shadow appears once the page leaves the top; no layout shift.
 */
function initStickyHeader() {
    const header = document.querySelector('[data-sticky-header]');

    if (!header) {
        return;
    }

    let ticking = false;

    const update = () => {
        header.classList.toggle('shadow-[0_1px_2px_rgba(15,31,48,0.08)]', window.scrollY > 8);
        ticking = false;
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(update);
            }
        },
        { passive: true }
    );

    update();
}

/**
 * Page-wide scroll scrub, hero-only parallax, and back-to-top control.
 *
 * - The scrub elements (home ribbon, ornaments, heading rules, and footer
 *   wordmark) are animated with CSS `animation-timeline: scroll(root block)`,
 *   which spans the document from the very top to the very bottom. This
 *   function supplies a composable fallback for browsers without
 *   scroll-driven animations and keeps the back-to-top visibility in sync on
 *   one passive rAF loop.
 * - Parallax is strictly scoped to the hero (`[data-hero]`) in the top
 *   section; no other section receives a parallax transform.
 */
function initScrollEffects() {
    const root = document.documentElement;
    const backToTop = document.querySelector('[data-back-to-top]');
    const hero = document.querySelector('[data-hero]');
    const ribbon = document.querySelector('[data-scrub="ribbon"]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    const supportsScrollTimeline =
        typeof CSS !== 'undefined' && CSS.supports && CSS.supports('animation-timeline', 'scroll()');

    if (!supportsScrollTimeline) {
        root.classList.add('scroll-fallback');
    }

    let heroHeight = 1;
    let ticking = false;

    const measure = () => {
        heroHeight = Math.max(1, hero?.offsetHeight ?? 1);
    };

    const update = () => {
        const scrollable = Math.max(1, root.scrollHeight - window.innerHeight);
        const progress = Math.min(1, Math.max(0, window.scrollY / scrollable));

        root.style.setProperty('--page-scrub', progress.toFixed(4));
        backToTop?.classList.toggle('is-visible', window.scrollY > 560);

        if (!supportsScrollTimeline && ribbon && !reducedMotion.matches) {
            const distance = Math.max(0, ribbon.scrollWidth - window.innerWidth);
            ribbon.style.transform = `translate3d(${(-progress * distance).toFixed(2)}px, 0, 0)`;
        }

        if (hero && !reducedMotion.matches) {
            const rect = hero.getBoundingClientRect();

            if (rect.bottom > 0 && rect.top < window.innerHeight) {
                const heroProgress = Math.min(1, Math.max(0, -rect.top / heroHeight));

                hero.querySelectorAll('[data-parallax]').forEach((layer) => {
                    const speed = Number.parseFloat(layer.dataset.parallax || '0.15');
                    const offset = (heroProgress * speed * 260).toFixed(2);
                    layer.style.transform = `translate3d(0, ${offset}px, 0)`;
                });
            }
        }

        ticking = false;
    };

    const requestUpdate = () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(update);
        }
    };

    const clearParallax = () => {
        hero?.querySelectorAll('[data-parallax]').forEach((layer) => {
            layer.style.removeProperty('transform');
        });
    };

    window.addEventListener('scroll', requestUpdate, { passive: true });
    window.addEventListener(
        'resize',
        () => {
            measure();
            requestUpdate();
        },
        { passive: true }
    );

    reducedMotion.addEventListener?.('change', (event) => {
        if (event.matches) {
            clearParallax();
            if (ribbon) {
                ribbon.style.removeProperty('transform');
            }
        }
        requestUpdate();
    });

    backToTop?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: reducedMotion.matches ? 'auto' : 'smooth' });
    });

    measure();
    update();
}

/**
 * Align the repeating ornamental background across every section edge.
 * Each section keeps its own surface colour, but its pattern is offset by
 * the section's document position so motifs continue seamlessly from one
 * section to the next instead of restarting at each boundary.
 */
function initSectionBackgrounds() {
    const main = document.getElementById('konten');

    if (!main) {
        return;
    }

    const sections = [...main.querySelectorAll('section:not(.ruled-panel):not(.card)')];

    if (sections.length === 0) {
        return;
    }

    let frame = null;

    const sync = () => {
        frame = null;
        const mainTop = main.getBoundingClientRect().top + window.scrollY;

        sections.forEach((section) => {
            const top = Math.round(section.getBoundingClientRect().top + window.scrollY - mainTop);
            section.style.setProperty('--bg-y', `-${top}px`);
        });
    };

    const schedule = () => {
        if (!frame) {
            frame = requestAnimationFrame(sync);
        }
    };

    window.addEventListener('resize', schedule, { passive: true });
    window.addEventListener('load', schedule);
    document.fonts?.ready.then(schedule);

    if ('ResizeObserver' in window) {
        const observer = new ResizeObserver(schedule);
        observer.observe(main);
        sections.forEach((section) => observer.observe(section));
    }

    sync();
}

/**
 * Subtle magnetic pull for primary CTAs on fine pointers only. The
 * underlying control keeps its native click, focus, and keyboard behaviour.
 */
function initMagnetic() {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (!window.matchMedia('(pointer: fine)').matches || reducedMotion.matches) {
        return;
    }

    document.querySelectorAll('[data-magnetic]').forEach((element) => {
        let frame = null;
        let targetX = 0;
        let targetY = 0;

        element.classList.add('is-magnetic');

        const paint = () => {
            element.style.transform = `translate3d(${targetX.toFixed(2)}px, ${targetY.toFixed(2)}px, 0)`;
            frame = null;
        };

        const schedule = () => {
            if (!frame) {
                frame = requestAnimationFrame(paint);
            }
        };

        element.addEventListener('pointermove', (event) => {
            const rect = element.getBoundingClientRect();
            targetX = ((event.clientX - (rect.left + rect.width / 2)) / rect.width) * 10;
            targetY = ((event.clientY - (rect.top + rect.height / 2)) / rect.height) * 7;
            schedule();
        });

        const reset = () => {
            targetX = 0;
            targetY = 0;
            schedule();
        };

        element.addEventListener('pointerleave', reset);
        element.addEventListener('pointercancel', reset);
        element.addEventListener('blur', reset);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initDrawer();
    initDropdowns();
    initLightbox();
    initShare();
    initReveal();
    initStickyHeader();
    initScrollEffects();
    initSectionBackgrounds();
    initMagnetic();
});
/* The CSP blocks inline scripts and handlers, so admin behaviour lives here. */
document.addEventListener('change', (event) => {
    if (event.target.matches('[data-autosubmit]')) event.target.form.requestSubmit();
});
document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && !window.confirm(message)) event.preventDefault();
});
document.getElementById('add-spmb-section')?.addEventListener('click', () => {
    const html = document.getElementById('spmb-row').innerHTML.replaceAll('__i__', Date.now());
    document.getElementById('spmb-rows').insertAdjacentHTML('beforeend', html);
});
document.getElementById('spmb-rows')?.addEventListener('click', (event) => {
    event.target.closest('[data-remove-row]')?.closest('[data-spmb-section]').remove();
});

    document.getElementById('add-gallery-item')?.addEventListener('click', () => {
        const container = document.getElementById('gallery-items');
        const index = container.querySelectorAll('[data-gallery-item]').length;
        const row = container.querySelector('[data-gallery-item]').cloneNode(true);

        row.querySelectorAll('select, input').forEach((field) => {
            const match = field.id.match(/items-(\d+)-/);
            const next = match ? Number(match[1]) + index : index;
            field.id = field.id.replace(/items-\d+-/, `items-${next}-`);
            field.name = field.name.replace(/items\[\d+\]/, `items[${next}]`);
            field.value = '';
        });

        container.appendChild(row);
    });

    document.getElementById('gallery-items')?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-remove-item]');
        if (button) {
            button.closest('[data-gallery-item]').remove();
        }
    });

document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-copy]');
    if (!button) return;
    await navigator.clipboard.writeText(button.dataset.copy);
    button.textContent = 'Tersalin';
});
