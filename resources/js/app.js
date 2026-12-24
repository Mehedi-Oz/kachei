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

        if (page === 'landing') {
            btn.classList.toggle('bg-white', active);
            btn.classList.toggle('text-primary-dark', active);
            btn.classList.toggle('shadow-sm', active);
            btn.classList.toggle('text-white/75', !active);
            btn.classList.toggle('hover:text-white', !active);
        } else if (page !== 'dashboard') {
            btn.classList.toggle('bg-surface', active);
            btn.classList.toggle('text-on-surface', active);
            btn.classList.toggle('text-muted', !active);
        }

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

    const switchLocale = (nextLocale) => {
        locale = nextLocale;
        writeLocale(locale);

        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduce) {
            translate(page, locale);
            document.dispatchEvent(new CustomEvent('kachei:language', { detail: { locale } }));
            return;
        }

        document.body.classList.add('is-translating');
        window.setTimeout(() => {
            translate(page, locale);
            document.body.classList.remove('is-translating');
            document.dispatchEvent(new CustomEvent('kachei:language', { detail: { locale } }));
        }, 110);
    };

    $$('[data-lang-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (btn.dataset.langBtn && btn.dataset.langBtn !== locale) {
                switchLocale(btn.dataset.langBtn);
            }
        });
    });

    $$('[data-lang-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            switchLocale(locale === 'en' ? 'bn' : 'en');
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

            $$('[data-password-icon]', btn).forEach((icon) => {
                icon.toggleAttribute('hidden', icon.dataset.passwordIcon !== (hidden ? 'hide' : 'show'));
            });
        });
    });
});

/* --------------------------------------------------- verify banner */

onReady(() => {
    document.addEventListener('click', (event) => {
        const trigger = event.target instanceof Element ? event.target.closest('[data-verify-dismiss]') : null;
        if (trigger === null) {
            return;
        }

        const banner = trigger.closest('[data-verify-banner]');
        if (banner instanceof HTMLElement) {
            banner.remove();
        }
    });
});

/* ------------------------------------------------ verification uploads */

