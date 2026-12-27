/**
 * Public site behaviours (PRD §11): mobile drawer navigation, gallery
 * lightbox, and share controls — progressive enhancement only; every
 * feature works without JavaScript.
 */
document.addEventListener('alpine:init', () => {
    // Placeholder for future Alpine.js usage; behaviours below use
    // vanilla JS so they work without the framework.
});

/**
 * Mobile navigation drawer with visible close control, Escape-to-close,
 * and focus management (PRD §11.4, PUB-005).
 */
function initDrawer() {
    const toggle = document.querySelector('[data-drawer-toggle]');
    const drawer = document.querySelector('[data-drawer]');

    if (!toggle || !drawer) {
        return;
    }

    const closeBtn = drawer.querySelector('[data-drawer-close]');

    const open = () => {
        drawer.classList.remove('hidden');
        drawer.classList.add('flex');
        toggle.setAttribute('aria-expanded', 'true');
        closeBtn?.focus();
    };

    const close = () => {
        drawer.classList.add('hidden');
        drawer.classList.remove('flex');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
    };

    toggle.addEventListener('click', () => {
        drawer.classList.contains('hidden') ? open() : close();
    });

    closeBtn?.addEventListener('click', close);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !drawer.classList.contains('hidden')) {
            close();
        }
    });
}

/**
 * Gallery lightbox (PRD §6.9, §11.5): click any item marked
 * [data-lightbox] to open a full-size overlay with keyboard support.
 */
function initLightbox() {
    const items = document.querySelectorAll('[data-lightbox]');

    if (items.length === 0) {
        return;
    }

    const overlay = document.createElement('div');
    overlay.className =
        'fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/90 p-4';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', 'Pratinjau gambar');
    overlay.innerHTML = `
        <button type="button" data-lightbox-close
            class="absolute right-4 top-4 rounded-full bg-white/10 p-2 text-white hover:bg-white/20"
            aria-label="Tutup pratinjau">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M18 6 6 18M6 6l12 12" />
            </svg>
        </button>
        <figure class="max-h-full max-w-4xl">
            <img data-lightbox-image src="" alt="" class="max-h-[85vh] w-auto rounded-lg object-contain" />
            <figcaption data-lightbox-caption class="mt-3 text-center text-sm text-slate-200"></figcaption>
        </figure>
    `;

    document.body.appendChild(overlay);

    const image = overlay.querySelector('[data-lightbox-image]');
    const caption = overlay.querySelector('[data-lightbox-caption]');
    const closeBtn = overlay.querySelector('[data-lightbox-close]');

    const open = (src, alt, text) => {
        image.setAttribute('src', src);
        image.setAttribute('alt', alt || 'Gambar galeri');
        caption.textContent = text ?? '';
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        closeBtn.focus();
    };

    const close = () => {
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
    };

    items.forEach((item) => {
        item.addEventListener('click', (event) => {
            event.preventDefault();
            const img = item.querySelector('img');
            open(
                item.getAttribute('data-lightbox') || img?.getAttribute('src') || '',
                img?.getAttribute('alt') ?? '',
                item.getAttribute('data-lightbox-caption') ?? '',
            );
        });
    });

    closeBtn.addEventListener('click', close);

    overlay.addEventListener('click', (event) => {
        if (event.target === overlay) {
            close();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !overlay.classList.contains('hidden')) {
            close();
        }
    });
}

/**
 * Share controls (PRD §7.4, §11.5): native share when available,
 * clipboard fallback otherwise.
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
                setTimeout(() => {
                    button.textContent = original;
                }, 2000);
            } catch {
                // Clipboard unavailable; share via mailto fallback.
                window.location.href = `mailto:?subject=${encodeURIComponent(title)}&body=${encodeURIComponent(url)}`;
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initDrawer();
    initLightbox();
    initShare();
});