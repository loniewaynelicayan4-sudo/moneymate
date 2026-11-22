import Chart from 'chart.js/auto';

window.Chart = Chart;

const currencyFormatter = (symbol) => (value) =>
    `${symbol}${Number(value).toLocaleString('en-PH', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    })}`;

function initCharts() {
    document.querySelectorAll('canvas[data-chart-config]').forEach((canvas) => {
        if (canvas.dataset.chartReady === 'true') {
            return;
        }

        let config;

        try {
            config = JSON.parse(canvas.dataset.chartConfig);
        } catch {
            return;
        }

        const symbol = canvas.dataset.currencySymbol ?? '₱';
        const format = currencyFormatter(symbol);
        const isDoughnut = config.type === 'doughnut';
        const legendOptions = config.options?.plugins?.legend ?? {};

        config.options = {
            responsive: true,
            maintainAspectRatio: false,
            ...config.options,
            plugins: {
                legend: {
                    ...legendOptions,
                    display: legendOptions.display ?? isDoughnut,
                    position: legendOptions.position ?? 'bottom',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 8,
                        boxHeight: 8,
                        padding: 16,
                        color: '#50617B',
                        font: { family: 'Inter', size: 12 },
                        ...(legendOptions.labels ?? {}),
                    },
                },
                tooltip: {
                    backgroundColor: '#172B4D',
                    padding: 12,
                    cornerRadius: 8,
                    titleFont: { family: 'Inter', size: 12, weight: '600' },
                    bodyFont: { family: 'Inter', size: 12 },
                    callbacks: {
                        label: (context) => {
                            const value = isDoughnut ? context.parsed : context.parsed.y;
                            const label = isDoughnut ? context.label : context.dataset.label;

                            return `${label}: ${format(value)}`;
                        },
                    },
                },
            },
        };

        if (!isDoughnut) {
            config.options.scales = {
                x: {
                    grid: { display: false },
                    ticks: { color: '#7B879A', font: { family: 'Inter', size: 12 } },
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#E7ECF3' },
                    border: { display: false },
                    ticks: {
                        color: '#7B879A',
                        font: { family: 'Inter', size: 12 },
                        callback: (value) => format(value),
                    },
                },
            };
        }

        new Chart(canvas, config);
        canvas.dataset.chartReady = 'true';
    });
}

function initDialogs() {
    document.querySelectorAll('[data-open-dialog]').forEach((button) => {
        button.addEventListener('click', () => {
            const dialog = document.querySelector(button.dataset.openDialog);
            dialog?.showModal();
        });
    });

    document.querySelectorAll('[data-close-dialog]').forEach((button) => {
        button.addEventListener('click', () => {
            button.closest('dialog')?.close();
        });
    });
}

function initToasts() {
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        let timeout;

        const dismiss = () => {
            window.clearTimeout(timeout);
            toast.classList.add('opacity-0', 'translate-y-2');
            window.setTimeout(() => toast.remove(), 200);
        };

        toast.querySelector('[data-toast-close]')?.addEventListener('click', dismiss);
        timeout = window.setTimeout(dismiss, 5000);
    });
}

function initDescriptionCounter() {
    const description = document.querySelector('[data-description-input]');
    const counter = document.querySelector('[data-description-counter]');

    if (!description || !counter) {
        return;
    }

    const update = () => {
        counter.textContent = `${description.value.length} / 200`;
    };

    description.addEventListener('input', update);
    update();
}

function initBalancePreview() {
    const amount = document.querySelector('[data-amount-input]');
    const preview = document.querySelector('[data-balance-preview]');
    const typeInputs = document.querySelectorAll('[data-type-input]');

    if (!amount || !preview) {
        return;
    }

    const currentBalance = Number(preview.dataset.currentBalance ?? 0);
    const symbol = preview.dataset.currencySymbol ?? '₱';

    const update = () => {
        const selectedType = document.querySelector('[data-type-input]:checked')?.value ?? 'expense';
        const value = Number(amount.value || 0);
        const next = selectedType === 'income' ? currentBalance + value : currentBalance - value;

        preview.textContent = `${next < 0 ? '−' : ''}${symbol}${Math.abs(next).toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        })}`;
        preview.classList.toggle('text-danger', next < 0);
        preview.classList.toggle('text-success', next >= 0);
    };

    amount.addEventListener('input', update);
    typeInputs.forEach((input) => input.addEventListener('change', update));
    update();
}

