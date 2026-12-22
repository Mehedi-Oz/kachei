/* ==========================================================================
   Kachei — progressive enhancement only

   No framework, no router, no reactive state. Plain HTML forms and server
   redirects stay the source of truth. Everything here is optional: with JS
   off, every page still submits and every link still works.
   ========================================================================== */

import { dictionaries } from './i18n/index.js';

const onReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
        callback();
    }
};

const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

/* ------------------------------------------------------------- locale */

const LOCALE_KEY = 'kachei.locale';
const LEGACY_LOCALE_KEY = 'kachei_lang';

const readLocale = () => {
    try {
        const stored = localStorage.getItem(LOCALE_KEY) || localStorage.getItem(LEGACY_LOCALE_KEY);
        return stored === 'bn' ? 'bn' : 'en';
    } catch (error) {
        return 'en';
    }
};

const writeLocale = (locale) => {
    try {
        localStorage.setItem(LOCALE_KEY, locale);
        localStorage.setItem(LEGACY_LOCALE_KEY, locale);
    } catch (error) {
        /* private mode — the choice simply does not persist */
    }
};

/* ------------------------------------------------------------- i18n */

const dict = (page, locale) => {
    const bundle = dictionaries[page] || {};
    return bundle[locale] || bundle.en || {};
};

/** Reads "pane_customer.headline" out of the dictionary. */
const resolve = (source, path) =>
    path.split('.').reduce((value, key) => (value == null ? undefined : value[key]), source);

/**
 * Applies translations to the page. Keys may be dotted, so nested pane copy
 * ("pane_vendor.quote") works without a second mechanism.
 *
 * @param {string} page   key into the dictionary bundle
 * @param {string} locale en | bn
 */
const translate = (page, locale) => {
    const words = dict(page, locale);
    const fallback = dict(page, 'en');

    $$('[data-i18n]').forEach((el) => {
        const vendor = el.dataset.i18nVendor;
        const name = vendor && document.documentElement.dataset.role === 'vendor' ? vendor : el.dataset.i18n;
        const value = resolve(words, name) ?? resolve(fallback, name);
        if (typeof value === 'string') {
            el.textContent = value;
        }
    });

    $$('[data-i18n-html]').forEach((el) => {
        const name = el.dataset.i18nHtml;
        const value = resolve(words, name) ?? resolve(fallback, name);
        if (typeof value === 'string') {
            el.innerHTML = value;
        }
    });

    $$('[data-i18n-placeholder]').forEach((el) => {
        const name = el.dataset.i18nPlaceholder;
        const value = resolve(words, name) ?? resolve(fallback, name);
        if (typeof value === 'string') {
            el.placeholder = value;
        }
    });

    $$('[data-i18n-aria-label]').forEach((el) => {
        const name = el.dataset.i18nAriaLabel;
        const value = resolve(words, name) ?? resolve(fallback, name);
        if (typeof value === 'string') {
            el.setAttribute('aria-label', value);
        }
    });

    $$('[data-i18n-title]').forEach((el) => {
        const name = el.dataset.i18nTitle;
        const value = resolve(words, name) ?? resolve(fallback, name);
        if (typeof value === 'string') {
            el.setAttribute('title', value);
        }
    });

    $$('[data-lang-btn]').forEach((btn) => {
        const active = btn.dataset.langBtn === locale;
        btn.classList.toggle('bg-surface', active);
        btn.classList.toggle('text-on-surface', active);
        btn.classList.toggle('text-muted', !active);
        btn.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    $$('[data-lang-label]').forEach((el) => {
        el.textContent = locale === 'bn' ? 'বাংলা · EN' : 'EN · বাংলা';
    });

    document.documentElement.lang = locale;
};

const pageKey = () => document.body.dataset.page || '';

/* ------------------------------------------------------ language toggle */

onReady(() => {
    const page = pageKey();
    if (!page || !dictionaries[page]) {
        return;
    }

    let locale = readLocale();
    translate(page, locale);

    $$('[data-lang-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            locale = btn.dataset.langBtn;
            writeLocale(locale);
            translate(page, locale);
            document.dispatchEvent(new CustomEvent('kachei:language', { detail: { locale } }));
        });
    });

    $$('[data-lang-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            locale = locale === 'en' ? 'bn' : 'en';
            writeLocale(locale);
            translate(page, locale);
            document.dispatchEvent(new CustomEvent('kachei:language', { detail: { locale } }));
        });
    });
});

