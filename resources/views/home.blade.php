<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Zamani House is a fictional luxury coastal hotel concept in Diani, Kenya, built as a Laravel UI sample.">
    <title>Zamani House · Coastal Hotel Concept, Diani Kenya</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-hidden bg-ivory font-sans text-ink antialiased">
    <a href="#main" class="skip-link">Skip to content</a>

    <div id="page-loader" class="edge-loader" aria-hidden="true">
        <div class="edge-loader__mark">ZH</div>
    </div>

    <header id="site-header" class="site-header fixed inset-x-0 top-0 z-50">
        <nav class="mx-auto flex h-20 max-w-[90rem] items-center justify-between px-5 sm:px-8 lg:px-10" aria-label="Primary navigation">
            <a href="#top" class="flex items-center gap-3" aria-label="Zamani House home">
                <span class="grid h-11 w-11 place-items-center rounded-full border border-current font-display text-xl tracking-[-0.06em]">ZH</span>
                <span class="leading-none">
                    <span class="block font-display text-[1.55rem] tracking-[-0.045em]">Zamani House</span>
                    <span class="mt-1 block text-[0.62rem] font-extrabold uppercase tracking-[0.22em] opacity-70">Diani Beach · Kenya</span>
                </span>
            </a>

            <div class="hidden items-center gap-8 text-[0.74rem] font-extrabold uppercase tracking-[0.15em] lg:flex">
                <a class="nav-link" href="#stay">Stay</a>
                <a class="nav-link" href="#dining">Dining</a>
                <a class="nav-link" href="#wellness">Wellness</a>
                <a class="nav-link" href="#experiences">Experiences</a>
                <a class="nav-link" href="#offers">Offers</a>
            </div>

            <div class="flex items-center gap-3">
                <a href="#booking" class="btn btn-outline nav-reserve !min-h-11 px-5 py-3">Reserve</a>
                <button id="mobile-menu-button" type="button" class="grid h-11 w-11 place-items-center rounded-full border border-current lg:hidden" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu">
                    <span class="relative block h-px w-5 bg-current before:absolute before:-top-1.5 before:block before:h-px before:w-5 before:bg-current after:absolute after:top-1.5 after:block after:h-px after:w-5 after:bg-current"></span>
                </button>
            </div>
        </nav>

        <div id="mobile-menu" class="hidden border-t border-ink/10 bg-ivory px-5 py-5 text-ink shadow-lifted lg:hidden">
            <div class="grid gap-1 text-sm font-extrabold uppercase tracking-[0.14em]">
                <a class="rounded-xl px-4 py-3 transition hover:bg-white" href="#stay">Stay</a>
                <a class="rounded-xl px-4 py-3 transition hover:bg-white" href="#dining">Dining</a>
                <a class="rounded-xl px-4 py-3 transition hover:bg-white" href="#wellness">Wellness</a>
                <a class="rounded-xl px-4 py-3 transition hover:bg-white" href="#experiences">Experiences</a>
                <a class="rounded-xl px-4 py-3 transition hover:bg-white" href="#offers">Offers</a>
                <a class="rounded-xl px-4 py-3 text-copper transition hover:bg-white" href="#booking">Reserve a stay</a>
            </div>
        </div>
    </header>

    <main id="main">
        <section id="top" class="relative flex min-h-[100svh] flex-col overflow-hidden bg-canopy text-ivory">
            <div class="absolute inset-0">
                <video class="hero-video h-full w-full object-cover" autoplay muted loop playsinline preload="metadata" poster="{{ asset('media/hero-coast-poster.webp') }}" aria-hidden="true">
                    <source src="{{ asset('media/hero-coast.mp4') }}" type="video/mp4">
                </video>
                <div class="hero-vignette absolute inset-0"></div>
            </div>

            <div class="relative z-10 mx-auto flex w-full max-w-[90rem] flex-1 items-center px-5 pt-32 sm:px-8 lg:px-10">
                <div class="max-w-5xl pb-14 pt-10">
                    <p class="hero-support section-kicker !text-sand" style="--hero-delay: 90ms">Diani Beach · Kenya</p>
                    <h1 class="display-title mt-6 text-[clamp(3.7rem,10.5vw,10rem)] text-ivory">
                        <span class="hero-line" style="--hero-delay: 160ms"><span>The coast,</span></span>
                        <span class="hero-line" style="--hero-delay: 300ms"><span>held in coral</span></span>
                        <span class="hero-line" style="--hero-delay: 420ms"><span class="italic text-sand">stone.</span></span>
                    </h1>
                    <div class="mt-7 grid gap-8 md:grid-cols-[36rem_1fr] md:items-end">
                        <p class="hero-support max-w-xl text-lg leading-8 text-ivory/78" style="--hero-delay: 560ms">
                            A fictional Swahili-modern beach house where carved teak, palm shade, ocean air, and unhurried service shape the stay.
                        </p>
                        <div class="hero-support flex flex-wrap gap-3 md:justify-end" style="--hero-delay: 680ms">
                            <a href="#booking" class="btn btn-primary">Reserve your stay</a>
                            <a href="#house" class="btn btn-outline">Explore the house</a>
                        </div>
                    </div>
                </div>
            </div>

            <div id="booking" class="relative z-20 mx-auto w-full max-w-[90rem] scroll-mt-28 px-5 pb-7 sm:px-8 lg:px-10">
                <div class="booking-shell hero-support overflow-hidden rounded-[1.35rem] text-ink" style="--hero-delay: 820ms">
                    <form id="availability-form" action="{{ route('availability.check') }}" method="post" class="grid gap-x-5 gap-y-4 p-4 sm:grid-cols-2 sm:p-5 lg:grid-cols-[1.05fr_1.05fr_.72fr_.72fr_.72fr_1fr_auto] lg:items-end">
                        @csrf
                        <div>
                            <label for="check_in" class="field-label">Check in</label>
                            <input id="check_in" name="check_in" type="date" required class="field-control" autocomplete="off">
                        </div>
                        <div>
                            <label for="check_out" class="field-label">Check out</label>
                            <input id="check_out" name="check_out" type="date" required class="field-control" autocomplete="off">
                        </div>
                        <div>
                            <label for="rooms" class="field-label">Rooms</label>
                            <select id="rooms" name="rooms" class="field-control">
                                @for ($count = 1; $count <= 5; $count++)
                                    <option value="{{ $count }}">{{ $count }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label for="adults" class="field-label">Adults</label>
                            <select id="adults" name="adults" class="field-control">
                                @for ($count = 1; $count <= 8; $count++)
                                    <option value="{{ $count }}" @selected($count === 2)>{{ $count }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label for="children" class="field-label">Children</label>
                            <select id="children" name="children" class="field-control">
                                @for ($count = 0; $count <= 6; $count++)
                                    <option value="{{ $count }}">{{ $count }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label for="rate_type" class="field-label">Rate</label>
                            <select id="rate_type" name="rate_type" class="field-control">
                                <option value="resident">Kenyan resident</option>
                                <option value="international">International</option>
                            </select>
                        </div>
                        <button id="availability-submit" type="submit" class="btn btn-dark h-12 whitespace-nowrap px-6">
                            <span id="availability-spinner" class="spinner hidden" aria-hidden="true"></span>
                            <span id="availability-submit-label">Check availability</span>
                        </button>
                    </form>

                    <div class="px-4 pb-4 sm:px-5">
                        <p id="availability-error" class="field-error" role="alert" aria-live="polite"></p>
                    </div>

                    <div id="availability-results" class="availability-results border-t border-ink/10 bg-parchment/55 p-4 sm:p-5" hidden>
                        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                            <p class="text-[0.7rem] font-extrabold uppercase tracking-[0.16em] text-brass">Available stays</p>
                            <p id="availability-summary" class="text-sm font-semibold text-ink/62"></p>
                        </div>
                        <div id="availability-results-grid" class="grid gap-4 lg:grid-cols-3"></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="house" class="mx-auto max-w-[88rem] px-5 py-20 sm:px-8 sm:py-28 lg:px-10">
            <div class="grid gap-12 lg:grid-cols-[0.92fr_1.08fr] lg:items-end">
                <div data-reveal>
                    <p class="section-kicker">The house</p>
                    <h2 class="display-title mt-5 max-w-2xl text-[clamp(3rem,6.3vw,6.8rem)]">A slower kind of luxury.</h2>
                    <p class="body-copy mt-7 max-w-xl text-[1.02rem]">
                        Zamani House is imagined as a 38-key coastal retreat behind Diani's palms: coral stone walls, shaded courtyards, high woven roofs, and rooms arranged so the ocean is present without shouting. The sample borrows the clarity of Kenya's best hotel sites — fast booking, honest room details, dining as a destination, and resident-rate recognition — then gives it a quieter editorial voice.
                    </p>
                    <div class="mt-10 grid grid-cols-3 gap-5 border-y border-ink/12 py-6">
                        <div>
                            <p class="font-display text-5xl leading-none tracking-[-0.05em]"><span class="odometer" data-value="38" aria-label="38"></span></p>
                            <p class="mt-2 text-[0.68rem] font-extrabold uppercase tracking-[0.15em] text-ink/52">Keys</p>
                        </div>
                        <div>
                            <p class="font-display text-5xl leading-none tracking-[-0.05em]"><span class="odometer" data-value="120" aria-label="120"></span></p>
                            <p class="mt-2 text-[0.68rem] font-extrabold uppercase tracking-[0.15em] text-ink/52">Metres of beach</p>
                        </div>
                        <div>
                            <p class="font-display text-5xl leading-none tracking-[-0.05em]"><span class="odometer" data-value="3" aria-label="3"></span></p>
                            <p class="mt-2 text-[0.68rem] font-extrabold uppercase tracking-[0.15em] text-ink/52">Tables & bars</p>
                        </div>
                    </div>
                </div>

                <div class="relative min-h-[34rem]">
                    <div class="media-frame absolute left-0 top-0 h-[24rem] w-[72%] rounded-2xl" data-reveal="image">
                        <img src="{{ asset('media/lobby-main.webp') }}" alt="Palm-lined corridor at Zamani House" width="1280" height="853" loading="lazy">
                    </div>
                    <div class="media-frame absolute bottom-0 right-0 h-[21rem] w-[54%] rounded-2xl" data-reveal="image" style="--reveal-delay: 120ms">
                        <img src="{{ asset('media/garden-main.webp') }}" alt="Palm trees surrounding the resort pool" width="1280" height="792" loading="lazy">
                    </div>
                    <div class="absolute bottom-8 left-4 max-w-[15rem] rounded-2xl bg-forest p-5 text-ivory shadow-lifted sm:left-10" data-reveal style="--reveal-delay: 220ms">
                        <p class="font-display text-3xl leading-none tracking-[-0.04em]">Karibu means more than welcome here.</p>
                        <p class="mt-3 text-sm leading-6 text-ivory/70">It means the kettle is already on, the shade is already drawn, and nobody is rushing you toward the day.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="stay" class="mx-auto max-w-[88rem] scroll-mt-24 px-5 pb-20 sm:px-8 sm:pb-28 lg:px-10">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-6" data-reveal>
                <div>
                    <p class="section-kicker">Stay</p>
                    <h2 class="display-title mt-5 text-[clamp(3rem,6vw,6.4rem)]">Rooms with air around them.</h2>
                </div>
                <p class="body-copy max-w-md">Every key shows size, occupancy, bed arrangement, view, and a clear nightly rate before the booking conversation begins.</p>
            </div>

            <div class="grid gap-5 lg:grid-cols-3">
                <article class="room-card h-[32rem] lg:col-span-2 lg:h-[36rem]" data-reveal>
                    <div class="media-frame h-full rounded-none">
                        <img src="{{ asset('media/room-villa.webp') }}" alt="Private pool villa terrace at Zamani House" width="1280" height="853" loading="lazy">
                    </div>
                    <div class="absolute inset-x-0 bottom-0 z-[2] p-5 text-ivory sm:p-8">
                        <div class="flex flex-wrap gap-2">
                            <span class="spec-chip">124 sqm</span>
                            <span class="spec-chip">Sleeps 4</span>
                            <span class="spec-chip">Private plunge pool</span>
                        </div>
                        <div class="mt-5 flex flex-wrap items-end justify-between gap-5">
                            <div>
                                <h3 class="font-display text-5xl leading-none tracking-[-0.04em]">Zamani Pool Villa</h3>
                                <p class="mt-3 max-w-lg text-sm leading-6 text-ivory/76">Two bedrooms, shaded outdoor living, and butler service from sunrise coffee to evening bites.</p>
                            </div>
                            <div class="text-left sm:text-right">
                                <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-sand">From KSh 94,500</p>
                                <button type="button" class="btn btn-primary mt-3" data-open-booking data-room="zamani-pool-villa">Reserve villa</button>
                            </div>
                        </div>
                    </div>
                </article>

                <div class="grid gap-5">
                    <article class="room-card h-[17.5rem]" data-reveal style="--reveal-delay: 90ms">
                        <div class="media-frame h-full rounded-none">
                            <img src="{{ asset('media/room-suite.webp') }}" alt="Courtyard suite bedroom" width="1280" height="853" loading="lazy">
                        </div>
                        <div class="absolute inset-x-0 bottom-0 z-[2] p-5 text-ivory">
                            <div class="flex flex-wrap gap-2"><span class="spec-chip">68 sqm</span><span class="spec-chip">Sleeps 3</span></div>
                            <div class="mt-4 flex items-end justify-between gap-4">
                                <div>
                                    <h3 class="font-display text-3xl leading-none tracking-[-0.04em]">Courtyard Suite</h3>
                                    <p class="mt-2 text-xs font-extrabold uppercase tracking-[0.15em] text-sand">From KSh 54,800</p>
                                </div>
                                <button type="button" class="btn btn-outline !min-h-10 px-4 py-2" data-open-booking data-room="courtyard-suite">Reserve</button>
                            </div>
                        </div>
                    </article>

                    <article class="room-card h-[17.5rem]" data-reveal style="--reveal-delay: 160ms">
                        <div class="media-frame h-full rounded-none">
                            <img src="{{ asset('media/room-deluxe.webp') }}" alt="Ocean-facing deluxe room balcony" width="1280" height="853" loading="lazy">
                        </div>
                        <div class="absolute inset-x-0 bottom-0 z-[2] p-5 text-ivory">
                            <div class="flex flex-wrap gap-2"><span class="spec-chip">46 sqm</span><span class="spec-chip">Ocean balcony</span></div>
                            <div class="mt-4 flex items-end justify-between gap-4">
                                <div>
                                    <h3 class="font-display text-3xl leading-none tracking-[-0.04em]">Deluxe Ocean Room</h3>
                                    <p class="mt-2 text-xs font-extrabold uppercase tracking-[0.15em] text-sand">From KSh 33,500</p>
                                </div>
                                <button type="button" class="btn btn-outline !min-h-10 px-4 py-2" data-open-booking data-room="deluxe-ocean-room">Reserve</button>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section id="dining" class="scroll-mt-24 border-y border-ink/10 bg-parchment/45 py-20 sm:py-28">
            <div class="mx-auto grid max-w-[88rem] gap-12 px-5 sm:px-8 lg:grid-cols-[0.78fr_1.22fr] lg:px-10">
                <div class="lg:sticky lg:top-28 lg:self-start" data-reveal>
                    <p class="section-kicker">Dining</p>
                    <h2 class="display-title mt-5 text-[clamp(3rem,5.8vw,6.2rem)]">Three tables, one tide.</h2>
                    <p class="body-copy mt-7 max-w-lg">
                        The food story stays coastal Kenyan at heart: line-caught fish, coconut, lime, tamarind, wood fire, and produce that does not need much theatre. Menus change with the boats and the market.
                    </p>

                    <div class="mt-10 grid" role="tablist" aria-label="Dining venues">
                        <button type="button" role="tab" id="tab-terrace" aria-controls="panel-terrace" aria-selected="true" data-dining-tab class="dining-tab px-1 py-4 text-left">
                            <span class="block font-display text-3xl tracking-[-0.04em]">Pweza Terrace</span>
                            <span class="mt-1 block text-xs font-bold uppercase tracking-[0.14em] text-ink/48">Ocean grill · breakfast to late dinner</span>
                        </button>
                        <button type="button" role="tab" id="tab-bar" aria-controls="panel-bar" aria-selected="false" data-dining-tab tabindex="-1" class="dining-tab px-1 py-4 text-left">
                            <span class="block font-display text-3xl tracking-[-0.04em]">Mnazi Bar</span>
                            <span class="mt-1 block text-xs font-bold uppercase tracking-[0.14em] text-ink/48">Cocktails · palm shade · vinyl after dark</span>
                        </button>
                        <button type="button" role="tab" id="tab-chef" aria-controls="panel-chef" aria-selected="false" data-dining-tab tabindex="-1" class="dining-tab px-1 py-4 text-left">
                            <span class="block font-display text-3xl tracking-[-0.04em]">Chef's Counter</span>
                            <span class="mt-1 block text-xs font-bold uppercase tracking-[0.14em] text-ink/48">Eight seats · one seating · market menu</span>
                        </button>
                    </div>
                </div>

                <div class="dining-panels" data-reveal="image">
                    <article id="panel-terrace" role="tabpanel" aria-labelledby="tab-terrace" data-dining-panel class="dining-panel is-active">
                        <div class="media-frame h-[24rem] rounded-2xl sm:h-[31rem]">
                            <img src="{{ asset('media/dining-main.webp') }}" alt="Candlelit dinner service at Pweza Terrace" width="1280" height="853" loading="lazy">
                        </div>
                        <div class="mt-5 grid gap-5 rounded-2xl bg-mist p-5 shadow-card sm:grid-cols-[1fr_auto] sm:p-6">
                            <div>
                                <h3 class="font-display text-4xl leading-none tracking-[-0.04em]">Pweza Terrace</h3>
                                <p class="body-copy mt-3 max-w-xl text-sm">Wood-fired fish, coconut rice, grilled octopus, mango salads, and a breakfast table built around tropical fruit, mandazi, and proper coffee.</p>
                            </div>
                            <p class="self-end text-xs font-extrabold uppercase tracking-[0.15em] text-brass">06:30 — 22:30</p>
                        </div>
                    </article>

                    <article id="panel-bar" role="tabpanel" aria-labelledby="tab-bar" data-dining-panel class="dining-panel" aria-hidden="true">
                        <div class="media-frame h-[24rem] rounded-2xl sm:h-[31rem]">
                            <img src="{{ asset('media/bar-main.webp') }}" alt="Backlit cocktail shelves at Mnazi Bar" width="1280" height="961" loading="lazy">
                        </div>
                        <div class="mt-5 grid gap-5 rounded-2xl bg-mist p-5 shadow-card sm:grid-cols-[1fr_auto] sm:p-6">
                            <div>
                                <h3 class="font-display text-4xl leading-none tracking-[-0.04em]">Mnazi Bar</h3>
                                <p class="body-copy mt-3 max-w-xl text-sm">Copper-warm light, coastal vermouths, passionfruit sodas, aged rum, and a small vinyl library for evenings that should not end early.</p>
                            </div>
                            <p class="self-end text-xs font-extrabold uppercase tracking-[0.15em] text-brass">16:00 — late</p>
                        </div>
                    </article>

                    <article id="panel-chef" role="tabpanel" aria-labelledby="tab-chef" data-dining-panel class="dining-panel" aria-hidden="true">
                        <div class="media-frame h-[24rem] rounded-2xl sm:h-[31rem]">
                            <img src="{{ asset('media/dining-chef.webp') }}" alt="Chef plating a dish at the counter" width="1280" height="853" loading="lazy">
                        </div>
                        <div class="mt-5 grid gap-5 rounded-2xl bg-mist p-5 shadow-card sm:grid-cols-[1fr_auto] sm:p-6">
                            <div>
                                <h3 class="font-display text-4xl leading-none tracking-[-0.04em]">Chef's Counter</h3>
                                <p class="body-copy mt-3 max-w-xl text-sm">Eight seats facing the pass. The menu is written after the morning market and paired with coastal ferments, broths, and fire.</p>
                            </div>
                            <p class="self-end text-xs font-extrabold uppercase tracking-[0.15em] text-brass">One seating · 19:30</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section id="wellness" class="scroll-mt-24 bg-canopy py-20 text-ivory sm:py-28">
            <div class="mx-auto grid max-w-[88rem] gap-12 px-5 sm:px-8 lg:grid-cols-2 lg:items-center lg:px-10">
                <div class="relative min-h-[34rem]">
                    <div class="media-frame absolute left-0 top-0 h-[25rem] w-[76%] rounded-2xl" data-reveal="image">
                        <img src="{{ asset('media/pool-main.webp') }}" alt="Quiet infinity pool with palm trees" width="1280" height="711" loading="lazy">
                    </div>
                    <div class="media-frame absolute bottom-0 right-0 h-[18rem] w-[48%] rounded-2xl" data-reveal="image" style="--reveal-delay: 120ms">
                        <img src="{{ asset('media/spa-pool.webp') }}" alt="Dappled light through coastal forest canopy" width="1280" height="853" loading="lazy">
                    </div>
                    <div class="absolute bottom-7 left-4 max-w-[14rem] overflow-hidden rounded-2xl shadow-lifted" data-reveal style="--reveal-delay: 200ms">
                        <img src="{{ asset('media/spa-treatment.webp') }}" alt="Therapist performing a gentle hand treatment" width="1280" height="850" loading="lazy" class="h-36 w-full object-cover">
                    </div>
                </div>

                <div data-reveal>
                    <p class="section-kicker !text-sand">Wellness</p>
                    <h2 class="display-title mt-5 text-[clamp(3rem,5.8vw,6.2rem)]">Rest, measured in shade.</h2>
                    <p class="dark-copy mt-7 max-w-xl">
                        The spa is deliberately small: four treatment rooms, a thermal pool, a movement studio, and quiet spaces under the trees. Rituals use coconut, sea salt, baobab, and warm compresses rather than theatre.
                    </p>

                    <div class="mt-10 divide-y divide-ivory/12 border-y border-ivory/12">
                        <div class="grid gap-2 py-5 sm:grid-cols-[5rem_1fr]">
                            <span class="font-display text-3xl text-brass">01</span>
                            <div><h3 class="font-display text-3xl tracking-[-0.04em]">Coconut & salt polish</h3><p class="mt-2 text-sm leading-6 text-ivory/64">A slow exfoliation followed by warm oil and a shaded veranda rest.</p></div>
                        </div>
                        <div class="grid gap-2 py-5 sm:grid-cols-[5rem_1fr]">
                            <span class="font-display text-3xl text-brass">02</span>
                            <div><h3 class="font-display text-3xl tracking-[-0.04em]">Baobab recovery massage</h3><p class="mt-2 text-sm leading-6 text-ivory/64">Deep, unhurried work for travel-tired shoulders, hips, and legs.</p></div>
                        </div>
                        <div class="grid gap-2 py-5 sm:grid-cols-[5rem_1fr]">
                            <span class="font-display text-3xl text-brass">03</span>
                            <div><h3 class="font-display text-3xl tracking-[-0.04em]">Morning movement</h3><p class="mt-2 text-sm leading-6 text-ivory/64">Yoga, breathwork, and mobility sessions before the heat arrives.</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="experiences" class="scroll-mt-24 py-20 sm:py-28">
            <div class="mx-auto max-w-[88rem] px-5 sm:px-8 lg:px-10">
                <div class="mb-10 flex flex-wrap items-end justify-between gap-6" data-reveal>
                    <div>
                        <p class="section-kicker">Experiences</p>
                        <h2 class="display-title mt-5 text-[clamp(3rem,6vw,6.4rem)]">Out with the tide. Back by dusk.</h2>
                    </div>
                    <p class="body-copy max-w-md">The concierge edits days around heat, wind, tides, and the guest's pace — not around a fixed excursion board.</p>
                </div>
            </div>

            <div class="experience-rail flex gap-5 overflow-x-auto px-5 pb-4 sm:px-8 lg:px-10" data-reveal>
                <article class="experience-card min-w-[82vw] overflow-hidden rounded-2xl bg-mist shadow-card sm:min-w-[28rem] lg:min-w-[32rem]">
                    <div class="media-frame h-72 rounded-none">
                        <img src="{{ asset('media/experience-dhow.webp') }}" alt="Traditional dhow near the shore at first light" width="1280" height="853" loading="lazy">
                    </div>
                    <div class="p-6">
                        <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-brass">04:55 departure</p>
                        <h3 class="mt-3 font-display text-4xl leading-none tracking-[-0.04em]">Dhow at first light</h3>
                        <p class="body-copy mt-3 text-sm">Sail before breakfast, swim when the water is still glass, and return to mandazi and coffee on the terrace.</p>
                    </div>
                </article>

                <article class="experience-card min-w-[82vw] overflow-hidden rounded-2xl bg-mist shadow-card sm:min-w-[28rem] lg:min-w-[32rem]">
                    <div class="media-frame h-72 rounded-none">
                        <video autoplay muted loop playsinline preload="metadata" poster="{{ asset('media/safari-loop-poster.webp') }}" class="h-full w-full object-cover" aria-label="Elephants moving through a reserve">
                            <source src="{{ asset('media/safari-loop.mp4') }}" type="video/mp4">
                        </video>
                    </div>
                    <div class="p-6">
                        <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-brass">Full day</p>
                        <h3 class="mt-3 font-display text-4xl leading-none tracking-[-0.04em]">Shimba Hills & beyond</h3>
                        <p class="body-copy mt-3 text-sm">A coast-to-bush day with a private guide, picnic breakfast, forest lookouts, and a slow return for sunset.</p>
                    </div>
                </article>

                <article class="experience-card min-w-[82vw] overflow-hidden rounded-2xl bg-mist shadow-card sm:min-w-[28rem] lg:min-w-[32rem]">
                    <div class="media-frame h-72 rounded-none">
                        <img src="{{ asset('media/experience-giraffe.webp') }}" alt="Giraffe against a bright sky" width="1280" height="858" loading="lazy">
                    </div>
                    <div class="p-6">
                        <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-brass">Safari extension</p>
                        <h3 class="mt-3 font-display text-4xl leading-none tracking-[-0.04em]">Giraffe morning, Nairobi night</h3>
                        <p class="body-copy mt-3 text-sm">Pair the beach with a Nairobi stopover: conservation centres, galleries, dinner in the city, then onward to safari.</p>
                    </div>
                </article>

                <article class="experience-card min-w-[82vw] overflow-hidden rounded-2xl bg-mist shadow-card sm:min-w-[28rem] lg:min-w-[32rem]">
                    <div class="media-frame h-72 rounded-none">
                        <img src="{{ asset('media/beach-main.webp') }}" alt="Palm-thatched structure on a quiet beach" width="1280" height="960" loading="lazy">
                    </div>
                    <div class="p-6">
                        <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-brass">Private coastline</p>
                        <h3 class="mt-3 font-display text-4xl leading-none tracking-[-0.04em]">The sandbank picnic</h3>
                        <p class="body-copy mt-3 text-sm">A shaded table, cold towels, grilled seafood, and nothing scheduled for the rest of the afternoon.</p>
                    </div>
                </article>
            </div>
        </section>

        <section id="offers" class="scroll-mt-24 border-y border-ink/10 bg-parchment/45 py-20 sm:py-28">
            <div class="mx-auto max-w-[88rem] px-5 sm:px-8 lg:px-10">
                <div class="mb-10" data-reveal>
                    <p class="section-kicker">Offers</p>
                    <h2 class="display-title mt-5 text-[clamp(3rem,6vw,6.4rem)]">Simple reasons to stay longer.</h2>
                </div>

                <div class="divide-y divide-ink/10 border-y border-ink/10" data-reveal>
                    <article class="offer-row grid gap-5 py-7 lg:grid-cols-[1fr_0.9fr_auto] lg:items-center">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-brass">Kenyan residents</p>
                            <h3 class="mt-2 font-display text-4xl leading-none tracking-[-0.04em]">Resident rates, clearly marked</h3>
                        </div>
                        <p class="body-copy text-sm">A year-round resident rate on every room type, with no blackout theatre or hidden residency checks at checkout.</p>
                        <a href="#booking" data-rate-shortcut="resident" class="btn btn-dark justify-self-start lg:justify-self-end">Check resident rate</a>
                    </article>

                    <article class="offer-row grid gap-5 py-7 lg:grid-cols-[1fr_0.9fr_auto] lg:items-center">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-brass">Slow coast</p>
                            <h3 class="mt-2 font-display text-4xl leading-none tracking-[-0.04em]">Stay four nights, shape the fifth</h3>
                        </div>
                        <p class="body-copy text-sm">On stays of four nights or more, the fifth night is priced at the resident rate for every guest, subject to availability.</p>
                        <a href="#booking" class="btn btn-dark justify-self-start lg:justify-self-end">Plan a longer stay</a>
                    </article>

                    <article class="offer-row grid gap-5 py-7 lg:grid-cols-[1fr_0.9fr_auto] lg:items-center">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-brass">Coast + city</p>
                            <h3 class="mt-2 font-display text-4xl leading-none tracking-[-0.04em]">Add a Nairobi stopover</h3>
                        </div>
                        <p class="body-copy text-sm">A hosted city night with airport transfers, gallery or conservation visits, and dinner booked before you land.</p>
                        <button type="button" class="btn btn-dark justify-self-start lg:justify-self-end" data-open-booking data-room="zamani-pool-villa">Ask the concierge</button>
                    </article>
                </div>
            </div>
        </section>

        <section id="gather" class="mx-auto grid max-w-[88rem] gap-12 px-5 py-20 sm:px-8 sm:py-28 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:px-10">
            <div class="media-frame h-[28rem] rounded-2xl sm:h-[34rem]" data-reveal="image">
                <img src="{{ asset('media/meetings-main.webp') }}" alt="Private dining room prepared for a gathering" width="1280" height="767" loading="lazy">
            </div>
            <div data-reveal>
                <p class="section-kicker">Gatherings</p>
                <h2 class="display-title mt-5 text-[clamp(3rem,5.8vw,6.2rem)]">Small events, properly held.</h2>
                <p class="body-copy mt-7 max-w-xl">
                    Board retreats, family celebrations, and wedding weekends are capped at 80 guests so the house still feels like a house. The events team handles rooming lists, menus, florals, transport, and the quiet logistics people notice only when they go wrong.
                </p>
                <div class="mt-9 grid grid-cols-3 gap-4 border-y border-ink/12 py-6 text-center">
                    <div><p class="font-display text-4xl leading-none">80</p><p class="mt-2 text-[0.65rem] font-extrabold uppercase tracking-[0.14em] text-ink/50">Max guests</p></div>
                    <div><p class="font-display text-4xl leading-none">4</p><p class="mt-2 text-[0.65rem] font-extrabold uppercase tracking-[0.14em] text-ink/50">Event spaces</p></div>
                    <div><p class="font-display text-4xl leading-none">1</p><p class="mt-2 text-[0.65rem] font-extrabold uppercase tracking-[0.14em] text-ink/50">Dedicated host</p></div>
                </div>
                <button type="button" class="btn btn-dark mt-8" data-open-booking data-room="zamani-pool-villa">Start an event enquiry</button>
            </div>
        </section>

        <section class="mx-auto max-w-[88rem] px-5 pb-20 sm:px-8 sm:pb-28 lg:px-10">
            <div class="overflow-hidden rounded-[1.5rem] bg-forest text-ivory shadow-lifted" data-reveal>
                <div class="grid lg:grid-cols-[1.1fr_0.9fr]">
                    <div class="p-7 sm:p-10 lg:p-14">
                        <p class="section-kicker !text-sand">Find us</p>
                        <h2 class="display-title mt-5 text-[clamp(3rem,5.5vw,5.8rem)]">Forty minutes from Ukunda airstrip.</h2>
                        <p class="dark-copy mt-7 max-w-xl">Zamani House is a fictional address on the Diani shoreline, created for this Laravel demonstration. The flows, rates, and inventory are illustrative rather than a real commercial offer.</p>
                        <div class="mt-9 grid gap-5 text-sm sm:grid-cols-2">
                            <div>
                                <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-sand">Sample address</p>
                                <p class="mt-2 text-ivory/78">Zamani House<br>Diani Beach Road<br>Kwale County, Kenya</p>
                            </div>
                            <div>
                                <p class="text-xs font-extrabold uppercase tracking-[0.16em] text-sand">Reservations</p>
                                <p class="mt-2 text-ivory/78">stay@zamanihouse.example<br>+254 700 000 000</p>
                            </div>
                        </div>
                    </div>
                    <div class="media-frame min-h-[24rem] rounded-none">
                        <img src="{{ asset('media/experience-nairobi.webp') }}" alt="Nairobi skyline under a bright sky" width="1280" height="960" loading="lazy">
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-ink/10 px-5 py-10 sm:px-8 lg:px-10">
        <div class="mx-auto flex max-w-[88rem] flex-wrap items-center justify-between gap-6">
            <div>
                <p class="font-display text-3xl tracking-[-0.04em]">Zamani House</p>
                <p class="mt-2 text-sm text-ink/58">A fictional luxury hotel concept built with Laravel, Blade, Tailwind CSS, and Pixabay media.</p>
            </div>
            <div class="flex flex-wrap gap-5 text-xs font-extrabold uppercase tracking-[0.15em] text-ink/56">
                <a href="#stay" class="hover:text-ink">Stay</a>
                <a href="#dining" class="hover:text-ink">Dining</a>
                <a href="#experiences" class="hover:text-ink">Experiences</a>
                <a href="#booking" class="hover:text-ink">Reserve</a>
            </div>
        </div>
    </footer>

    <dialog id="booking-dialog" class="booking-dialog" aria-labelledby="booking-dialog-title">
        <div class="grid lg:grid-cols-[17rem_1fr]">
            <aside class="relative hidden overflow-hidden bg-forest text-ivory lg:block">
                <img src="{{ asset('media/room-villa.webp') }}" alt="" width="1280" height="853" class="absolute inset-0 h-full w-full object-cover opacity-58">
                <div class="absolute inset-0 bg-gradient-to-t from-canopy via-canopy/48 to-canopy/12"></div>
                <div class="relative flex h-full min-h-[42rem] flex-col justify-between p-6">
                    <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-sand">Reservation request</p>
                    <div>
                        <p class="font-display text-5xl leading-[0.92] tracking-[-0.045em]">No payment today.</p>
                        <p class="mt-4 text-sm leading-6 text-ivory/72">This sends a held-room request to the reservations desk. A host confirms availability and payment details separately.</p>
                    </div>
                </div>
            </aside>

            <div class="p-5 sm:p-7">
                <div class="mb-6 flex items-start justify-between gap-5">
                    <div>
                        <p class="section-kicker">Reserve</p>
                        <h2 id="booking-dialog-title" class="font-display text-4xl leading-none tracking-[-0.04em] sm:text-5xl">Hold a room at Zamani House.</h2>
                    </div>
                    <button type="button" data-close-dialog class="grid h-11 w-11 shrink-0 place-items-center rounded-full border border-ink/14 transition hover:bg-parchment" aria-label="Close reservation dialog">
                        <span class="relative block h-px w-5 rotate-45 bg-current before:absolute before:block before:h-px before:w-5 before:rotate-90 before:bg-current"></span>
                    </button>
                </div>

                <form id="booking-form" action="{{ route('booking-inquiries.store') }}" method="post" class="grid gap-5" novalidate>
                    @csrf
                    <input type="hidden" name="idempotency_key" value="">

                    <div class="grid gap-4 rounded-2xl border border-ink/10 bg-parchment/45 p-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div class="sm:col-span-2 lg:col-span-1">
                            <label for="booking-room-type" class="field-label">Room type</label>
                            <select id="booking-room-type" name="room_type" required class="field-control bg-transparent">
                                @foreach ($rooms as $slug => $room)
                                    <option value="{{ $slug }}">{{ $room['short_name'] }}</option>
                                @endforeach
                            </select>
                            <p class="field-error" data-error-for="room_type" aria-live="polite"></p>
                        </div>
                        <div>
                            <label for="booking-check-in" class="field-label">Check in</label>
                            <input id="booking-check-in" name="check_in" type="date" required class="field-control">
                            <p class="field-error" data-error-for="check_in" aria-live="polite"></p>
                        </div>
                        <div>
                            <label for="booking-check-out" class="field-label">Check out</label>
                            <input id="booking-check-out" name="check_out" type="date" required class="field-control">
                            <p class="field-error" data-error-for="check_out" aria-live="polite"></p>
                        </div>
                        <div>
                            <label for="booking-rooms" class="field-label">Rooms</label>
                            <select id="booking-rooms" name="rooms" class="field-control">
                                @for ($count = 1; $count <= 5; $count++)
                                    <option value="{{ $count }}">{{ $count }}</option>
                                @endfor
                            </select>
                            <p class="field-error" data-error-for="rooms" aria-live="polite"></p>
                        </div>
                        <div>
                            <label for="booking-adults" class="field-label">Adults</label>
                            <select id="booking-adults" name="adults" class="field-control">
                                @for ($count = 1; $count <= 8; $count++)
                                    <option value="{{ $count }}" @selected($count === 2)>{{ $count }}</option>
                                @endfor
                            </select>
                            <p class="field-error" data-error-for="adults" aria-live="polite"></p>
                        </div>
                        <div>
                            <label for="booking-children" class="field-label">Children</label>
                            <select id="booking-children" name="children" class="field-control">
                                @for ($count = 0; $count <= 6; $count++)
                                    <option value="{{ $count }}">{{ $count }}</option>
                                @endfor
                            </select>
                            <p class="field-error" data-error-for="children" aria-live="polite"></p>
                        </div>
                        <div class="sm:col-span-2 lg:col-span-3">
                            <label for="booking-rate-type" class="field-label">Rate type</label>
                            <select id="booking-rate-type" name="rate_type" class="field-control">
                                <option value="resident">Kenyan resident rate</option>
                                <option value="international">International rate</option>
                            </select>
                            <p class="field-error" data-error-for="rate_type" aria-live="polite"></p>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="guest-name" class="field-label">Full name</label>
                            <input id="guest-name" name="guest_name" type="text" required minlength="2" maxlength="120" autocomplete="name" class="field-control" placeholder="Your name">
                            <p class="field-error" data-error-for="guest_name" aria-live="polite"></p>
                        </div>
                        <div>
                            <label for="guest-email" class="field-label">Email</label>
                            <input id="guest-email" name="guest_email" type="email" required maxlength="160" autocomplete="email" class="field-control" placeholder="you@example.com">
                            <p class="field-error" data-error-for="guest_email" aria-live="polite"></p>
                        </div>
                        <div>
                            <label for="guest-phone" class="field-label">Phone · optional</label>
                            <input id="guest-phone" name="guest_phone" type="tel" maxlength="24" autocomplete="tel" class="field-control" placeholder="+254 700 000 000">
                            <p class="field-error" data-error-for="guest_phone" aria-live="polite"></p>
                        </div>
                        <div>
                            <label for="special-requests" class="field-label">Special requests · optional</label>
                            <textarea id="special-requests" name="special_requests" rows="3" maxlength="1000" class="field-control resize-none" placeholder="Arrival time, dietary notes, celebrations"></textarea>
                            <p class="field-error" data-error-for="special_requests" aria-live="polite"></p>
                        </div>
                    </div>

                    <div id="booking-error-summary" class="hidden rounded-xl bg-[#8f321f]/10 px-4 py-3 text-sm font-bold text-[#7d2d1e]" role="alert" aria-live="polite"></div>

                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-ink/10 pt-5">
                        <p class="max-w-md text-xs leading-5 text-ink/56">Your details are used only for this demonstration booking flow. Submitting twice with the same request key will not create duplicate records.</p>
                        <div class="flex gap-3">
                            <button type="button" data-close-dialog class="btn btn-outline">Cancel</button>
                            <button id="booking-submit" type="submit" class="btn btn-dark">
                                <span id="booking-submit-spinner" class="spinner hidden" aria-hidden="true"></span>
                                <span id="booking-submit-label">Request reservation</span>
                            </button>
                        </div>
                    </div>
                </form>

                <div id="booking-success" class="grid min-h-[28rem] place-items-center py-10 text-center" hidden>
                    <div class="max-w-md">
                        <svg class="success-check mx-auto h-24 w-24 text-ocean" viewBox="0 0 64 64" aria-hidden="true">
                            <circle cx="32" cy="32" r="26" stroke="currentColor" stroke-width="3"></circle>
                            <path d="M21 33.5 28.5 41 44 24.5" stroke="currentColor" stroke-width="4"></path>
                        </svg>
                        <p class="mt-6 text-xs font-extrabold uppercase tracking-[0.17em] text-brass">Request received</p>
                        <h3 class="mt-3 font-display text-5xl leading-none tracking-[-0.045em]">We are holding the thread.</h3>
                        <p class="mt-4 text-sm leading-6 text-ink/64"><span id="booking-success-room">Your selected room</span> is now with the reservations desk. Your reference is <strong id="booking-reference" class="text-ink">Pending</strong>, with <span id="booking-success-total">an estimated total</span>.</p>
                        <p class="mt-4 text-xs leading-5 text-ink/52">In a production hotel this is where payment, inventory sync, email confirmation, and channel-manager integration would continue.</p>
                        <button type="button" data-close-dialog class="btn btn-dark mt-7">Done</button>
                    </div>
                </div>
            </div>
        </div>
    </dialog>

    <div id="offline-banner" class="offline-banner" role="status" aria-live="polite">
        You appear to be offline. Booking requests will wait for a stable connection.
    </div>
</body>
</html>
