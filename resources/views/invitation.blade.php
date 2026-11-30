<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f0e0c">

    <title>{{ $invitation['title'] }}</title>

    <meta property="og:title" content="{{ $invitation['title'] }}">
    <meta property="og:description" content="{{ $invitation['cover']['date_line'] }} — {{ $invitation['cover']['subtitle'] }}">
    <meta property="og:type" content="website">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/invitation.css') }}">

    <script>
        window.INVITATION = @json($js);
    </script>
</head>

<body class="is-locked">

{{-- ============ COVER / SCREEN PEMBUKA ============ --}}
<div class="cover" id="cover">
    <div class="cover__grain" aria-hidden="true"></div>

    <div class="cover__inner">
        <p class="cover__eyebrow">{{ $invitation['cover']['eyebrow'] }}</p>

        <div class="ornament" aria-hidden="true"><span></span><i>✦</i><span></span></div>

        <h1 class="cover__title">{{ $invitation['cover']['title'] }}</h1>

        @if ($to)
            <p class="cover__guest">Kepada <strong>{{ $to }}</strong></p>
        @endif

        <p class="cover__subtitle">{{ $invitation['cover']['subtitle'] }}</p>

        <p class="cover__date">{{ $invitation['cover']['date_line'] }}</p>

        <button class="btn btn--gold" id="openInvitation" type="button">
            ✉  {{ $invitation['cover']['button'] }}
        </button>

        <p class="cover__hint">{{ $invitation['cover']['hint'] }}</p>
    </div>

    <div class="cover__scroll" aria-hidden="true"><span></span></div>
</div>