/* ----------------------------------------------------- password reveal */

onReady(() => {
    $$('[data-password-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.passwordToggle);
            if (!(input instanceof HTMLInputElement)) {
                return;
            }

            const hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            btn.setAttribute('aria-label', hidden ? 'Hide password' : 'Show password');

            const icon = $('.material-symbols-outlined', btn);
            if (icon) {
                icon.textContent = hidden ? 'visibility_off' : 'visibility';
            }
        });
    });
});

/* ---------------------------------------------------------- OTP groups */

onReady(() => {
    $$('[data-otp-group]').forEach((group) => {
        const boxes = $$('input[data-otp-box]', group);
        const target = group.dataset.otpTarget ? document.getElementById(group.dataset.otpTarget) : null;

        const sync = () => {
            if (target instanceof HTMLInputElement) {
                target.value = boxes.map((box) => box.value).join('');
            }
        };

        boxes.forEach((box, index) => {
            box.addEventListener('input', () => {
                box.value = box.value.replace(/\D/g, '').slice(0, 1);

                if (box.value && index < boxes.length - 1) {
                    boxes[index + 1].focus();
                }

                sync();
            });

            box.addEventListener('keydown', (event) => {
                if (event.key === 'Backspace' && !box.value && index > 0) {
                    boxes[index - 1].focus();
                }
            });

            box.addEventListener('paste', (event) => {
                const digits = (event.clipboardData?.getData('text') ?? '').replace(/\D/g, '');
                if (!digits) {
                    return;
                }

                event.preventDefault();
                digits.split('').slice(0, boxes.length - index).forEach((digit, offset) => {
                    boxes[index + offset].value = digit;
                });

                boxes[Math.min(index + digits.length, boxes.length - 1)].focus();
                sync();
            });
        });

        sync();
    });
});

/* ---------------------------------------------------- segmented control */

onReady(() => {
    $$('[data-segmented]').forEach((group) => {
        const name = group.dataset.segmented;

        group.addEventListener('click', (event) => {
            const button = event.target.closest('[data-segment]');
            if (!button) {
                return;
            }

            $$('[data-segment]', group).forEach((candidate) => {
                const active = candidate === button;
                candidate.setAttribute('aria-pressed', active ? 'true' : 'false');
                candidate.classList.toggle('bg-secondary', active);
                candidate.classList.toggle('text-on-secondary', active);
                candidate.classList.toggle('text-ink-secondary', !active);
            });

            document.dispatchEvent(new CustomEvent('kachei:segment', { detail: { name, value: button.dataset.segment } }));
        });
    });
});

/* ------------------------------------------------- verification channels
   The verify-contact page switches between an SMS code and an email link.
   -------------------------------------------------------------------------- */

onReady(() => {
    const panels = $$('[data-channel-panel]');
    if (!panels.length) {
        return;
    }

    document.addEventListener('kachei:segment', (event) => {
        if (event.detail?.name !== 'channel') {
            return;
        }

        panels.forEach((panel) => {
            panel.toggleAttribute('hidden', panel.dataset.channelPanel !== event.detail.value);
        });
    });
});

/* ------------------------------------------------------ verification demo
   There is no OTP backend yet, so the page acknowledges the code locally
   instead of reloading an empty form.
   -------------------------------------------------------------------------- */

