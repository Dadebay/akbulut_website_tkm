{{-- ═══════════════════════════════════════════════════════
     FULL-SCREEN HERO BANNER — Aspen.com.tr style
     - Full viewport height
     - Right panel: project list, hover changes bg image
     - Auto-advance every 5s with smooth crossfade
     - Progress bar at bottom
═══════════════════════════════════════════════════════ --}}

@php
$bannerImages = [
    ['url' => asset('images/banner_images/b2.webp'), 'pos' => 'center 30%'],     // Ashgabat Mall
    ['url' => asset('images/banner_images/b3.webp'), 'pos' => 'center top'],     // Arkach Business Center
    ['url' => asset('images/banner_images/b5.webp'), 'pos' => 'center center'],  // Ay Shemaly Restaurant
    ['url' => asset('images/banner_images/b4.webp'), 'pos' => 'center 20%'],     // International Entrepreneurs University
    ['url' => asset('images/banner_images/b1.webp'), 'pos' => 'center center'],  //  Coworking
];

$slides = collect($sliders ?? []);
$slideItems = $slides->map(function($s, $i) {
    $s = is_array($s) ? (object)$s : $s;
    return [
        'photo'   => $s->photo ?? '',
        'caption' => $s->caption ?? '',
        'index'   => $i,
    ];
})->values()->toArray();

// Her zaman banner_images kullan
$slideItems = collect($bannerImages)->map(function($b, $i) {
    return ['photo' => $b['url'], 'bg_pos' => $b['pos'], 'caption' => '', 'index' => $i];
})->toArray();

$count = count($slideItems);
@endphp

<section class="hb-root" id="hbRoot">

    {{-- Background slides --}}
    <div class="hb-track" id="hbTrack">
        @foreach($slideItems as $i => $slide)
        <div class="hb-slide {{ $i === 0 ? 'is-active' : '' }}" data-index="{{ $i }}">
            @php
                $photo = $slide['photo'];
                $isLogo = str_contains($photo, 'home_sliders/770');
                if ($isLogo) {
                    $locale = LaravelLocalization::getCurrentLocale();
                    $photo = $locale === 'ru' ? asset('images/akbulut_ru.webp')
                           : ($locale === 'en' ? asset('images/akbulut_en.webp') : asset('images/akbulut_tk.webp'));
                }
                $bgPhoto = $photo ?: asset('images/placeholder.webp');
                $bgPos   = $slide['bg_pos'] ?? 'center center';
            @endphp
            @if($i === 0)
                {{-- First slide: use <img> so browser preloads it immediately (LCP) --}}
                <div class="hb-slide__bg {{ $isLogo ? 'hb-slide__bg--contain' : '' }}" style="background-position:{{ $bgPos }}">
                    <img src="{{ $bgPhoto }}"
                         alt=""
                         fetchpriority="high"
                         loading="eager"
                         decoding="async"
                         class="hb-slide__lcp-img">
                </div>
            @else
                {{-- Other slides: background-image, loaded lazily --}}
                <div class="hb-slide__bg {{ $isLogo ? 'hb-slide__bg--contain' : '' }}"
                     data-bg="{{ $bgPhoto }}"
                     style="background-position:{{ $bgPos }}"></div>
            @endif
            <div class="hb-slide__overlay"></div>
        </div>
        @endforeach
    </div>

    {{-- Bottom-left: caption --}}
    <div class="hb-caption-wrap" id="hbCaption">
        @foreach($slideItems as $i => $slide)
        @if($slide['caption'])
        <div class="hb-caption {{ $i === 0 ? 'is-active' : '' }}" data-caption="{{ $i }}">
            <span>{{ $slide['caption'] }}</span>
        </div>
        @endif
        @endforeach
    </div>

    {{-- Right panel: project list --}}
    @if($count > 0)
    <div class="hb-panel" id="hbPanel">
        <div class="hb-panel__inner">
            @foreach($slideItems as $i => $slide)
            <button class="hb-panel__item {{ $i === 0 ? 'is-active' : '' }}"
                    data-slide="{{ $i }}"
                    aria-label="Slide {{ $i + 1 }}">
                <span class="hb-panel__num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                @php
                $slideNames = [
                    'tk' => ['Aşgabat Mall', 'Arkach Işewürlik Merkezi', 'Aý Şemaly Restaurant', 'Halkara Senagatçylar we Telekeçiler Uniwersiteti', ' Coworking'],
                    'ru' => ['Ашхабад Молл', 'Бизнес-Центр Аркач', 'Ай Шемалы Ресторан', 'Международный университет предпринимателей', ' Coworking'],
                    'en' => ['Ashgabat Mall', 'Arkach Business Center', 'Ay Shemaly Restaurant', 'International Entrepreneurs University', ' Coworking'],
                ];
                $loc = app()->getLocale();
                $slideName = $slideNames[$loc][$i] ?? ($slideNames['en'][$i] ?? 'Project ' . ($i+1));
                @endphp
                <span class="hb-panel__name">
                    {{ $slide['caption'] ?: $slideName }}
                </span>
                <span class="hb-panel__arrow">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><path d="M3 7h8M7 3l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <span class="hb-panel__progress"></span>
            </button>
            @endforeach
        </div>
    </div>
    @endif

    {{-- SEO H1 — visually hidden, screen-reader + crawler visible --}}
    <h1 class="hb-seo-h1">
        @if(app()->getLocale() === 'ru')
            Подвесные потолки и гипсокартон — поставки в Казахстан и СНГ
        @elseif(app()->getLocale() === 'en')
            Suspended Ceiling &amp; Drywall Systems — Factory Export to Kazakhstan &amp; CIS
        @else
            Asma tavan we gips-karton — Gazagystana we GDA ýurtlaryna eksport
        @endif
    </h1>

    {{-- Bottom progress bar only --}}
    <div class="hb-progress-bar"><div class="hb-progress-fill" id="hbFill"></div></div>