{{-- ============ ISI UNDANGAN ============ --}}
<main class="site" id="site">

    {{-- COUNTDOWN UTAMA --}}
    <section class="hero" id="hero">
        <div class="hero__halo" aria-hidden="true"></div>

        <div class="wrap">
            <div class="reveal">
                <p class="eyebrow">{{ $invitation['countdown']['label'] }}</p>

                <div class="countdown"
                     data-countdown="{{ $invitation['countdown']['target'] }}"
                     data-timezone="{{ $invitation['timezone'] }}">
                    <div class="countdown__unit"><b data-unit="days">00</b><span>Hari</span></div>
                    <div class="countdown__sep">:</div>
                    <div class="countdown__unit"><b data-unit="hours">00</b><span>Jam</span></div>
                    <div class="countdown__sep">:</div>
                    <div class="countdown__unit"><b data-unit="minutes">00</b><span>Menit</span></div>
                    <div class="countdown__sep">:</div>
                    <div class="countdown__unit"><b data-unit="seconds">00</b><span>Detik</span></div>
                </div>

                <p class="countdown__done" data-done hidden>🎉 Hari H udah tiba. Selamat!</p>

                <div class="hero__meta">
                    <span>{{ $invitation['event']['date_line'] ?? $invitation['cover']['date_line'] }}</span>
                    <i></i>
                    <span>{{ $invitation['event']['time'] }}</span>
                    <i></i>
                    <span>{{ $invitation['event']['venue'] }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- DUAL BIRTHDAY --}}
    <section class="section" id="people">
        <div class="wrap">
            <header class="section__head reveal">
                <p class="eyebrow">The Birthday Crew</p>
                <h2 class="section__title">Dua Hari Spesial</h2>
            </header>

            <div class="people">
                @foreach ($invitation['people'] as $i => $person)
                    <article class="person reveal" style="--d: {{ $i * 120 }}ms">
                        <div class="person__badge">{{ $person['emoji'] }}</div>
                        <p class="person__day">{{ $person['day_label'] }}</p>
                        <p class="person__date">{{ $person['date_label'] }}</p>

                        <h3 class="person__name">{{ $person['name'] }}</h3>

                        <div class="person__age">
                            <b>{{ $person['age'] }}</b>
                            <span>th</span>
                        </div>

                        <p class="person__tagline">{{ $person['tagline'] }}</p>

                        <div class="countdown countdown--mini"
                             data-countdown="{{ $person['date'] }} {{ $invitation['event']['start_time'] }}"
                             data-timezone="{{ $invitation['timezone'] }}">
                            <div class="countdown__unit"><b data-unit="days">00</b><span>Hari</span></div>
                            <div class="countdown__sep">:</div>
                            <div class="countdown__unit"><b data-unit="hours">00</b><span>Jam</span></div>
                            <div class="countdown__sep">:</div>
                            <div class="countdown__unit"><b data-unit="minutes">00</b><span>Mnt</span></div>
                            <div class="countdown__sep">:</div>
                            <div class="countdown__unit"><b data-unit="seconds">00</b><span>Dtk</span></div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="event-card reveal">
                <div class="event-card__row">
                    <span class="event-card__k">Waktu</span>
                    <span class="event-card__v">{{ $invitation['event']['time'] }}</span>
                </div>
                <div class="event-card__row">
                    <span class="event-card__k">Tempat</span>
                    <span class="event-card__v">{{ $invitation['event']['venue'] }}<small>{{ $invitation['event']['address'] }}</small></span>
                </div>
                <div class="event-card__row">
                    <span class="event-card__k">Catatan</span>
                    <span class="event-card__v">{{ $invitation['event']['note'] }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- LOKASI --}}
    @if ($mapEmbed)
        <section class="section section--alt" id="lokasi">
            <div class="wrap">
                <header class="section__head reveal">
                    <p class="eyebrow">See You There</p>
                    <h2 class="section__title">{{ $invitation['map']['title'] }}</h2>
                    <p class="section__sub">{{ $invitation['event']['venue'] }}</p>
                </header>

                <div class="map reveal">
                    <div class="map__frame">
                        <iframe src="{{ $mapEmbed }}"
                                title="Peta lokasi {{ $invitation['event']['venue'] }}"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen></iframe>
                    </div>

                    <div class="map__meta">
                        <div class="map__info">
                            <span class="map__k">Tempat</span>
                            <b>{{ $invitation['event']['venue'] }}</b>
                            <small>{{ $invitation['event']['address'] }}</small>
                        </div>
                        <div class="map__info">
                            <span class="map__k">Waktu</span>
                            <b>{{ $invitation['event']['date_line'] }}</b>
                            <small>{{ $invitation['event']['time'] }}</small>
                        </div>

                        @if ($mapLink)
                            <a class="btn btn--gold map__btn"
                               href="{{ $mapLink }}"
                               target="_blank"
                               rel="noopener noreferrer">
                                📍  {{ $invitation['map']['button'] }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- RUNDOWN --}}
    <section class="section" id="rundown">
        <div class="wrap">
            <header class="section__head reveal">
                <p class="eyebrow">Agenda</p>
                <h2 class="section__title">{{ $invitation['rundown']['title'] }}</h2>
                <p class="section__sub">{{ $invitation['rundown']['subtitle'] }}</p>
            </header>

            <ol class="rundown">
                @foreach ($invitation['rundown']['items'] as $i => $item)
                    <li class="rundown__item reveal {{ ($item['highlight'] ?? false) ? 'is-highlight' : '' }}"
                        style="--d: {{ min($i * 60, 420) }}ms">
                        <time class="rundown__time">{{ $item['time'] }}</time>
                        <div class="rundown__body">
                            <h3 class="rundown__title">{{ $item['title'] }}</h3>
                            @if (! empty($item['note']))
                                <p class="rundown__note">{{ $item['note'] }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- DRESSCODE --}}
    <section class="section section--alt" id="dresscode">        <div class="wrap">
            <header class="section__head reveal">
                <p class="eyebrow">Dress to Impress</p>
                <h2 class="section__title">{{ $invitation['dresscode']['title'] }}</h2>
                <p class="section__sub">{{ $invitation['dresscode']['subtitle'] }}</p>
            </header>

            <div class="dress reveal">
                <p class="dress__desc">{{ $invitation['dresscode']['description'] }}</p>

                <div class="outfits">
                    @foreach ($invitation['dresscode']['outfits'] as $i => $outfit)
                        <figure class="outfit reveal" style="--d: {{ ($i % 4) * 80 }}ms">
                            <div class="outfit__frame">
                                <img src="{{ asset($outfit['img']) }}"
                                     alt="{{ $outfit['title'] }}"
                                     loading="lazy"
                                     onerror="this.replaceWith(Object.assign(document.createElement('div'),{className:'grid__fallback',textContent:'👕'}))">
                            </div>
                            <figcaption class="outfit__caption">
                                <b>{{ $outfit['title'] }}</b>
                                <span>{{ $outfit['note'] }}</span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>

                <div class="swatches">
                    @foreach ($invitation['dresscode']['colors'] as $color)
                        <div class="swatch">
                            <span class="swatch__dot" style="background: {{ $color['hex'] }}"></span>
                            <em>{{ $color['name'] }}</em>
                            <code>{{ $color['hex'] }}</code>
                        </div>
                    @endforeach
                </div>

                <div class="dress__lists">
                    <div class="dress__list dress__list--do">
                        <h4>✔ Boleh</h4>
                        <ul>
                            @foreach ($invitation['dresscode']['dos'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="dress__list dress__list--dont">
                        <h4>✘ Hindari</h4>
                        <ul>
                            @foreach ($invitation['dresscode']['donts'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- JOURNEY --}}
    <section class="section" id="journey">
        <div class="wrap">
            <header class="section__head reveal">
                <p class="eyebrow">Our Journey</p>
                <h2 class="section__title">{{ $invitation['journey']['title'] }}</h2>
                <p class="section__sub">{{ $invitation['journey']['subtitle'] }}</p>
            </header>

            <ol class="timeline">
                @foreach ($invitation['journey']['items'] as $i => $item)
                    <li class="timeline__item reveal" style="--d: {{ ($i % 2) * 90 }}ms">
                        <figure class="timeline__card" data-zoom>
                            <img src="{{ asset($item['photo']) }}"
                                 alt="{{ $item['title'] }}"
                                 loading="lazy"
                                 data-full="{{ asset($item['photo']) }}"
                                 onerror="this.replaceWith(Object.assign(document.createElement('div'),{className:'grid__fallback',textContent:'📷'}))">
                        </figure>

                        <div class="timeline__meta">
                            <span class="timeline__year">{{ $item['year'] }}</span>
                            <h3 class="timeline__title">{{ $item['title'] }}</h3>
                            @if (! empty($item['note']))
                                <p class="timeline__note">{{ $item['note'] }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- SHARE --}}
    <section class="section section--cta" id="share">
        <div class="wrap reveal">
            <p class="eyebrow">See You There</p>
            <h2 class="section__title">{{ $invitation['share']['title'] }}</h2>

            <div class="cta">
                <button class="btn btn--gold" id="shareBtn" type="button">
                    📲  {{ $invitation['share']['button'] }}
                </button>
                <button class="btn btn--ghost" id="copyBtn" type="button">Salin link undangan</button>
            </div>
            <p class="cta__note" id="ctaNote" hidden>Tautan berhasil disalin!</p>
        </div>
    </section>

    <footer class="footer">
        <div class="ornament" aria-hidden="true"><span></span><i>✦</i><span></span></div>
        <p>{{ $invitation['cover']['title'] }}</p>
        <small>{{ $invitation['footer']['text'] }}</small>
    </footer>
</main>

@if ($musicSrc)
    <audio id="bgm" src="{{ asset($musicSrc) }}" loop preload="auto"></audio>

    <button class="music" id="musicBtn" type="button" aria-label="Putar atau jeda musik" title="Musik">
        <span class="music__disc" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                <path d="M9 18V5l11-2v13"></path>
                <circle cx="6.5" cy="18" r="2.5"></circle>
                <circle cx="17.5" cy="16" r="2.5"></circle>
            </svg>
        </span>
        <span class="music__wave" aria-hidden="true"><i></i><i></i><i></i></span>
    </button>
@endif

{{-- LIGHTBOX --}}
<div class="lightbox" id="lightbox" hidden>
    <button class="lightbox__close" type="button" aria-label="Tutup">✕</button>
    <img src="" alt="">
</div>

<script src="{{ asset('js/invitation.js') }}" defer></script>
</body>
</html>