onReady(() => {
    const form = $('#otp-form');
    const error = $('#otp-error');
    const success = $('#otp-success');

    if (form) {
        form.addEventListener('submit', (event) => {
            event.preventDefault();

            const digits = $$('[data-otp-box]', form)
                .map((box) => box.value)
                .join('');

            const complete = /^\d{6}$/.test(digits);

            error?.toggleAttribute('hidden', complete);
            success?.toggleAttribute('hidden', !complete);

            if (complete && success) {
                success.textContent = 'Code received. Your contact is verified.';
            }
        });
    }

    const resend = $('#resend-otp-btn');
    if (!resend) {
        return;
    }

    let remaining = 45;

    const paint = () => {
        resend.textContent = remaining > 0 ? `Resend code (0:${String(remaining).padStart(2, '0')})` : 'Resend code';
        resend.disabled = remaining > 0;
    };

    paint();

    const timer = window.setInterval(() => {
        remaining -= 1;
        paint();

        if (remaining <= 0) {
            window.clearInterval(timer);
        }
    }, 1000);
});

/* ------------------------------------------------------------ account menu */

onReady(() => {
    const button = $('#account-menu-btn');
    const menu = $('#account-menu-dropdown');

    if (!button || !menu) {
        return;
    }

    const setOpen = (open) => {
        menu.toggleAttribute('hidden', !open);
        button.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    button.addEventListener('click', (event) => {
        event.stopPropagation();
        setOpen(menu.hasAttribute('hidden'));
    });

    document.addEventListener('click', (event) => {
        if (!menu.contains(event.target) && !button.contains(event.target)) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });
});

/* ------------------------------------------------- dashboard sections */

onReady(() => {
    const panels = $$('[data-dashboard-panel]');
    if (!panels.length) {
        return;
    }

    const controls = $$('[data-nav-item], [data-mob-item]');
    const title = $('#section-title');
    const subtitle = $('#section-subtitle');

    const labels = () => dict('dashboard', readLocale());

    /* Each surface picks its own active/idle treatment, so Admin can stay dark
       and Client & Vendor can keep the sage chip. Defaults match the client
       surface, which is the one with the most pages. */
    const classList = (value, fallback) =>
        (value ?? fallback).split(/\s+/).filter(Boolean);

    const paint = (control, active) => {
        const sidebar = control.hasAttribute('data-nav-item');

        classList(
            sidebar ? control.dataset.navActive : control.dataset.mobActive,
            sidebar ? 'bg-accent-soft text-on-accent-soft' : 'text-primary',
        ).forEach((name) => control.classList.toggle(name, active));

        classList(
            sidebar ? control.dataset.navIdle : control.dataset.mobIdle,
            sidebar ? 'text-ink-secondary' : 'text-muted',
        ).forEach((name) => control.classList.toggle(name, !active));

        control.setAttribute('aria-current', active ? 'page' : 'false');
    };

    const activate = (key) => {
        const match = panels.find((panel) => panel.dataset.dashboardPanel === key);
        if (!match) {
            return;
        }

        panels.forEach((panel) => panel.toggleAttribute('hidden', panel !== match));

        controls.forEach((control) => {
            const target = control.dataset.navItem ?? control.dataset.mobItem;
            paint(control, target === key);
        });

        const section = (labels().sections || {})[key] || {};

        if (subtitle) {
            subtitle.textContent = section.sub ?? match.dataset.subtitle ?? '';
        }

        if (title) {
            title.textContent = section.title ?? match.dataset.title ?? title.textContent;
        }

        $$('[data-panel-title]', match).forEach((heading) => {
            if (section.title) {
                heading.textContent = section.title;
            }
        });

        $$('[data-panel-body]', match).forEach((body) => {
            if (section.body) {
                body.textContent = section.body;
            }
        });

        if (key === panels[0].dataset.dashboardPanel) {
            history.replaceState(null, '', window.location.pathname);
        } else {
            history.replaceState(null, '', `#${key}`);
        }
    };

    controls.forEach((control) => {
        control.addEventListener('click', () => activate(control.dataset.navItem ?? control.dataset.mobItem));
    });

    $$('[data-nav-target]').forEach((item) => {
        item.addEventListener('click', () => {
            activate(item.dataset.navTarget);
            $('#account-menu-dropdown')?.setAttribute('hidden', '');
        });
    });

    const hash = window.location.hash.replace('#', '');
    const initial = hash && panels.some((panel) => panel.dataset.dashboardPanel === hash) ? hash : panels[0].dataset.dashboardPanel;

    activate(initial);
});

/* ------------------------------------------ landing: hero search & filters */

onReady(() => {
    if (pageKey() !== 'landing') {
        return;
    }

    /* Popular service suggestions */
    const serviceInput = $('#hero-service-input');
    const suggestions = $('#service-suggestions');

    if (serviceInput instanceof HTMLInputElement && suggestions) {
        const openSuggestions = () => suggestions.removeAttribute('hidden');
        const closeSuggestions = () => suggestions.setAttribute('hidden', '');

        serviceInput.addEventListener('focus', openSuggestions);
        serviceInput.addEventListener('input', openSuggestions);

        $$('[data-pick-service]', suggestions).forEach((btn) => {
            btn.addEventListener('click', () => {
                serviceInput.value = btn.dataset.pickService ?? '';
                closeSuggestions();
                serviceInput.focus();
            });
        });

        document.addEventListener('click', (event) => {
            if (!serviceInput.contains(event.target) && !suggestions.contains(event.target)) {
                closeSuggestions();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeSuggestions();
            }
        });
    }

    /* Use my location */
    const locationButton = $('#use-location-btn');
    const locationInput = $('#hero-location-input');

    if (locationButton && locationInput instanceof HTMLInputElement) {
        locationButton.addEventListener('click', () => {
            if (!('geolocation' in navigator)) {
                locationInput.focus();
                return;
            }

            locationButton.disabled = true;

            navigator.geolocation.getCurrentPosition(
                () => {
                    locationButton.disabled = false;
                    locationInput.value = readLocale() === 'bn' ? 'আমার অবস্থানের কাছাকাছি, ঢাকা' : 'Near my location, Dhaka';
                },
                () => {
                    locationButton.disabled = false;
                    locationInput.focus();
                },
                { timeout: 8000 },
            );
        });
    }

    /* Filters panel */
    const filtersButton = $('#filters-toggle-btn');
    const filtersPanel = $('#hero-filters-panel');

    if (filtersButton && filtersPanel) {
        filtersButton.addEventListener('click', () => {
            const open = filtersPanel.hasAttribute('hidden');
            filtersPanel.toggleAttribute('hidden', !open);
            filtersButton.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    /* Filter chips */
    $$('[data-filter-group]').forEach((chip) => {
        chip.addEventListener('click', () => {
            const group = chip.dataset.filterGroup;
            if (!group) {
                return;
            }

            $$(`[data-filter-group="${group}"]`).forEach((sibling) => {
                const active = sibling === chip;
                sibling.setAttribute('aria-pressed', active ? 'true' : 'false');
                sibling.classList.toggle('bg-primary', active);
                sibling.classList.toggle('text-on-primary', active);
                sibling.classList.toggle('bg-surface', !active);
                sibling.classList.toggle('border', !active);
                sibling.classList.toggle('border-border-input', !active);
                sibling.classList.toggle('text-ink', !active);
            });
        });
    });

    /* Budget range + numeric bounds */
    const budgetRange = $('#budget-range');
    const budgetMin = $('#budget-min');
    const budgetMax = $('#budget-max');
    const budgetDisplay = $('#budget-display');

    const clampBudget = (value) => Math.min(Math.max(value, 100), 1000);

    const paintBudget = () => {
        if (!(budgetMin instanceof HTMLInputElement) || !(budgetMax instanceof HTMLInputElement) || !budgetDisplay) {
            return;
        }

        const min = clampBudget(Number(budgetMin.value) || 100);
        const max = clampBudget(Number(budgetMax.value) || 600);
        budgetDisplay.textContent = `৳${min} – ৳${max}${max >= 1000 ? '+' : ''}`;

        if (budgetRange instanceof HTMLInputElement) {
            const pct = ((max - 100) / (1000 - 100)) * 100;
            budgetRange.style.setProperty('--range-pct', `${pct}%`);
        }
    };

    if (budgetRange instanceof HTMLInputElement && budgetMax instanceof HTMLInputElement) {
        budgetRange.addEventListener('input', () => {
            budgetMax.value = budgetRange.value;
            paintBudget();
        });

        budgetMax.addEventListener('input', () => {
            budgetRange.value = budgetMax.value;
            paintBudget();
        });
    }

    budgetMin?.addEventListener('input', paintBudget);
    paintBudget();
});

/* --------------------------------------------- landing: how it works tabs */

onReady(() => {
    if (pageKey() !== 'landing') {
        return;
    }

    const tabs = $$('[data-hiw-tab]');
    const customers = $('#hiw-customers');
    const professionals = $('#hiw-professionals');
    const container = $('#hiw-flow-container');

    if (!tabs.length || !customers || !professionals) {
        return;
    }

    const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const paintPayoff = (audience) => {
        $$('[data-payoff]').forEach((el) => {
            el.toggleAttribute('hidden', el.dataset.payoff !== audience);
        });
    };

    const drawFlow = () => {
        if (!container) {
            return;
        }

        $$('.flow-trunk-line, .flow-branch, .flow-step-card', container).forEach((el) => {
            el.classList.add('is-drawn');
        });
    };

    const canAnimate = container && !reducedMotion() && 'IntersectionObserver' in window;
    let measureJoins = () => {};

    if (canAnimate) {
        container.classList.add('flow-enabled');

        /* Cord shapes as drawn in the markup. The string end of each cord is
           nudged onto the trunk's real curve when we align; the card end never
           moves, so a cord always reads as hanging from the string. */
        const shapes = {
            'flow-cord-tr': {
                spine: { x: 274, y: 56 },
                card: { x: 0, y: 0 },
                controls: [{ x: 271, y: 18 }, { x: 3, y: 40 }],
            },
            'flow-cord-tl': {
                spine: { x: 0, y: 56 },
                card: { x: 274, y: 0 },
                controls: [{ x: 3, y: 18 }, { x: 271, y: 40 }],
            },
            'flow-cord-m': {
                spine: { x: 0, y: 4 },
                card: { x: 274, y: 0 },
                controls: [{ x: 150, y: 4 }, { x: 274, y: 30 }],
            },
        };

        const trunks = $$('.flow-trunk-line', container);
        const cordItems = $$('.flow-branch', container)
            .map((svg) => {
                const shapeKey = Object.keys(shapes).find((name) => svg.classList.contains(name));

                if (!shapeKey) {
                    return null;
                }

                return {
                    svg,
                    shape: shapes[shapeKey],
                    base: $('.flow-branch-base', svg),
                    flow: $('.flow-branch-flow', svg),
                };
            })
            .filter(Boolean);

        const cordPath = (item, dx) => {
            const { spine, card, controls } = item.shape;

            return [
                `M${(spine.x + dx).toFixed(2)} ${spine.y}`,
                `C${(controls[0].x + dx).toFixed(2)} ${controls[0].y}`,
                `${controls[1].x} ${controls[1].y}`,
                `${card.x} ${card.y}`,
            ].join(' ');
        };

        /* Where the trunk actually sits at a given height, in trunk viewBox
           units, so a cord meets the thread wherever its curve has wandered. */
        const trunkXAt = (trunk, v) => {
            const path = $('.flow-trunk-base', trunk);

            if (!path) {
                return 12;
            }

            const total = path.getTotalLength();
            let bestX = 12;
            let bestDelta = Infinity;

            for (let i = 0; i <= 120; i += 1) {
                const point = path.getPointAtLength(total * (i / 120));
                const delta = Math.abs(point.y - v);

                if (delta < bestDelta) {
                    bestDelta = delta;
                    bestX = point.x;
                }
            }

            return bestX;
        };

        measureJoins = () => {
            const activeTrunk = trunks.find((trunk) => trunk.getBoundingClientRect().height > 0);

            if (!activeTrunk) {
                return;
            }

            const trunkRect = activeTrunk.getBoundingClientRect();
            const trunkScaleX = trunkRect.width / 24;

            cordItems.forEach((item) => {
                const rect = item.svg.getBoundingClientRect();

                if (!rect.width || !rect.height) {
                    return;
                }

                const ctm = item.svg.getScreenCTM();

                if (!ctm || !ctm.a || !ctm.d) {
                    return;
                }

                const screenY = ctm.d * item.shape.spine.y + ctm.f;
                const v = Math.min(1000, Math.max(0, ((screenY - trunkRect.top) / trunkRect.height) * 1000));
                const dx = (trunkXAt(activeTrunk, v) - 12) * (trunkScaleX / ctm.a);
                const d = cordPath(item, dx);

                item.base?.setAttribute('d', d);
                item.flow?.setAttribute('d', d);
                item.svg.style.setProperty('--flow-at', (v / 1000).toFixed(4));
            });
        };

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    drawFlow();
                    measureJoins();
                    observer.disconnect();
                });
            },
            { rootMargin: '0px 0px -10% 0px', threshold: 0.15 },
        );

        observer.observe(container);

        window.addEventListener('resize', measureJoins);

        if ('ResizeObserver' in window) {
            new ResizeObserver(measureJoins).observe(container);
        }

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(measureJoins);
        }

        window.matchMedia('(prefers-reduced-motion: reduce)').addEventListener?.('change', measureJoins);
    }

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const audience = tab.dataset.hiwTab;

            tabs.forEach((candidate) => {
                const active = candidate === tab;
                candidate.setAttribute('aria-selected', active ? 'true' : 'false');
                candidate.classList.toggle('bg-primary', active);
                candidate.classList.toggle('text-on-primary', active);
                candidate.classList.toggle('bg-surface', !active);
                candidate.classList.toggle('border', !active);
                candidate.classList.toggle('border-border-input', !active);
                candidate.classList.toggle('text-ink', !active);
            });

            const apply = () => {
                customers.toggleAttribute('hidden', audience !== 'customers');
                professionals.toggleAttribute('hidden', audience !== 'professionals');
                paintPayoff(audience);
                drawFlow();
                measureJoins();

                if (container) {
                    container.style.opacity = '1';
                }
            };

            if (container && !reducedMotion()) {
                container.style.opacity = '0';
                window.setTimeout(apply, 150);
            } else {
                apply();
            }
        });
    });
});

