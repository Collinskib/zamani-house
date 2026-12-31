const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
const moneyFormatter = new Intl.NumberFormat('en-KE', {
    style: 'currency',
    currency: 'KES',
    maximumFractionDigits: 0,
});

const select = (selector, scope = document) => scope.querySelector(selector);
const selectAll = (selector, scope = document) => [...scope.querySelectorAll(selector)];

const escapeHtml = (value) => String(value ?? '').replace(/[&<>'"]/g, (character) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    "'": '&#039;',
    '"': '&quot;',
}[character]));

const formatMoney = (amount) => moneyFormatter.format(Number(amount || 0)).replace('Ksh', 'KSh');

function finishLoader() {
    select('#page-loader')?.classList.add('is-loaded');
}

window.addEventListener('load', () => window.setTimeout(finishLoader, prefersReducedMotion ? 0 : 320), { once: true });
window.setTimeout(finishLoader, 1600);

const header = select('#site-header');
function updateHeaderState() {
    header?.classList.toggle('is-scrolled', window.scrollY > 24);
}

updateHeaderState();
window.addEventListener('scroll', updateHeaderState, { passive: true });

const menuButton = select('#mobile-menu-button');
const mobileMenu = select('#mobile-menu');

function setMobileMenu(open) {
    if (!menuButton || !mobileMenu) {
        return;
    }

    menuButton.setAttribute('aria-expanded', String(open));
    mobileMenu.classList.toggle('hidden', !open);
    header?.classList.toggle('menu-open', open);
}

menuButton?.addEventListener('click', () => {
    setMobileMenu(menuButton.getAttribute('aria-expanded') !== 'true');
});

selectAll('#mobile-menu a').forEach((link) => {
    link.addEventListener('click', () => setMobileMenu(false));
});

if (prefersReducedMotion) {
    selectAll('video[autoplay]').forEach((video) => {
        video.removeAttribute('autoplay');
        video.pause();
    });
}

const revealElements = selectAll('[data-reveal]');
if (prefersReducedMotion) {
    revealElements.forEach((element) => element.classList.add('is-visible'));
} else if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            entry.target.classList.add('is-visible');
            revealObserver.unobserve(entry.target);
        });
    }, { threshold: 0.16, rootMargin: '0px 0px -6% 0px' });

    revealElements.forEach((element) => revealObserver.observe(element));
} else {
    revealElements.forEach((element) => element.classList.add('is-visible'));
}

function buildOdometer(element) {
    const target = String(element.dataset.value || '0');
    element.innerHTML = target.split('').map((digit, index) => {
        const strip = Array.from({ length: 10 }, (_, number) => `<span>${number}</span>`).join('');

        return `<span class="odometer-digit" aria-hidden="true"><span class="odometer-strip" data-digit="${digit}" style="--digit-delay:${index * 72}ms">${strip}</span></span>`;
    }).join('');
}

function settleOdometer(element) {
    selectAll('.odometer-strip', element).forEach((strip) => {
        const rowHeight = strip.firstElementChild?.getBoundingClientRect().height || 0;
        strip.style.transform = `translateY(-${Number(strip.dataset.digit || 0) * rowHeight}px)`;
    });
}

const odometers = selectAll('.odometer[data-value]');
odometers.forEach(buildOdometer);

if (prefersReducedMotion || !('IntersectionObserver' in window)) {
    odometers.forEach(settleOdometer);
} else {
    const odometerObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                return;
            }

            settleOdometer(entry.target);
            odometerObserver.unobserve(entry.target);
        });
    }, { threshold: 0.55 });

    odometers.forEach((element) => odometerObserver.observe(element));
}

const diningTabs = selectAll('[data-dining-tab]');
const diningPanels = selectAll('[data-dining-panel]');

function activateDiningPanel(tab) {
    diningTabs.forEach((item) => {
        const active = item === tab;
        item.setAttribute('aria-selected', String(active));
        item.tabIndex = active ? 0 : -1;
    });

    diningPanels.forEach((panel) => {
        const active = panel.id === tab.getAttribute('aria-controls');
        panel.classList.toggle('is-active', active);
        panel.setAttribute('aria-hidden', String(!active));
    });
}

diningTabs.forEach((tab, index) => {
    tab.addEventListener('click', () => activateDiningPanel(tab));
    tab.addEventListener('keydown', (event) => {
        if (!['ArrowLeft', 'ArrowRight'].includes(event.key)) {
            return;
        }

        event.preventDefault();
        const direction = event.key === 'ArrowRight' ? 1 : -1;
        const next = diningTabs[(index + direction + diningTabs.length) % diningTabs.length];
        next.focus();
        activateDiningPanel(next);
    });
});