function initPasswordToggles() {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = button.parentElement?.querySelector('[data-password-input]');

            if (!input) {
                return;
            }

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });
    });
}

function initCategoryFilter() {
    const select = document.querySelector('[data-category-select]');
    const typeInputs = document.querySelectorAll('[data-type-input]');

    if (!select || typeInputs.length === 0) {
        return;
    }

    const selections = new Map();
    let currentType = document.querySelector('[data-type-input]:checked')?.value ?? 'expense';

    const filter = () => {
        if (select.value !== '') {
            selections.set(currentType, select.value);
        }

        const type = document.querySelector('[data-type-input]:checked')?.value ?? 'expense';

        select.querySelectorAll('option[data-type]').forEach((option) => {
            const matches = option.dataset.type === type;
            option.hidden = !matches;
            option.disabled = !matches;
        });

        const remembered = selections.get(type);
        const optionExists = remembered && [...select.options].some((option) => option.value === remembered && !option.disabled);

        select.value = optionExists ? remembered : '';
        currentType = type;
    };

    typeInputs.forEach((input) => input.addEventListener('change', filter));
    filter();
}

function initConfirmForms() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
}

function initUserMenus() {
    const menus = document.querySelectorAll('details[data-user-menu]');

    if (menus.length === 0) {
        return;
    }

    const closeMenus = (except) => {
        menus.forEach((menu) => {
            if (menu !== except) {
                menu.open = false;
            }
        });
    };

    menus.forEach((menu) => {
        menu.addEventListener('toggle', () => {
            if (menu.open) {
                closeMenus(menu);
            }
        });

        menu.addEventListener('click', (event) => {
            if (event.target.closest('a, button')) {
                menu.open = false;
            }
        });
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('details[data-user-menu]')) {
            closeMenus();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMenus();
        }
    });
}

function initSplashScreen() {
    const splash = document.querySelector('[data-splash]');

    if (!splash) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const transitionDelay = reduceMotion ? 0 : 420;
    const minimumVisible = reduceMotion ? 100 : 900;
    const maximumVisible = 8000;
    const startedAt = performance.now();

    let windowLoaded = document.readyState === 'complete';
    let fontsReady = !document.fonts;
    let hasHidden = false;
    let hideTimer;
    let transitionTimer;
    let safetyTimer;

    document.documentElement.classList.add('splash-active');

    const finishHiding = () => {
        splash.dataset.state = 'hidden';
        splash.setAttribute('aria-hidden', 'true');
    };

    const beginHiding = () => {
        if (hasHidden) {
            return;
        }

        window.clearTimeout(hideTimer);
        window.clearTimeout(transitionTimer);
        window.clearTimeout(safetyTimer);
        hasHidden = true;

        splash.dataset.state = 'leaving';
        splash.setAttribute('aria-busy', 'false');
        document.documentElement.classList.remove('splash-active');

        transitionTimer = window.setTimeout(finishHiding, transitionDelay);
    };

    const scheduleHiding = () => {
        if (!windowLoaded || !fontsReady || hasHidden) {
            return;
        }

        window.clearTimeout(hideTimer);
        const wait = Math.max(0, minimumVisible - (performance.now() - startedAt));

        hideTimer = window.setTimeout(beginHiding, wait);
    };

    const afterPaint = () => {
        window.requestAnimationFrame(() => {
            window.requestAnimationFrame(scheduleHiding);
        });
    };

    if (!windowLoaded) {
        window.addEventListener('load', () => {
            windowLoaded = true;
            afterPaint();
        }, { once: true });
    } else {
        afterPaint();
    }

    if (document.fonts) {
        document.fonts.ready
            .then(() => {
                fontsReady = true;
                afterPaint();
            })
            .catch(() => {
                fontsReady = true;
                afterPaint();
            });
    }

    safetyTimer = window.setTimeout(beginHiding, maximumVisible);

    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            beginHiding();
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initSplashScreen();
    initUserMenus();
    initCharts();
    initDialogs();
    initToasts();
    initDescriptionCounter();
    initBalancePreview();
    initPasswordToggles();
    initCategoryFilter();
    initConfirmForms();
});