/* ------------------------------------------------ landing: scroll-spy nav */

onReady(() => {
    if (pageKey() !== 'landing' || !('IntersectionObserver' in window)) {
        return;
    }

    const links = $$('[data-nav-link]');
    const sections = $$('main section[id]').filter((section) =>
        links.some((link) => link.dataset.navLink === section.id),
    );

    if (!links.length || !sections.length) {
        return;
    }

    const setActive = (id) => {
        links.forEach((link) => {
            const active = link.dataset.navLink === id;
            link.classList.toggle('border-primary', active);
            link.classList.toggle('text-primary', active);
            link.classList.toggle('border-transparent', !active);
            link.classList.toggle('text-body', !active);
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    setActive(entry.target.id);
                }
            });
        },
        { rootMargin: '-35% 0px -55% 0px' },
    );

    sections.forEach((section) => observer.observe(section));
});

/* ------------------------------------------------ landing: mobile menu */

onReady(() => {
    const button = $('#mobile-menu-btn');
    const menu = $('#mobile-menu');

    if (!button || !menu) {
        return;
    }

    const setOpen = (open) => {
        menu.toggleAttribute('hidden', !open);
        button.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    button.addEventListener('click', () => {
        setOpen(menu.hasAttribute('hidden'));
    });

    $$('a', menu).forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.hasAttribute('hidden')) {
            setOpen(false);
            button.focus();
        }
    });

    document.addEventListener('click', (event) => {
        if (menu.hasAttribute('hidden')) {
            return;
        }

        if (!menu.contains(event.target) && !button.contains(event.target)) {
            setOpen(false);
        }
    });

    window.matchMedia('(min-width: 768px)').addEventListener('change', (event) => {
        if (event.matches) {
            setOpen(false);
        }
    });
});