</section>

<style>
.hb-seo-h1 { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }
/* ══════════════════════════════════════════
   HERO BANNER — Full screen, Aspen style
══════════════════════════════════════════ */
.hb-root {
    position: relative;
    width: 100%;
    height: 100vh;
    min-height: 580px;
    max-height: 1000px;
    overflow: hidden;
    background: #0d1f3c;
}

/* ── Slides ── */
.hb-track { position: absolute; inset: 0; }

.hb-slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    transition: opacity 0.9s cubic-bezier(0.4,0,0.2,1);
    pointer-events: none;
}
.hb-slide.is-active {
    opacity: 1;
    pointer-events: auto;
}

.hb-slide__bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center center;
    transform: scale(1.04);
    transition: transform 7s ease;
}
.hb-slide.is-active .hb-slide__bg { transform: scale(1); }

/* LCP img tag used for first slide */
.hb-slide__lcp-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: inherit;
    transform: scale(1.04);
    transition: transform 7s ease;
}
.hb-slide.is-active .hb-slide__lcp-img { transform: scale(1); }

.hb-slide__bg--contain {
    background-size: contain;
    background-repeat: no-repeat;
    background-color: #fff;
}

.hb-slide__overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        105deg,
        rgba(5,15,50,0.34) 0%,
        rgba(5,15,50,0.14) 52%,
        rgba(5,15,50,0.26) 100%
    );
}
.hb-slide__bg--contain ~ .hb-slide__overlay { opacity: 0; }

/* ── Caption (bottom-left) ── */
.hb-caption-wrap {
    position: absolute;
    bottom: 80px;
    left: 48px;
    z-index: 10;
    max-width: 520px;
    right: min(280px, 24vw);
}
@media (max-width: 991px) { .hb-caption-wrap { right: 24px; } }
@media (max-width: 767px) { .hb-caption-wrap { left: 20px; bottom: 90px; max-width: calc(100% - 40px); right: 20px; } }

.hb-caption {
    display: none;
    opacity: 0;
    transform: translateY(12px);
    transition: opacity 0.5s ease, transform 0.5s ease;
}
.hb-caption.is-active {
    display: block;
    opacity: 1;
    transform: none;
}
.hb-caption span {
    display: inline-block;
    background: rgba(10,82,158,0.82);
    backdrop-filter: blur(8px);
    color: #fff;
    font-size: clamp(0.88rem, 1.8vw, 1.1rem);
    font-weight: 700;
    padding: 12px 24px;
    border-radius: 12px;
    line-height: 1.45;
}

/* ══════════════════════════════════════════
   RIGHT PANEL — Full-height, edge-flush
══════════════════════════════════════════ */
.hb-panel {
    position: absolute;
    top: 62px;
    right: 0;
    bottom: 0;
    width: min(260px, 22vw);
    z-index: 20;
    display: flex;
    align-items: stretch;
    padding: 0;
}
@media (max-width: 991px) { .hb-panel { display: none; } }