onReady(() => {
    const forms = $$('[data-verify-documents]');
    if (!forms.length) {
        return;
    }

    const noneLabel = dict('dashboard', readLocale()).verify_doc_none || 'No file chosen';

    forms.forEach((form) => {
        const pending = form.parentElement?.querySelector('[data-verify-documents-pending]') ?? null;
        const submit = $('[data-verify-documents-submit]', form);
        const inputs = $$('[data-verify-file]', form);

        inputs.forEach((input) => {
            input.addEventListener('change', () => {
                const label = input.closest('label');
                const name = $('[data-verify-file-name]', label ?? form);

                if (name === null) {
                    return;
                }

                const file = input.files instanceof FileList ? input.files[0] : null;

                /* The picked name replaces the placeholder, so the i18n pass
                   must not paint over it on a later language switch. */
                if (file) {
                    name.textContent = file.name;
                    name.removeAttribute('data-i18n');
                    label?.classList.add('border-primary/60', 'bg-mint-50/60');
                } else {
                    name.textContent = noneLabel;
                    name.setAttribute('data-i18n', 'verify_doc_none');
                    label?.classList.remove('border-primary/60', 'bg-mint-50/60');
                }
            });
        });

        submit?.addEventListener('click', () => {
            const hasFile = inputs.some((input) => input.files instanceof FileList && input.files.length > 0);

            /* Presentation only: nothing is posted until the backend lands,
               so the confirmation appears without a round trip. */
            if (!hasFile) {
                const hint = $('[data-verify-doc-hint]', form);

                if (hint instanceof HTMLElement) {
                    hint.hidden = false;
                }

                return;
            }

            form.setAttribute('hidden', '');
            pending?.removeAttribute('hidden');
            pending?.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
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

    const controls = $$('[data-nav-item], [data-mob-item], [data-nav-link]');
    const title = $('#section-title');
    const subtitle = $('#section-subtitle');

    const labels = () => dict('dashboard', readLocale());

    /* Each surface picks its own active/idle treatment, so Admin can stay dark
       and Client & Vendor can keep the sage chip. Defaults match the client
       surface, which is the one with the most pages. The redesigned
       dashboards style their nav from aria-current in dashboard.css, so they
       skip the utility toggles entirely. */
    const classList = (value, fallback) =>
        (value ?? fallback).split(/\s+/).filter(Boolean);

    const isTokenDrivenNav = (control) =>
        control.classList.contains('dashboard-nav-item') ||
        control.classList.contains('dashboard-tab');

    const paint = (control, active) => {
        if (!isTokenDrivenNav(control)) {
            const sidebar = control.hasAttribute('data-nav-item');

            classList(
                sidebar ? control.dataset.navActive : control.dataset.mobActive,
                sidebar ? 'bg-accent-soft text-on-accent-soft' : 'text-primary',
            ).forEach((name) => control.classList.toggle(name, active));

            classList(
                sidebar ? control.dataset.navIdle : control.dataset.mobIdle,
                sidebar ? 'text-ink-secondary' : 'text-muted',
            ).forEach((name) => control.classList.toggle(name, !active));
        }

        control.setAttribute('aria-current', active ? 'page' : 'false');
    };

    let activeKey = panels[0].dataset.dashboardPanel;

    const activate = (key) => {
        const match = panels.find((panel) => panel.dataset.dashboardPanel === key);
        if (!match) {
            return;
        }

        activeKey = key;
        panels.forEach((panel) => panel.toggleAttribute('hidden', panel !== match));

        controls.forEach((control) => {
            const target = control.dataset.navItem ?? control.dataset.mobItem ?? control.dataset.navLink;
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
        if (control.tagName === 'A') {
            return;
        }

        control.addEventListener('click', () => activate(control.dataset.navItem ?? control.dataset.mobItem));
    });

    window.addEventListener('hashchange', () => {
        const next = window.location.hash.replace('#', '');
        if (next && panels.some((panel) => panel.dataset.dashboardPanel === next)) {
            activate(next);
        }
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

    document.addEventListener('kachei:language', () => activate(activeKey));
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
});

/* --------------------------------------------- landing: how it works tabs */

onReady(() => {
    if (pageKey() !== 'landing') {
        return;
    }

    const tabs = $$('[data-hiw-tab]');
    const customers = $('#hiw-modern-customers');
    const professionals = $('#hiw-modern-professionals');
    const container = $('#hiw-modern-container');

    if (!tabs.length || !customers || !professionals) {
        return;
    }

    const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const paintPayoff = (audience) => {
        $$('[data-payoff]').forEach((el) => {
            el.toggleAttribute('hidden', el.dataset.payoff !== audience);
        });
    };

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const audience = tab.dataset.hiwTab;

            tabs.forEach((candidate) => {
                const active = candidate === tab;
                candidate.setAttribute('aria-selected', active ? 'true' : 'false');
                candidate.classList.toggle('bg-primary', active);
                candidate.classList.toggle('text-on-primary', active);
                candidate.classList.toggle('shadow-sm', active);
                candidate.classList.toggle('bg-transparent', !active);
                candidate.classList.toggle('text-body', !active);
            });

            const apply = () => {
                customers.toggleAttribute('hidden', audience !== 'customers');
                professionals.toggleAttribute('hidden', audience !== 'professionals');
                paintPayoff(audience);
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

/* ------------------------------------------------ landing: FAQ accordion */

onReady(() => {
    const accordion = $('[data-faq-accordion]');
    if (!accordion) {
        return;
    }

    const items = $$('[data-faq-item]', accordion);
    items.forEach((item) => {
        const trigger = $('[data-faq-trigger]', item);
        if (!trigger) {
            return;
        }

        trigger.addEventListener('click', () => {
            const isOpen = item.dataset.open === 'true';

            items.forEach((other) => {
                other.dataset.open = 'false';
                $('[data-faq-trigger]', other)?.setAttribute('aria-expanded', 'false');
            });

            if (!isOpen) {
                item.dataset.open = 'true';
                trigger.setAttribute('aria-expanded', 'true');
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
        const activeClasses = ['bg-white', 'text-primary-dark', 'shadow-sm'];
        const idleClasses = ['text-white/75', 'hover:bg-white/10', 'hover:text-white'];

        links.forEach((link) => {
            const active = link.dataset.navLink === id;

            activeClasses.forEach((name) => link.classList.toggle(name, active));
            idleClasses.forEach((name) => link.classList.toggle(name, !active));

            if (active) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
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

    const openIcon = $('[data-menu-icon="open"]', button);
    const closeIcon = $('[data-menu-icon="close"]', button);

    const paintLabel = (open) => {
        const words = dict(pageKey(), readLocale());
        const fallback = open ? 'Close menu' : 'Open menu';

        button.setAttribute('aria-label', words[open ? 'menu_close' : 'menu_open'] || fallback);
        openIcon?.classList.toggle('hidden', open);
        closeIcon?.classList.toggle('hidden', !open);
    };

    const setOpen = (open) => {
        menu.toggleAttribute('hidden', !open);
        button.setAttribute('aria-expanded', open ? 'true' : 'false');
        paintLabel(open);
    };

    paintLabel(false);

    button.addEventListener('click', () => {
        setOpen(menu.hasAttribute('hidden'));
    });

    document.addEventListener('kachei:language', () => {
        paintLabel(!menu.hasAttribute('hidden'));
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

    window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
        if (event.matches) {
            setOpen(false);
        }
    });
});

/* ------------------------------------- registration: customer / vendor path
   Only registration keeps the role toggle. Sign-in is a single unified form.
   -------------------------------------------------------------------------- */

onReady(() => {
    const roleButtons = $$('[data-role-btn]');
    if (!roleButtons.length) {
        return;
    }

    const page = pageKey();
    const shell = $('[data-auth-shell]');
    const form = $('[data-register-form]');
    const loginLink = $('[data-auth-login-link]');

    const setRole = (role) => {
        $$('[data-role-btn]').forEach((btn) => {
            const active = btn.dataset.roleBtn === role;
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        $$('[data-role-pane]').forEach((pane) => {
            pane.toggleAttribute('hidden', pane.dataset.rolePane !== role);
        });

        $$('[data-role-only]').forEach((block) => {
            block.toggleAttribute('hidden', block.dataset.roleOnly !== role);
        });

        if (form && shell) {
            const action = role === 'vendor' ? shell.dataset.registerVendorUrl : shell.dataset.registerUrl;
            if (action) {
                form.action = action;
            }
        }

        if (loginLink && shell) {
            const href = role === 'vendor' ? shell.dataset.authLoginVendorUrl : shell.dataset.authLoginUrl;
            if (href) {
                loginLink.href = href;
            }
        }

        document.documentElement.dataset.role = role;
        translate(page, readLocale());
    };

    roleButtons.forEach((btn) => {
        btn.addEventListener('click', () => setRole(btn.dataset.roleBtn));
    });

    const initialRole = shell?.dataset.initialRole === 'vendor' ? 'vendor' : 'customer';
    setRole(initialRole);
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