selectAll('[data-rate-shortcut]').forEach((shortcut) => {
    shortcut.addEventListener('click', () => {
        if (availabilityForm?.elements.rate_type) {
            availabilityForm.elements.rate_type.value = shortcut.dataset.rateShortcut;
        }
    });
});

const isoDate = (date) => date.toISOString().slice(0, 10);
const addDays = (dateString, days) => {
    const date = new Date(`${dateString}T12:00:00`);
    date.setDate(date.getDate() + days);

    return isoDate(date);
};

const today = isoDate(new Date());
const availabilityForm = select('#availability-form');
const availabilityResults = select('#availability-results');
const availabilityGrid = select('#availability-results-grid');
const availabilitySummary = select('#availability-summary');
const availabilityError = select('#availability-error');
const availabilitySubmit = select('#availability-submit');
let availabilityRequestId = 0;
let availabilityAbortController = null;

function setAvailabilityLoading(loading) {
    if (!availabilitySubmit) {
        return;
    }

    availabilitySubmit.disabled = loading;
    select('#availability-submit-label').textContent = loading ? 'Checking' : 'Check availability';
    select('#availability-spinner')?.classList.toggle('hidden', !loading);
}

function setAvailabilityError(message = '') {
    if (availabilityError) {
        availabilityError.textContent = message;
    }
}

function syncDepartureMinimum() {
    if (!availabilityForm) {
        return;
    }

    const checkIn = availabilityForm.elements.check_in;
    const checkOut = availabilityForm.elements.check_out;
    checkIn.min = today;
    checkOut.min = checkIn.value ? addDays(checkIn.value, 1) : addDays(today, 1);

    if (checkIn.value && checkOut.value && checkOut.value <= checkIn.value) {
        checkOut.value = addDays(checkIn.value, 1);
    }
}

availabilityForm?.elements.check_in?.addEventListener('change', syncDepartureMinimum);
syncDepartureMinimum();

function readStayForm() {
    if (!availabilityForm) {
        return {};
    }

    return {
        checkIn: availabilityForm.elements.check_in.value,
        checkOut: availabilityForm.elements.check_out.value,
        rooms: availabilityForm.elements.rooms.value,
        adults: availabilityForm.elements.adults.value,
        children: availabilityForm.elements.children.value,
        rateType: availabilityForm.elements.rate_type.value,
    };
}

function renderAvailability(data, stay) {
    if (!availabilityResults || !availabilityGrid || !availabilitySummary) {
        return;
    }

    availabilitySummary.textContent = `${data.nights} ${data.nights === 1 ? 'night' : 'nights'} · ${stay.rooms} ${Number(stay.rooms) === 1 ? 'room' : 'rooms'} · ${data.rate_type === 'resident' ? 'Kenyan resident rate' : 'International rate'}`;
    availabilityGrid.innerHTML = '';

    data.rooms.forEach((room, index) => {
        const card = document.createElement('article');
        card.className = 'availability-card overflow-hidden rounded-2xl border border-ink/10 bg-white shadow-card';
        card.style.setProperty('--result-delay', `${Math.min(index * 72, 160)}ms`);
        card.innerHTML = `
            <div class="grid gap-0 sm:grid-cols-[11rem_1fr]">
                <img src="${escapeHtml(room.image)}" alt="${escapeHtml(room.name)}" width="1280" height="853" class="h-36 w-full object-cover sm:h-full">
                <div class="p-4 sm:p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="font-display text-2xl leading-none tracking-[-0.03em]">${escapeHtml(room.name)}</h3>
                            <p class="mt-2 text-sm text-ink/62">${room.size} sqm · ${escapeHtml(room.bed)} · ${escapeHtml(room.view)}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[0.68rem] font-extrabold uppercase tracking-[0.14em] text-brass">Total stay</p>
                            <p class="mt-1 text-lg font-extrabold">${formatMoney(room.total)}</p>
                            <p class="text-xs text-ink/54">${formatMoney(room.nightly_rate)} nightly</p>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm font-semibold ${room.available ? 'text-ocean' : 'text-copper'}">${escapeHtml(room.availability_note)}</p>
                        <button type="button" class="btn btn-dark !min-h-10 px-4 py-2" data-open-booking data-room="${escapeHtml(room.slug)}" data-check-in="${escapeHtml(stay.checkIn)}" data-check-out="${escapeHtml(stay.checkOut)}" data-rooms="${escapeHtml(stay.rooms)}" data-adults="${escapeHtml(stay.adults)}" data-children="${escapeHtml(stay.children)}" data-rate-type="${escapeHtml(stay.rateType)}" ${room.available ? '' : 'disabled'}>
                            Reserve
                        </button>
                    </div>
                </div>
            </div>`;
        availabilityGrid.appendChild(card);
    });

    availabilityResults.hidden = false;
    availabilityResults.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'nearest' });
}