/* ------------------------------------- landing: vendor / customer panels
   Sign-in and create-account toggle between a customer and a vendor pane.
   -------------------------------------------------------------------------- */

onReady(() => {
    const roleButtons = $$('[data-role-btn]');
    if (!roleButtons.length) {
        return;
    }

    const page = pageKey();
    const roleUrl = (role) => {
        const base = window.location.pathname.replace(/#.*$/, '');
        return `${base}?role=${encodeURIComponent(role)}`;
    };

    const setRole = (role) => {
        $$('[data-role-btn]').forEach((btn) => {
            const active = btn.dataset.roleBtn === role;
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            btn.classList.toggle('bg-secondary', active);
            btn.classList.toggle('text-on-secondary', active);
            btn.classList.toggle('text-ink-secondary', !active);
        });

        $$('[data-role-pane]').forEach((pane) => {
            pane.toggleAttribute('hidden', pane.dataset.rolePane !== role);
        });

        $$('[data-role-only]').forEach((block) => {
            block.toggleAttribute('hidden', block.dataset.roleOnly !== role);
        });

        $$('[data-role-link]').forEach((link) => {
            link.href = roleUrl(role);
        });

        document.documentElement.dataset.role = role;
        translate(page, readLocale());
    };

    roleButtons.forEach((btn) => {
        btn.addEventListener('click', () => setRole(btn.dataset.roleBtn));
    });

    const params = new URLSearchParams(window.location.search);
    setRole(params.get('role') === 'vendor' ? 'vendor' : 'customer');
});

/* --------------------------------------------------- multi-step auth flows
   Reset password and verify contact are two-step designs. Steps are
   [data-step] panels; [data-step-target] buttons move forward.
   -------------------------------------------------------------------------- */

onReady(() => {
    const flow = $('[data-step-flow]');
    if (!flow) {
        return;
    }

    const steps = $$('[data-step]', flow);

    const show = (name) => {
        steps.forEach((step) => step.toggleAttribute('hidden', step.dataset.step !== name));
        flow.dataset.currentStep = name;

        const visible = $('[data-step]:not([hidden])', flow);
        $('input, button, a', visible)?.focus({ preventScroll: true });
    };

    flow.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-step-target]');
        if (trigger) {
            show(trigger.dataset.stepTarget);
        }
    });

    flow.addEventListener('submit', (event) => {
        const form = event.target.closest('form');

        if (!form || form.hasAttribute('action') || form.closest('[data-step="reset"]')) {
            return;
        }

        // Demo forms without an endpoint advance to the next panel.
        event.preventDefault();
        const current = steps.findIndex((step) => step.dataset.step === flow.dataset.currentStep);
        const next = steps[current + 1];
        if (next) {
            show(next.dataset.step);
            return;
        }

        // The final demo step acknowledges in place instead of reloading.
        const confirmation = $('[data-step-confirm]', form);
        if (confirmation) {
            confirmation.removeAttribute('hidden');
        }
    });

    show(flow.dataset.stepFlow || steps[0]?.dataset.step);
});
