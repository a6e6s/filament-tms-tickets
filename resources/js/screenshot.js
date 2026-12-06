(function () {
    'use strict';

    const MAX_ELEMENTS = 5;
    const MAX_BYTES = 2 * 1024 * 1024;
    const QUALITY_STEPS = [0.8, 0.6, 0.4];
    const OVERLAY_ID = 'tms-tickets-pick-overlay';
    const MODAL_SELECTOR = '.fi-modal';

    const state = { elements: [], error: null };
    const fields = {};
    let picking = null;

    function isOwnNode(node) {
        return node.id === OVERLAY_ID || node.classList?.contains('tms-tickets-highlight') || node.matches?.(MODAL_SELECTOR);
    }

    const RENDER_TIMEOUT_MS = 30000;

    // Each attempt excludes more images and SVGs; the second one is the fallback if the first fails.
    const CAPTURE_ATTEMPTS = [
        { exclude: isOwnNode },
        { exclude: (node) => isOwnNode(node) || node.tagName === 'IMG' || node.tagName === 'svg' || node.tagName === 'SVG' },
    ];

    // Matches a trailing alpha in rgb()/rgba()/oklab()/oklch() strings, e.g. ", 0.5)" or "/ 0.05)".
    const ALPHA = /[,/]\s*([\d.]+)\s*\)$/;

    function isOpaque(color) {
        if (color === 'transparent') {
            return false;
        }

        const alpha = color.match(ALPHA);

        return ! alpha || Number(alpha[1]) >= 1;
    }

    // Dark themes use light text over translucent or transparent rows, so the backdrop must match the visible card.
    function backdropColor(target) {
        for (let node = target; node; node = node.parentElement) {
            const color = getComputedStyle(node).backgroundColor;
            if (isOpaque(color) && color !== 'rgba(0, 0, 0, 0)') {
                return color;
            }
        }

        return '#ffffff';
    }

    // SnapDOM reads the live element's computed styles, so modern colours (oklch, color-mix) need no conversion.
    async function render(target, exclude) {
        const rendering = window.snapdom.toCanvas(target, {
            scale: 1,
            backgroundColor: backdropColor(target),
            exclude,
        });

        let timer;
        const timeout = new Promise((_, reject) => {
            timer = setTimeout(() => reject(new Error('TMS Tickets: capture timed out.')), RENDER_TIMEOUT_MS);
        });

        try {
            return await Promise.race([rendering, timeout]);
        } finally {
            clearTimeout(timer);
        }
    }

    function toJpeg(canvas) {
        if (! canvas || ! canvas.width || ! canvas.height) {
            return null;
        }

        for (const quality of QUALITY_STEPS) {
            const uri = canvas.toDataURL('image/jpeg', quality);
            if (uri.length * 0.75 <= MAX_BYTES) {
                return uri;
            }
        }

        return null;
    }

    async function captureElement(target) {
        let lastError = null;

        for (const attempt of CAPTURE_ATTEMPTS) {
            try {
                return toJpeg(await render(target, attempt.exclude));
            } catch (error) {
                lastError = error;
                console.warn('TMS Tickets: capture attempt failed, retrying with fewer resources.', error);
            }
        }

        throw lastError;
    }

    function write(el, value) {
        el.value = JSON.stringify(value);
        el.dispatchEvent(new Event('input', { bubbles: true }));
        el.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function snapshot() {
        return {
            elements: [...state.elements],
            error: state.error,
        };
    }

    function syncAll() {
        for (const key of Object.keys(fields)) {
            if (fields[key].isConnected) {
                write(fields[key], state[key]);
            }
        }

        window.dispatchEvent(new CustomEvent('tms-tickets:captures', { detail: snapshot() }));
    }

    function clear() {
        state.elements = [];
        syncAll();
    }

    function removeElement(index) {
        state.elements.splice(index, 1);
        syncAll();
    }


    function elementAt(x, y) {
        const overlay = document.getElementById(OVERLAY_ID);
        if (overlay) {
            overlay.style.pointerEvents = 'none';
        }

        const target = document.elementFromPoint(x, y);

        if (overlay) {
            overlay.style.pointerEvents = '';
        }

        return target && ! isOwnNode(target) ? target : null;
    }

    function teardown() {
        document.getElementById(OVERLAY_ID)?.remove();
        document.querySelectorAll('.tms-tickets-highlight').forEach((node) => node.remove());
        document.querySelectorAll(MODAL_SELECTOR).forEach((modal) => {
            modal.style.display = '';
        });
        document.removeEventListener('keydown', onPickKey, true);
        picking = null;
    }

    function onPickKey(event) {
        if (event.key === 'Escape') {
            event.preventDefault();
            event.stopPropagation();
            teardown();
        }
    }

    function pick() {
        if (picking || state.elements.length >= MAX_ELEMENTS) {
            return;
        }

        document.querySelectorAll(MODAL_SELECTOR).forEach((modal) => {
            modal.style.display = 'none';
        });

        const overlay = document.createElement('div');
        overlay.id = OVERLAY_ID;
        overlay.style.cssText = 'position:fixed;inset:0;z-index:2147483647;cursor:crosshair;';

        const highlight = document.createElement('div');
        highlight.className = 'tms-tickets-highlight';
        highlight.style.cssText = 'position:fixed;pointer-events:none;z-index:2147483646;border:2px solid #f59e0b;background:rgba(245,158,11,0.15);';

        document.body.append(overlay, highlight);
        picking = { overlay, highlight };

        overlay.addEventListener('mousemove', (event) => {
            const target = elementAt(event.clientX, event.clientY);
            if (! target) {
                highlight.style.display = 'none';
                return;
            }

            const rect = target.getBoundingClientRect();
            Object.assign(highlight.style, {
                display: 'block',
                left: `${rect.left}px`,
                top: `${rect.top}px`,
                width: `${rect.width}px`,
                height: `${rect.height}px`,
            });
        });

        overlay.addEventListener('click', async (event) => {
            event.preventDefault();
            event.stopPropagation();

            const target = elementAt(event.clientX, event.clientY);
            teardown();

            if (! target) {
                return;
            }

            try {
                const uri = await captureElement(target);
                if (uri) {
                    state.elements.push(uri);
                    state.error = null;
                } else {
                    state.error = 'element';
                }
            } catch (error) {
                console.error('TMS Tickets: capture failed.', error);
                state.error = 'element';
            }

            syncAll();
        }, true);

        document.addEventListener('keydown', onPickKey, true);
    }

    window.TmsTickets = {
        clear,
        pick,
        snapshot,
        removeElement,
        bindElements(el) {
            fields.elements = el;
            write(el, state.elements);
        },
    };
})();