availabilityForm?.addEventListener('submit', async (event) => {
    event.preventDefault();

    if (!availabilityForm.reportValidity()) {
        return;
    }

    syncDepartureMinimum();
    const requestId = ++availabilityRequestId;
    availabilityAbortController?.abort();
    availabilityAbortController = new AbortController();
    const timeout = window.setTimeout(() => availabilityAbortController?.abort(), 11000);
    const stay = readStayForm();

    setAvailabilityError('');
    setAvailabilityLoading(true);

    try {
        const response = await fetch(availabilityForm.action, {
            method: 'POST',
            body: new FormData(availabilityForm),
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            signal: availabilityAbortController.signal,
        });
        const data = await response.json().catch(() => ({}));

        if (requestId !== availabilityRequestId) {
            return;
        }

        if (response.status === 422) {
            const firstError = Object.values(data.errors || {}).flat()[0];
            setAvailabilityError(firstError || 'Please check the dates and guest details.');
            return;
        }

        if (!response.ok) {
            setAvailabilityError(response.status === 429 ? 'Too many checks in a short time. Please wait a moment and retry.' : 'Availability could not be checked just now. Please retry.');
            return;
        }

        renderAvailability(data, stay);
    } catch (error) {
        if (requestId === availabilityRequestId) {
            setAvailabilityError(error.name === 'AbortError'
                ? 'The availability request timed out. Check your connection and retry.'
                : 'The connection dropped before availability returned. Your dates are still here — retry when ready.');
        }
    } finally {
        window.clearTimeout(timeout);
        if (requestId === availabilityRequestId) {
            setAvailabilityLoading(false);
        }
    }
});

const bookingDialog = select('#booking-dialog');
const bookingForm = select('#booking-form');
const bookingSuccess = select('#booking-success');
const bookingSubmit = select('#booking-submit');
const bookingErrorSummary = select('#booking-error-summary');
let bookingAbortController = null;
let bookingRequestId = 0;
let bookingCompleted = false;

function newIdempotencyKey() {
    if (window.crypto?.randomUUID) {
        return window.crypto.randomUUID();
    }

    return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (character) => {
        const random = Math.random() * 16 | 0;
        const value = character === 'x' ? random : (random & 0x3 | 0x8);

        return value.toString(16);
    });
}

function setBookingLoading(loading) {
    if (!bookingSubmit) {
        return;
    }

    bookingSubmit.disabled = loading;
    select('#booking-submit-label').textContent = loading ? 'Sending request' : 'Request reservation';
    select('#booking-submit-spinner')?.classList.toggle('hidden', !loading);
}

function setBookingErrorSummary(message = '') {
    if (!bookingErrorSummary) {
        return;
    }

    bookingErrorSummary.textContent = message;
    bookingErrorSummary.classList.toggle('hidden', !message);
}

function clearBookingFieldErrors() {
    selectAll('[data-error-for]', bookingForm).forEach((error) => {
        error.textContent = '';
    });
    selectAll('[aria-invalid="true"]', bookingForm).forEach((field) => {
        field.setAttribute('aria-invalid', 'false');
    });
}

function showBookingFieldErrors(errors = {}) {
    clearBookingFieldErrors();
    Object.entries(errors).forEach(([field, messages]) => {
        const error = select(`[data-error-for="${field}"]`, bookingForm);
        const input = bookingForm?.elements[field];

        if (error) {
            error.textContent = messages[0] || 'Check this field.';
        }

        if (input instanceof HTMLElement) {
            input.setAttribute('aria-invalid', 'true');
        }
    });
}

function setBookingField(name, value) {
    if (!bookingForm || value === undefined || value === null || !(name in bookingForm.elements)) {
        return;
    }

    bookingForm.elements[name].value = value;
}