.hb-panel__inner {
    width: 100%;
    display: flex;
    flex-direction: column;
}

.hb-panel__item {
    position: relative;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 0 24px;
    flex: 1;
    background: transparent;
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    border: none;
    border-left: 1px solid rgba(255,255,255,0.14);
    border-bottom: 1px solid rgba(255,255,255,0.08);
    cursor: pointer;
    text-align: left;
    width: 100%;
    transition: background 0.25s, border-color 0.25s;
    overflow: hidden;
}
.hb-panel__item:last-child { border-bottom: none; }
.hb-panel__item:hover,
.hb-panel__item.is-active {
    background: rgba(255,255,255,0.16);
    border-left-color: rgba(255,255,255,0.5);
    box-shadow: inset 0 0 28px rgba(255,255,255,0.08);
}

.hb-panel__num {
    font-size: 0.82rem;
    font-weight: 800;
    color: rgba(255,255,255,0.45);
    letter-spacing: 1px;
    flex-shrink: 0;
    min-width: 22px;
    transition: color 0.2s;
}
.hb-panel__item.is-active .hb-panel__num,
.hb-panel__item:hover .hb-panel__num { color: rgba(255,255,255,0.85); }

.hb-panel__name {
    font-size: clamp(1.05rem, 1.6vw, 1.18rem);
    font-weight: 600;
    color: rgba(255,255,255,0.88);
    flex: 1;
    line-height: 1.35;
    transition: color 0.2s;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.hb-panel__item.is-active .hb-panel__name,
.hb-panel__item:hover .hb-panel__name { color: #fff; }

.hb-panel__arrow {
    color: rgba(255,255,255,0.72);
    flex-shrink: 0;
    transition: color 0.2s, transform 0.2s;
}
.hb-panel__item.is-active .hb-panel__arrow,
.hb-panel__item:hover .hb-panel__arrow {
    color: #fff;
    transform: translateX(2px);
}

/* Auto-progress line inside each panel item */
.hb-panel__progress {
    position: absolute;
    bottom: 0;
    left: 0;
    height: 3px;
    width: 0%;
    background: rgba(255,255,255,0.85);
    transition: width linear;
}

/* ══════════════════════════════════════════
   BOTTOM CONTROLS
══════════════════════════════════════════ */
.hb-controls {
    position: absolute;
    bottom: 24px;
    left: 48px;
    right: 300px;
    z-index: 20;
    display: flex;
    align-items: center;
    gap: 16px;
}
@media (max-width: 991px) { .hb-controls { right: 24px; } }
@media (max-width: 575px)  { .hb-controls { left: 16px; right: 16px; bottom: 16px; } }

.hb-dots {
    display: flex;
    align-items: center;
    gap: 7px;
    flex: 1;
}
.hb-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: rgba(255,255,255,0.35);
    border: none;
    padding: 0;
    cursor: pointer;
    transition: width 0.3s, background 0.3s, border-radius 0.3s;
}
.hb-dot.is-active {
    width: 28px;
    border-radius: 4px;
    background: #fff;
}

.hb-arrows { display: flex; gap: 8px; }
.hb-arrow {
    width: 38px; height: 38px;
    border-radius: 50%;
    border: 1.5px solid rgba(255,255,255,0.35);
    background: rgba(255,255,255,0.10);
    backdrop-filter: blur(6px);
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: background 0.2s, border-color 0.2s, transform 0.2s;
}
.hb-arrow:hover { background: rgba(255,255,255,0.22); border-color: rgba(255,255,255,0.6); transform: scale(1.08); }
.hb-arrow:active { transform: scale(0.94); }

.hb-counter {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.8rem;
    font-weight: 700;
    color: rgba(255,255,255,0.8);
    letter-spacing: 0.05em;
    white-space: nowrap;
}
.hb-counter__sep {
    width: 24px; height: 1.5px;
    background: rgba(255,255,255,0.4);
    border-radius: 2px;
}
@media (max-width: 575px) { .hb-counter { display: none; } }

/* ── Bottom progress bar ── */
.hb-progress-bar {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 3px;
    background: rgba(255,255,255,0.12);
    z-index: 25;
}
.hb-progress-fill {
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, #1271cc, #fff);
    transition: width linear;
}
</style>

<script>
(function () {
    var INTERVAL = 5000;
    var root    = document.getElementById('hbRoot');
    var slides  = root ? root.querySelectorAll('.hb-slide') : [];
    var dots    = root ? root.querySelectorAll('.hb-dot') : [];
    var captions = root ? root.querySelectorAll('.hb-caption') : [];
    var panelItems = root ? root.querySelectorAll('.hb-panel__item') : [];
    var fill    = document.getElementById('hbFill');
    var curEl   = document.getElementById('hbCur');
    var timer, current = 0;

    if (!slides.length) return;

    function pad(n) { return n < 10 ? '0' + n : '' + n; }

    function goTo(idx) {
        var prev = current;
        current = (idx + slides.length) % slides.length;
        if (prev === current) return;

        // Lazy-load background image for the upcoming slide
        var nextBg = slides[current].querySelector('.hb-slide__bg[data-bg]');
        if (nextBg && nextBg.dataset.bg) {
            nextBg.style.backgroundImage = "url('" + nextBg.dataset.bg + "')";
            delete nextBg.dataset.bg;
        }

        // Slides
        slides[prev].classList.remove('is-active');
        slides[current].classList.add('is-active');

        // Dots
        if (dots[prev]) dots[prev].classList.remove('is-active');
        if (dots[current]) dots[current].classList.add('is-active');

        // Captions
        if (captions[prev]) captions[prev].classList.remove('is-active');
        if (captions[current]) captions[current].classList.add('is-active');

        // Panel items
        if (panelItems[prev]) {
            panelItems[prev].classList.remove('is-active');
            var prevBar = panelItems[prev].querySelector('.hb-panel__progress');
            if (prevBar) { prevBar.style.transition = 'none'; prevBar.style.width = '0%'; }
        }
        if (panelItems[current]) panelItems[current].classList.add('is-active');

        // Counter
        if (curEl) curEl.textContent = pad(current + 1);

        startProgress();
    }

    function startProgress() {
        clearInterval(timer);

        // Global bottom fill
        if (fill) {
            fill.style.transition = 'none';
            fill.style.width = '0%';
            fill.getBoundingClientRect(); // reflow
            fill.style.transition = 'width ' + INTERVAL + 'ms linear';
            fill.style.width = '100%';
        }

        // Panel item progress bar
        if (panelItems[current]) {
            var bar = panelItems[current].querySelector('.hb-panel__progress');
            if (bar) {
                bar.style.transition = 'none';
                bar.style.width = '0%';
                bar.getBoundingClientRect();
                bar.style.transition = 'width ' + INTERVAL + 'ms linear';
                bar.style.width = '100%';
            }
        }

        timer = setInterval(function () { goTo(current + 1); }, INTERVAL);
    }

    // Dot clicks
    dots.forEach(function(d, i) { d.addEventListener('click', function() { goTo(i); }); });

    // Prev/next
    var prev = document.getElementById('hbPrev');
    var next = document.getElementById('hbNext');
    if (prev) prev.addEventListener('click', function() { goTo(current - 1); });
    if (next) next.addEventListener('click', function() { goTo(current + 1); });

    // Panel hover → preview; click → go to
    panelItems.forEach(function(item, i) {
        item.addEventListener('mouseenter', function() {
            // Just highlight visually; actual switch only on click or auto
            // Show that slide's bg temporarily
            slides.forEach(function(s) { s.style.opacity = '0'; });
            slides[i].style.opacity = '1';
        });
        item.addEventListener('mouseleave', function() {
            // Restore current active
            slides.forEach(function(s, si) {
                s.style.opacity = si === current ? '1' : '0';
            });
        });
        item.addEventListener('click', function() { goTo(i); });
    });

    // Pause on hover over root (not panel)
    root.addEventListener('mouseenter', function() {
        clearInterval(timer);
        if (fill) { fill.style.transition = 'none'; }
        if (panelItems[current]) {
            var bar = panelItems[current].querySelector('.hb-panel__progress');
            if (bar) bar.style.transition = 'none';
        }
    });
    root.addEventListener('mouseleave', function() { startProgress(); });

    // Init
    if (captions[0]) captions[0].classList.add('is-active');
    if (panelItems[0]) panelItems[0].classList.add('is-active');
    startProgress();
})();
</script>