function openBookingDialog(dataset = {}) {
    if (!bookingDialog || !bookingForm) {
        return;
    }

    const stay = readStayForm();
    const fallbackCheckIn = stay.checkIn || addDays(today, 7);
    const fallbackCheckOut = stay.checkOut || addDays(fallbackCheckIn, 2);

    setBookingField('room_type', dataset.room || bookingForm.elements.room_type.value);
    setBookingField('check_in', dataset.checkIn || fallbackCheckIn);
    setBookingField('check_out', dataset.checkOut || fallbackCheckOut);
    setBookingField('rooms', dataset.rooms || stay.rooms || '1');
    setBookingField('adults', dataset.adults || stay.adults || '2');
    setBookingField('children', dataset.children ?? stay.children ?? '0');
    setBookingField('rate_type', dataset.rateType || stay.rateType || 'resident');

    if (bookingCompleted || !bookingForm.elements.idempotency_key.value) {
        bookingForm.elements.idempotency_key.value = newIdempotencyKey();
    }

    bookingCompleted = false;
    bookingForm.hidden = false;
    bookingSuccess.hidden = true;
    setBookingErrorSummary('');
    clearBookingFieldErrors();

    if (!bookingDialog.open) {
        bookingDialog.showModal();
    }

    bookingDialog.classList.remove('is-closing');
    window.setTimeout(() => bookingForm.elements.guest_name?.focus({ preventScroll: true }), prefersReducedMotion ? 0 : 180);
}

document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-open-booking]');

    if (!trigger) {
        return;
    }

    openBookingDialog(trigger.dataset);
});

function closeBookingDialog() {
    if (!bookingDialog?.open) {
        return;
    }

    if (prefersReducedMotion) {
        bookingDialog.close();
        return;
    }

    bookingDialog.classList.add('is-closing');
    window.setTimeout(() => {
        bookingDialog.close();
        bookingDialog.classList.remove('is-closing');
    }, 150);
}

bookingDialog?.addEventListener('cancel', (event) => {
    event.preventDefault();
    closeBookingDialog();
});

bookingDialog?.addEventListener('click', (event) => {
    if (event.target === bookingDialog) {
        closeBookingDialog();
    }
});

selectAll('[data-close-dialog]').forEach((button) => {
    button.addEventListener('click', closeBookingDialog);
});

bookingForm?.addEventListener('input', (event) => {
    if (!(event.target instanceof HTMLElement)) {
        return;
    }

    event.target.setAttribute('aria-invalid', 'false');
    const error = select(`[data-error-for="${event.target.getAttribute('name')}"]`, bookingForm);

    if (error) {
        error.textContent = '';
    }
});

bookingForm?.addEventListener('submit', async (event) => {
    event.preventDefault();

    ['guest_name', 'guest_email', 'guest_phone', 'special_requests'].forEach((name) => {
        const field = bookingForm.elements[name];
        if (field && typeof field.value === 'string') {
            field.value = field.value.trim();
        }
    });

    if (!bookingForm.reportValidity()) {
        return;
    }

    const requestId = ++bookingRequestId;
    bookingAbortController?.abort();
    bookingAbortController = new AbortController();
    const timeout = window.setTimeout(() => bookingAbortController?.abort(), 12000);

    setBookingErrorSummary('');
    clearBookingFieldErrors();
    setBookingLoading(true);

    try {
        const response = await fetch(bookingForm.action, {
            method: 'POST',
            body: new FormData(bookingForm),
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            signal: bookingAbortController.signal,
        });
        const data = await response.json().catch(() => ({}));

        if (requestId !== bookingRequestId) {
            return;
        }

        if (response.status === 422) {
            showBookingFieldErrors(data.errors || {});
            setBookingErrorSummary('A few details need attention before we can send the request.');
            return;
        }

        if (!response.ok) {
            setBookingErrorSummary(response.status === 429
                ? 'Too many requests in a short time. Please wait a moment, then retry.'
                : 'The reservation request could not be sent just now. Your details are still here — retry when ready.');
            return;
        }

        bookingCompleted = true;
        bookingForm.hidden = true;
        bookingSuccess.hidden = false;
        select('#booking-reference').textContent = data.reference || 'Pending';
        select('#booking-success-room').textContent = data.room_name || 'Your selected room';
        select('#booking-success-total').textContent = `${formatMoney(data.total_amount)} estimated total`;

        const check = select('.success-check', bookingSuccess);
        if (check) {
            check.classList.remove('success-check');
            void check.getBoundingClientRect();
            check.classList.add('success-check');
        }
    } catch (error) {
        if (requestId === bookingRequestId) {
            setBookingErrorSummary(error.name === 'AbortError'
                ? 'The request timed out. Your details are preserved; retry when your connection is steady.'
                : 'The connection dropped while sending. Your details are preserved; retry when ready.');
        }
    } finally {
        window.clearTimeout(timeout);
        if (requestId === bookingRequestId) {
            setBookingLoading(false);
        }
    }
});

const offlineBanner = select('#offline-banner');
function updateOfflineBanner() {
    offlineBanner?.classList.toggle('is-visible', !navigator.onLine);
}

window.addEventListener('offline', updateOfflineBanner);
window.addEventListener('online', updateOfflineBanner);
updateOfflineBanner();
