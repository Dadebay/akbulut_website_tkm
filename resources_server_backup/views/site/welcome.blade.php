@extends('layouts.site')

@section('seo_title'){{ app()->getLocale() === 'ru' ? 'Главная' : (app()->getLocale() === 'tk' ? 'Baş Sahypa' : 'Home') }}@endsection
@section('seo_description'){{ app()->getLocale() === 'ru' ? 'ES Ak Bulut — ведущий производитель подвесных потолков в Туркменистане. Виниловые, Lay-in, Clip-in системы, гипсокартон, сухие смеси, BoardLine.' : (app()->getLocale() === 'tk' ? 'ES Ak Bulut — Türkmenistanyň öňdebaryjy asma potolok kärhanasy. Winil, Lay-in, Clip-in, gipskarton, gury garyndy, BoardLine.' : 'ES Ak Bulut — leading suspended ceiling manufacturer in Turkmenistan. Vinyl, Lay-in, Clip-in, plasterboard, dry mixes, BoardLine.') }}@endsection

@section('content')

{{-- ══════════════════════════════════════════════
     HERO SLIDER
══════════════════════════════════════════════ --}}
{{-- SEO H1 — tek sayfa başlığı --}}
<div style="position:absolute; left:-9999px; top:0; width:1px; height:1px; overflow:hidden;" aria-hidden="false">
@if(app()->getLocale() === 'ru')
<h1>Подвесные потолки и гипсокартон оптом — поставки в Казахстан и СНГ</h1>
@elseif(app()->getLocale() === 'en')
<h1>Suspended Ceiling &amp; Drywall Systems — Factory Export to Kazakhstan &amp; CIS</h1>
@else
<h1>Asma Tavan we Gips-Karton Önümleri — Gazagystana Eksport</h1>
@endif
</div>

@include('inc.carousel')

{{-- ══════════════════════════════════════════════
     EXPORT COUNTRIES SECTION
══════════════════════════════════════════════ --}}
@php
$locale = app()->getLocale();
$exportCountries = [
    [
        'flag'    => '🇰🇿',
        'code'    => 'KZ',
        'name'    => ['tk' => 'Gazagystan', 'ru' => 'Казахстан', 'en' => 'Kazakhstan'],
        'fact'    => ['tk' => 'Esasy eksport bazarymyz. Almatydaky we Astanaly hyzmatdaş gözlenilýär', 'ru' => 'Приоритетный рынок. Ищем дистрибьютора в Алматы и Астане', 'en' => 'Priority market. Seeking distributor in Almaty and Astana'],
    ],
    [
        'flag'    => '🇦🇿',
        'code'    => 'AZ',
        'name'    => ['tk' => 'Azerbaýjan', 'ru' => 'Азербайджан', 'en' => 'Azerbaijan'],
        'fact'    => ['tk' => '6 700 m² winil örtükli asma potolok we T/L-profil ulgamlary iberildi', 'ru' => 'Поставлено 6 700 м² виниловых потолков и T/L-профильных систем', 'en' => '6,700 m² of vinyl-coated suspended ceilings & T/L-profile systems shipped'],
    ],
    [
        'flag'    => '🇬🇪',
        'code'    => 'GE',
        'name'    => ['tk' => 'Gruziýa', 'ru' => 'Грузия', 'en' => 'Georgia'],
        'fact'    => ['tk' => 'Gipskarton önümleriniň resmi eksporty başlandy; hil we çyglylyga durnuklylygy ýokary baha berildi', 'ru' => 'Начат официальный экспорт гипсокартона; партнёры отметили качество и влагостойкость', 'en' => 'Official plasterboard export launched; partners praised quality and moisture-resistance'],
    ],
    [
        'flag'    => '🇺🇿',
        'code'    => 'UZ',
        'name'    => ['tk' => 'Özbegistan', 'ru' => 'Узбекистан', 'en' => 'Uzbekistan'],
        'fact'    => ['tk' => 'Merkezi Aziýanyň iň uly bazary — asma potolok, gipskarton we gury garyndy iberilýär', 'ru' => 'Крупнейший рынок Центральной Азии — поставки потолков, гипсокартона и сухих смесей', 'en' => 'Largest Central Asian market — ceilings, plasterboard and dry mixes supplied'],
    ],
    [
        'flag'    => '🇰🇬',
        'code'    => 'KG',
        'name'    => ['tk' => 'Gyrgyzstan', 'ru' => 'Кыргызстан', 'en' => 'Kyrgyzstan'],
        'fact'    => ['tk' => 'Asma potolok we gury gurluşyk önümleriniň doly toplumyny alýar', 'ru' => 'Получает полный ассортимент подвесных потолков и сухих строительных смесей', 'en' => 'Receives the full range of suspended ceiling and dry construction products'],
    ],
    [
        'flag'    => '🇹🇯',
        'code'    => 'TJ',
        'name'    => ['tk' => 'Täjigistan', 'ru' => 'Таджикистан', 'en' => 'Tajikistan'],
        'fact'    => ['tk' => 'Merkezi Aziýa ugry boýunça amatly geografik ýerleşiş arkaly eksport edilýär', 'ru' => 'Экспорт по центральноазиатскому маршруту с удобной географической доступностью', 'en' => 'Exported via Central Asian route with convenient geographic access'],
    ],
    [
        'flag'    => '🇦🇫',
        'code'    => 'AF',
        'name'    => ['tk' => 'Owganystan', 'ru' => 'Афганистан', 'en' => 'Afghanistan'],
        'fact'    => ['tk' => 'Serhet goňşulygy gurluşyk materiallaryny esasy sebit bazaryna öwürdi', 'ru' => 'Общая граница делает Афганистан ключевым региональным рынком стройматериалов', 'en' => 'Shared border makes Afghanistan a key regional market for construction materials'],
    ],
    [
        'flag'    => '🇦🇲',
        'code'    => 'AM',
        'name'    => ['tk' => 'Ermenistan', 'ru' => 'Армения', 'en' => 'Armenia'],
        'fact'    => ['tk' => 'Kawkaz sebitine giňeliş çäklerinde gipskarton we potolok ulgamlary iberilýär', 'ru' => 'Поставки гипсокартона и потолочных систем в рамках кавказской экспансии', 'en' => 'Plasterboard and ceiling systems supplied as part of Caucasus expansion'],
    ],
    [
        'flag'    => '🇹🇷',
        'code'    => 'TR',
        'name'    => ['tk' => 'Türkiye', 'ru' => 'Турция', 'en' => 'Turkey'],
        'fact'    => ['tk' => 'KazanForum 2026-da görkezildi; söwda hyzmatdaşlygy işjeň ösdürilýär', 'ru' => 'Представлена на KazanForum 2026; торговое партнёрство активно развивается', 'en' => 'Showcased at KazanForum 2026; trade partnership actively growing'],
    ],
];
@endphp

<section class="exp-section">
    <div class="container">
        <div class="exp-header">
            <div class="exp-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                {{ $locale === 'ru' ? 'Экспорт' : ($locale === 'tk' ? 'Eksport' : 'Export') }}
            </div>
            <h2 class="exp-title">
                {{ $locale === 'ru' ? 'Мы поставляем в' : ($locale === 'tk' ? 'Biz iberýäris' : 'We export to') }}
                <span class="exp-title-accent">9+ {{ $locale === 'ru' ? 'стран' : ($locale === 'tk' ? 'ýurda' : 'countries') }}</span>
            </h2>
            <p class="exp-subtitle">
                {{ $locale === 'ru'
                    ? 'Наша продукция уже используется на стройках Центральной Азии, Кавказа и Ближнего Востока'
                    : ($locale === 'tk'
                        ? 'Önümlerimiz eýýäm Merkezi Aziýa, Kawkaz we Ýakyn Gündogar gurluşyklarynda ulanylýar'
                        : 'Our products are already used on construction sites across Central Asia, the Caucasus and beyond') }}
            </p>
        </div>

        <div class="exp-grid">
            @foreach($exportCountries as $c)
            <div class="exp-card">
                <div class="exp-card-top">
                    <span class="exp-flag">{{ $c['flag'] }}</span>
                    <span class="exp-country-name">{{ $c['name'][$locale] ?? $c['name']['en'] }}</span>
                </div>
                <p class="exp-card-fact">{{ $c['fact'][$locale] ?? $c['fact']['en'] }}</p>
            </div>
            @endforeach
        </div>

        <div class="exp-stats-row">
            <div class="exp-stat">
                <div class="exp-stat-num">9+</div>
                <div class="exp-stat-label">{{ $locale === 'ru' ? 'стран' : ($locale === 'tk' ? 'ýurt' : 'countries') }}</div>
            </div>
            <div class="exp-stat-divider"></div>
            <div class="exp-stat">
                <div class="exp-stat-num">4M m²</div>
                <div class="exp-stat-label">{{ $locale === 'ru' ? 'в год' : ($locale === 'tk' ? 'ýylda' : 'per year') }}</div>
            </div>
            <div class="exp-stat-divider"></div>
            <div class="exp-stat">
                <div class="exp-stat-num">ISO 9001</div>
                <div class="exp-stat-label">{{ $locale === 'ru' ? 'Сертификат' : ($locale === 'tk' ? 'Şahadatnama' : 'Certified') }}</div>
            </div>
        </div>
    </div>
</section>

<style>
/* ══════════════════════════════════════════
   EXPORT SECTION
══════════════════════════════════════════ */
.exp-section {
    padding: 80px 0 70px;
    background: #f4f7fb;
}

.exp-header {
    text-align: center;
    margin-bottom: 48px;
}

.exp-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #e8f0fb;
    color: #1271cc;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 6px 16px;
    border-radius: 20px;
    margin-bottom: 16px;
}

.exp-title {
    font-size: clamp(1.7rem, 3vw, 2.4rem);
    font-weight: 800;
    color: #0d1f3c;
    line-height: 1.2;
    margin-bottom: 12px;
}

.exp-title-accent {
    color: #1271cc;
}

.exp-subtitle {
    font-size: 1rem;
    color: #5a6a82;
    max-width: 560px;
    margin: 0 auto;
    line-height: 1.6;
}

/* ── Cards grid ── */
.exp-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 48px;
}

@media (max-width: 1100px) { .exp-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 768px)  { .exp-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; } }
@media (max-width: 480px)  { .exp-grid { grid-template-columns: 1fr 1fr; gap: 10px; } }

.exp-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px 20px;
    box-shadow: 0 2px 12px rgba(18,113,204,0.07);
    border: 1px solid rgba(18,113,204,0.08);
    transition: transform 0.22s, box-shadow 0.22s;
}
.exp-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 28px rgba(18,113,204,0.14);
}

.exp-card-top {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
}

.exp-flag {
    font-size: 2rem;
    line-height: 1;
    flex-shrink: 0;
}

.exp-country-name {
    font-size: 1rem;
    font-weight: 700;
    color: #0d1f3c;
    line-height: 1.2;
}

.exp-card-fact {
    font-size: 0.82rem;
    color: #5a6a82;
    line-height: 1.55;
    margin: 0;
}

/* ── Stats row ── */
.exp-stats-row {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0;
    background: #1271cc;
    border-radius: 20px;
    padding: 32px 48px;
    flex-wrap: wrap;
}

.exp-stat {
    text-align: center;
    padding: 0 48px;
    flex: 1;
    min-width: 140px;
}

.exp-stat-num {
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    font-weight: 900;
    color: #fff;
    line-height: 1;
    margin-bottom: 4px;
}

.exp-stat-label {
    font-size: 0.85rem;
    color: rgba(255,255,255,0.75);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}

.exp-stat-divider {
    width: 1px;
    height: 48px;
    background: rgba(255,255,255,0.2);
    flex-shrink: 0;
}

@media (max-width: 600px) {
    .exp-stats-row { padding: 24px 20px; gap: 16px; }
    .exp-stat { padding: 0 20px; }
    .exp-stat-divider { display: none; }
}
</style>

{{-- ══════════════════════════════════════════════
     PARALLAX PROJECTS SECTION
══════════════════════════════════════════════ --}}
@php
$parallaxLocale = app()->getLocale();
$parallaxProjects = [
    ['img' => asset('images/projects/p1.webp'), 'name' => ['tk' => 'Berkarar Söwda Merkezi', 'ru' => 'ТЦ Беркарар', 'en' => 'Berkarar Shopping Center'], 'pos' => 'center 30%'],
    ['img' => asset('images/projects/p2.webp'), 'name' => ['tk' => 'Aşgabat Siti Söwda Merkezi', 'ru' => 'ТЦ Ашхабад Сити', 'en' => 'Ashgabat City Mall'], 'pos' => 'center center'],
    ['img' => asset('images/projects/p3.webp'), 'name' => ['tk' => 'Aý Şemaly Restaurant', 'ru' => 'Ресторан Ай Шемалы', 'en' => 'Musetti Restaurant'], 'pos' => 'center 40%'],
    ['img' => asset('images/projects/p4.webp'), 'name' => ['tk' => 'Roýal Restoran', 'ru' => 'Ресторан Роял', 'en' => 'Royal Restaurant'], 'pos' => 'center 50%'],
    ['img' => asset('images/projects/p5.webp'), 'name' => ['tk' => 'Altyn Asyr Söwda Merkezi', 'ru' => 'ТЦ Алтын Асыр', 'en' => 'Altyn Asyr Shopping Center'], 'pos' => 'center 35%'],
    ['img' => asset('images/projects/p6.webp'), 'name' => ['tk' => 'Spark Kinoteatr', 'ru' => 'Кинотеатр Спарк', 'en' => 'Spark Cinema'], 'pos' => 'center center'],
];
@endphp

<section class="prx-section">

    {{-- Sticky header that stays while scrolling through projects --}}
    <div class="prx-sticky-label">
        <span>{{ $parallaxLocale === 'ru' ? 'Наши проекты' : ($parallaxLocale === 'tk' ? 'Taslamalar' : 'Projects') }}</span>
    </div>

    @foreach($parallaxProjects as $idx => $proj)
    <div class="prx-band js-prx-band">
        {{-- Parallax background --}}
        <div class="prx-bg js-prx-bg"
             style="background-image:url('{{ $proj['img'] }}');background-position:{{ $proj['pos'] }}">
        </div>
        <div class="prx-dim"></div>

        {{-- Content: alternating left / right --}}
        <div class="prx-content {{ $idx % 2 === 0 ? 'prx-content--l' : 'prx-content--r' }}">
            <div class="prx-index">{{ str_pad($idx+1, 2, '0', STR_PAD_LEFT) }}</div>
            <h3 class="prx-name">{{ $proj['name'][$parallaxLocale] ?? $proj['name']['en'] }}</h3>
            <div class="prx-rule"></div>
        </div>

        {{-- Decorative large number --}}
        <div class="prx-ghost-num {{ $idx % 2 === 0 ? 'prx-ghost-num--r' : 'prx-ghost-num--l' }}">
            {{ str_pad($idx+1, 2, '0', STR_PAD_LEFT) }}
        </div>
    </div>
    @endforeach

</section>

<style>
/* ════════════════════════════════════════════
   PARALLAX BANDS  –  editorial full-width
════════════════════════════════════════════ */
.prx-section {
    position: relative;
    background: #060e1c;
}

/* ── Sticky category label (top-left) ── */
.prx-sticky-label {
    position: sticky;
    top: 80px;
    z-index: 30;
    pointer-events: none;
    height: 0;
    overflow: visible;
}
.prx-sticky-label span {
    display: inline-flex;
    align-items: center;
    margin-left: 40px;
    padding: 6px 20px;
    background: rgba(18,113,204,0.92);
    backdrop-filter: blur(8px);
    color: #fff;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    border-radius: 0 0 10px 10px;
}
@media(max-width:600px){ .prx-sticky-label span { margin-left: 16px; } }

/* ── Each band ── */
.prx-band {
    position: relative;
    width: 100%;
    height: 100vh;
    min-height: 480px;
    max-height: 780px;
    overflow: hidden;
    display: flex;
    align-items: center;
}

/* ── Parallax background layer ── */
.prx-bg {
    position: absolute;
    inset: -20% 0;          /* extra top/bottom for travel room */
    background-size: cover;
    background-repeat: no-repeat;
    will-change: transform;
    transition: transform 0s linear;
}

/* Dark gradient dimmer */
.prx-dim {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(to right,  rgba(4,10,30,0.72) 0%, rgba(4,10,30,0.0) 55%),
        linear-gradient(to bottom, rgba(4,10,30,0.30) 0%, rgba(4,10,30,0.55) 100%);
}
.prx-band:nth-child(odd) .prx-dim {
    background:
        linear-gradient(to left,   rgba(4,10,30,0.72) 0%, rgba(4,10,30,0.0) 55%),
        linear-gradient(to bottom, rgba(4,10,30,0.30) 0%, rgba(4,10,30,0.55) 100%);
}

/* ── Text content ── */
.prx-content {
    position: relative;
    z-index: 10;
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 0 72px;
    max-width: 560px;
}
.prx-content--l { margin-right: auto; align-items: flex-start; }
.prx-content--r { margin-left: auto;  align-items: flex-end;   text-align: right; }

.prx-index {
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.18em;
    color: #4ea3ff;
    text-transform: uppercase;
}

.prx-name {
    font-size: clamp(2rem, 4vw, 3.2rem);
    font-weight: 900;
    color: #fff;
    margin: 0;
    line-height: 1.1;
    letter-spacing: -0.025em;
    text-shadow: 0 4px 32px rgba(0,0,0,0.5);
}

.prx-rule {
    width: 52px;
    height: 3px;
    background: linear-gradient(90deg, #1271cc, #4ea3ff);
    border-radius: 2px;
    margin-top: 6px;
}
.prx-content--r .prx-rule { align-self: flex-end; }

/* ── Ghost number (decorative) ── */
.prx-ghost-num {
    position: absolute;
    bottom: -0.1em;
    font-size: clamp(8rem, 20vw, 18rem);
    font-weight: 900;
    line-height: 1;
    letter-spacing: -0.06em;
    color: rgba(255,255,255,0.04);
    pointer-events: none;
    user-select: none;
    z-index: 5;
}
.prx-ghost-num--l { left: 32px; }
.prx-ghost-num--r { right: 32px; }

/* ── Separator between bands ── */
.prx-band + .prx-band::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: rgba(255,255,255,0.07);
    z-index: 20;
}

/* ── Responsive ── */
@media (max-width: 768px) {
    .prx-band { height: 70vw; min-height: 320px; max-height: 520px; }
    .prx-content { padding: 0 28px; max-width: 85vw; }
    .prx-content--r { margin-left: auto; }
    .prx-name { font-size: clamp(1.4rem, 6vw, 2.2rem); }
    .prx-ghost-num { font-size: clamp(5rem, 28vw, 10rem); }
}
@media (max-width: 480px) {
    .prx-band { max-height: 400px; }
    .prx-content--r { margin-left: 0; align-items: flex-start; text-align: left; }
    .prx-content--r .prx-rule { align-self: flex-start; }
    .prx-ghost-num { display: none; }
}
</style>

<script>
(function () {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var bands = Array.from(document.querySelectorAll('.js-prx-band'));
    if (!bands.length) return;
    var raf = false;

    function tick() {
        var vh = window.innerHeight;
        bands.forEach(function (band) {
            var bg   = band.querySelector('.js-prx-bg, .prx-bg');
            if (!bg) return;
            var rect = band.getBoundingClientRect();
            if (rect.bottom < -vh * 0.5 || rect.top > vh * 1.5) return;
            /* how far band centre is from viewport centre, normalised */
            var progress = (rect.top + rect.height * 0.5 - vh * 0.5) / (vh + rect.height);
            /* shift bg ±14% of its own height */
            bg.style.transform = 'translateY(' + (progress * 28) + '%)';
        });
        raf = false;
    }

    window.addEventListener('scroll', function () {
        if (!raf) { raf = true; requestAnimationFrame(tick); }
    }, { passive: true });

    tick();
})();
</script>

{{-- ══════════════════════════════════════════════
     CATEGORIES GRID
══════════════════════════════════════════════ --}}
<section class="wlc-categories-section">
    <div class="container">
        <div class="wlc-section-header">
            <div class="wlc-section-badge">@lang('main.products')</div>
            <h2 class="wlc-section-title">@lang('main.categories')</h2>
            <p class="wlc-section-sub">@lang('main.categories_subtitle')</p>
        </div>

        <div class="wlc-cat-grid">
            @foreach ($categories->take(8) as $item)
                @php
                    $item = is_array($item) ? (object)$item : $item;
                    $categoryName = $item->name ?? 'Category';
                    $categoryImage = $item->image ?? asset('images/placeholder_category_1x05.webp');
                @endphp
                <a href="{{ isset($item->slug) && $item->slug ? route('category.products.slug', ['slug' => $item->slug]) : route('category.products', ['category_id' => $item->id]) }}" class="wlc-cat-card">
                    <div class="wlc-cat-img-wrap">
                        <img src="{{ $categoryImage }}" alt="{{ $categoryName }}" class="wlc-cat-img" loading="lazy" onerror="catImgFallback(this)" />
                        <div class="wlc-cat-overlay"></div>
                    </div>
                    <div class="wlc-cat-footer">
                        <span class="wlc-cat-name">{{ $categoryName }}</span>
                        <span class="wlc-cat-arrow">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="wlc-cat-cta-wrap">
            <a href="{{ route('category.products') }}" class="wlc-btn-primary">
                {{ app()->getLocale() === 'ru' ? 'Весь каталог' : (app()->getLocale() === 'tk' ? 'Doly katalog' : 'Full Catalog') }}
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════════════
     CEILING TILES PREVIEW — 8 tiles from potolok
══════════════════════════════════════════════ --}}
<section class="wlc-ceiling-preview">
    <div class="container">
        <div class="wlc-section-header">
            <div class="wlc-section-badge wlc-section-badge--dark">
                {{ app()->getLocale() === 'ru' ? 'Коллекция' : (app()->getLocale() === 'tk' ? 'Kolleksiýa' : 'Collection') }}
            </div>
            <h2 class="wlc-section-title">
                {{ app()->getLocale() === 'ru' ? 'Потолочные плитки' : (app()->getLocale() === 'tk' ? 'Potolok plitalary' : 'Ceiling Tiles') }}
            </h2>
            <p class="wlc-section-sub">
                {{ app()->getLocale() === 'ru' ? 'Более 60 дизайнов. Виниловые 60×60, Lay-in, Clip-in и металлические системы.' : (app()->getLocale() === 'tk' ? '60-dan gowrak dizaýn. Winil 60×60, Lay-in, Clip-in we metal sistemler.' : 'Over 60 designs. Vinyl 60×60, Lay-in, Clip-in and metal systems.') }}
            </p>
        </div>

        @php
        $previewTiles = [
            ['file' => '401A0584.webp', 'label' => ['tk' => 'Ak plita', 'ru' => 'Белая плитка', 'en' => 'White Tile']],
            ['file' => '401A0593.webp', 'label' => ['tk' => 'Reňkli plita', 'ru' => 'Цветная плитка', 'en' => 'Color Tile']],
            ['file' => '401A0606.webp', 'label' => ['tk' => 'Nagyşly plita', 'ru' => 'С узором', 'en' => 'Patterned']],
            ['file' => '401A0599.webp', 'label' => ['tk' => 'Reňkli plita', 'ru' => 'Цветная плитка', 'en' => 'Color Tile']],
            ['file' => '401A0613.webp', 'label' => ['tk' => 'Nagyşly plita', 'ru' => 'С узором', 'en' => 'Patterned']],
            ['file' => '401A0617.webp', 'label' => ['tk' => 'Nagyşly plita', 'ru' => 'С узором', 'en' => 'Patterned']],
            ['file' => '401A0601.webp', 'label' => ['tk' => 'Reňkli plita', 'ru' => 'Цветная плитка', 'en' => 'Color Tile']],
            ['file' => '401A0620.webp', 'label' => ['tk' => 'Ak plita', 'ru' => 'Белая плитка', 'en' => 'White Tile']],
        ];
        $loc = app()->getLocale();
        @endphp

        <div class="wlc-cp-grid">
            @foreach($previewTiles as $i => $tile)
            <a href="{{ route('web.potolok') }}" class="wlc-cp-item">
                <div class="wlc-cp-img-wrap">
                    <img
                        src="{{ asset('images/potolok/thumb/' . $tile['file']) }}"
                        alt="{{ $tile['label'][$loc] ?? $tile['label']['en'] }}"
                        loading="{{ $i < 4 ? 'eager' : 'lazy' }}"
                        class="wlc-cp-img"
                        width="300" height="300"
                    >
                    <div class="wlc-cp-overlay">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </div>
                </div>
                <div class="wlc-cp-label">{{ $tile['label'][$loc] ?? $tile['label']['en'] }}</div>
            </a>
            @endforeach
        </div>

        <div class="wlc-cat-cta-wrap" style="margin-top:36px;">
            <a href="{{ route('web.potolok') }}" class="wlc-btn-primary">
                {{ app()->getLocale() === 'ru' ? 'Вся коллекция' : (app()->getLocale() === 'tk' ? 'Doly kolleksiýa' : 'Full Collection') }}
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════════════
     PROJECTS GALLERY SECTION
══════════════════════════════════════════════ --}}
<section class="pg-section">
    <div class="pg-header">
        <div class="pg-header__inner container">
            <div class="pg-badge">
                {{ $locale === 'ru' ? 'Реализованные проекты' : ($locale === 'tk' ? 'Tamamlanan taslamalar' : 'Completed Projects') }}
            </div>
            <h2 class="pg-title">
                {{ $locale === 'ru' ? 'Наши работы' : ($locale === 'tk' ? 'Biziň işlerimiz' : 'Our Work') }}
            </h2>
            <p class="pg-sub">
                {{ $locale === 'ru' ? 'Потолочные решения для ведущих объектов Туркменистана и региона' : ($locale === 'tk' ? 'Türkmenistanyň we sebitiň öňdebaryjy obýektleri üçin potolok çözgütleri' : 'Ceiling solutions for landmark buildings across Turkmenistan and the region') }}
            </p>
        </div>
    </div>

    @php
    $galleryItems = [
        ['img'=>'g1.webp',  'name'=>['tk'=>' Coworking',              'ru'=>' Coworking',                      'en'=>' Coworking'],              'loc'=>['tk'=>'Aşgabat',       'ru'=>'Ашгабад',        'en'=>'Ashgabat']],
        ['img'=>'g3.webp',  'name'=>['tk'=>'Arkach Işewürlik Merkezi',          'ru'=>'Бизнес-Центр Аркач',                       'en'=>'Arkach Business Center'],           'loc'=>['tk'=>'Aşgabat',       'ru'=>'Ашгабад',        'en'=>'Ashgabat']],
        ['img'=>'g4.webp',  'name'=>['tk'=>'Halkara Telekeçiler Uniwersiteti',  'ru'=>'Международный университет',                 'en'=>'Intl. Entrepreneurs University'],   'loc'=>['tk'=>'Aşgabat',       'ru'=>'Ашгабад',        'en'=>'Ashgabat']],
        ['img'=>'g5.webp',  'name'=>['tk'=>'Aý Şemaly Restaurant',             'ru'=>'Ресторан Ай Шемалы',                       'en'=>'Ay Shemaly Restaurant'],            'loc'=>['tk'=>'Aşgabat',       'ru'=>'Ашгабад',        'en'=>'Ashgabat']],
        ['img'=>'g7.webp',  'name'=>['tk'=>'Ruhy Söwda Merkezi',               'ru'=>'ТЦ «Рухы»',                                'en'=>'Ruhy Shopping Center'],             'loc'=>['tk'=>'Mary',          'ru'=>'Мары',           'en'=>'Mary']],
        ['img'=>'g8.webp',  'name'=>['tk'=>'Gündogar Myhmanhana',              'ru'=>'Гостиница «Гündogar»',                     'en'=>'Gundogar Hotel'],                   'loc'=>['tk'=>'Türkmenabat',   'ru'=>'Туркменабад',    'en'=>'Turkmenabat']],
        ['img'=>'g10.webp', 'name'=>['tk'=>'Aşgabat Halkara Howa Menzili',    'ru'=>'Аэропорт Ашхабада',                        'en'=>'Ashgabat Airport'],                 'loc'=>['tk'=>'Aşgabat',       'ru'=>'Ашгабад',        'en'=>'Ashgabat']],
        ['img'=>'g12.webp', 'name'=>['tk'=>'Altyn Asyr Mall',                  'ru'=>'ТЦ «Алтын Асыр»',                          'en'=>'Altyn Asyr Mall'],                  'loc'=>['tk'=>'Balkanabat',    'ru'=>'Балканабад',     'en'=>'Balkanabad']],
    ];
    @endphp

    {{-- ROW 1: big left (2/3) + stack right (1/3) --}}
    <div class="pg-layout container">

        <div class="pg-row pg-row--A">
            {{-- Featured big --}}
            <a href="{{ route('web.projects') }}" class="pg-cell pg-cell--big">
                <img src="{{ asset('images/gallery/' . $galleryItems[0]['img']) }}" alt="{{ $galleryItems[0]['name'][$locale] ?? $galleryItems[0]['name']['en'] }}" loading="eager" class="pg-cell__img">
                <div class="pg-cell__caption">
                    <span class="pg-cell__num">01</span>
                    <span class="pg-cell__name">{{ $galleryItems[0]['name'][$locale] ?? $galleryItems[0]['name']['en'] }}</span>
                    <span class="pg-cell__loc">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        {{ $galleryItems[0]['loc'][$locale] ?? $galleryItems[0]['loc']['en'] }}
                    </span>
                </div>
            </a>
            {{-- Right stack: 2 cells --}}
            <div class="pg-stack">
                @foreach([$galleryItems[1], $galleryItems[2]] as $si => $item)
                <a href="{{ route('web.projects') }}" class="pg-cell pg-cell--half">
                    <img src="{{ asset('images/gallery/' . $item['img']) }}" alt="{{ $item['name'][$locale] ?? $item['name']['en'] }}" loading="lazy" class="pg-cell__img">
                    <div class="pg-cell__caption">
                        <span class="pg-cell__num">{{ str_pad($si + 2, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="pg-cell__name">{{ $item['name'][$locale] ?? $item['name']['en'] }}</span>
                        <span class="pg-cell__loc">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            {{ $item['loc'][$locale] ?? $item['loc']['en'] }}
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        {{-- ROW 2: 3 equal cells --}}
        <div class="pg-row pg-row--B">
            @foreach([$galleryItems[3], $galleryItems[4], $galleryItems[5]] as $si => $item)
            <a href="{{ route('web.projects') }}" class="pg-cell pg-cell--third">
                <img src="{{ asset('images/gallery/' . $item['img']) }}" alt="{{ $item['name'][$locale] ?? $item['name']['en'] }}" loading="lazy" class="pg-cell__img">
                <div class="pg-cell__caption">
                    <span class="pg-cell__num">{{ str_pad($si + 4, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="pg-cell__name">{{ $item['name'][$locale] ?? $item['name']['en'] }}</span>
                    <span class="pg-cell__loc">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        {{ $item['loc'][$locale] ?? $item['loc']['en'] }}
                    </span>
                </div>
            </a>
            @endforeach
        </div>

        {{-- ROW 3: small left (1/3) + big right (2/3) --}}
        <div class="pg-row pg-row--C">
            <div class="pg-stack">
                @foreach([$galleryItems[6], $galleryItems[7]] as $si => $item)
                <a href="{{ route('web.projects') }}" class="pg-cell pg-cell--half">
                    <img src="{{ asset('images/gallery/' . $item['img']) }}" alt="{{ $item['name'][$locale] ?? $item['name']['en'] }}" loading="lazy" class="pg-cell__img">
                    <div class="pg-cell__caption">
                        <span class="pg-cell__num">{{ str_pad($si + 7, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="pg-cell__name">{{ $item['name'][$locale] ?? $item['name']['en'] }}</span>
                        <span class="pg-cell__loc">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            {{ $item['loc'][$locale] ?? $item['loc']['en'] }}
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
            {{-- Featured big right --}}
            <a href="{{ route('web.projects') }}" class="pg-cell pg-cell--big">
                <img src="{{ asset('images/gallery/g6.webp') }}" alt="{{ $locale === 'ru' ? 'Терминал порта' : ($locale === 'tk' ? 'Port terminaly' : 'Sea Port Terminal') }}" loading="lazy" class="pg-cell__img">
                <div class="pg-cell__caption">
                    <span class="pg-cell__num">09</span>
                    <span class="pg-cell__name">{{ $locale === 'ru' ? 'Терминал Туркменбашинского порта' : ($locale === 'tk' ? 'Türkmenbaşy Deňiz Portunyň Terminaly' : 'Turkmenbashi Sea Port Terminal') }}</span>
                    <span class="pg-cell__loc">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        {{ $locale === 'ru' ? 'Туркменбаши' : ($locale === 'tk' ? 'Türkmenbaşy' : 'Turkmenbashi') }}
                    </span>
                </div>
            </a>
        </div>

    </div>

    <div class="pg-footer container">
        <a href="{{ route('web.projects') }}" class="pg-footer__btn">
            {{ $locale === 'ru' ? 'Все проекты' : ($locale === 'tk' ? 'Ähli taslamalar' : 'All Projects') }}
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
    </div>
</section>

{{-- ══════════════════════════════════════════════
     CERTIFICATES SECTION
══════════════════════════════════════════════ --}}
@php
$certLocale = app()->getLocale();
$certificates = [
    [
        'title' => $certLocale === 'ru' ? 'О компании ES «Ак Булут»' : ($certLocale === 'tk' ? 'ES «Ak Bulut» hakynda' : 'About ES "Ak Bulut"'),
        'href'  => asset($certLocale === 'ru' ? 'files/akbulut_barada_ru.pdf' : ($certLocale === 'tk' ? 'files/akbulut_barada_tm.pdf' : 'files/akbulut_barada_en.pdf')),
    ],
    [
        'title' => $certLocale === 'ru' ? 'ISO Сертификат' : ($certLocale === 'tk' ? 'ISO Şahadatnamasy' : 'ISO Certificate'),
        'href'  => asset('files/iso.pdf'),
    ],
    [
        'title' => $certLocale === 'ru' ? 'CE Сертификат' : ($certLocale === 'tk' ? 'CE Şahadatnamasy' : 'CE Certificate'),
        'href'  => asset('files/ce.pdf'),
    ],
    [
        'title' => $certLocale === 'ru' ? 'Приложение к сертификату' : ($certLocale === 'tk' ? 'Şahadatnama goşundysy' : 'Certificate Annex'),
        'href'  => asset('files/appendix.pdf'),
    ],
];
@endphp

<section class="home-cert-section">
    <div class="container">
        <div class="home-cert-header">
            <span class="home-cert-badge">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="8" r="6"/><path d="M8.56 14.44L7 22l5-3 5 3-1.56-7.56"/></svg>
                {{ $certLocale === 'ru' ? 'Документы' : ($certLocale === 'tk' ? 'Resminamalar' : 'Documents') }}
            </span>
            <h2 class="home-cert-title">
                {{ $certLocale === 'ru' ? 'Сертификаты и документы' : ($certLocale === 'tk' ? 'Şahadatnamalar we resminamalar' : 'Certificates & Documents') }}
            </h2>
            <p class="home-cert-sub">
                {{ $certLocale === 'ru' ? 'Все наши продукты сертифицированы по международным стандартам качества.' : ($certLocale === 'tk' ? 'Ähli önümlerimiz halkara hil standartlaryna laýyklykda sertifikatlaşdyrylandyr.' : 'All our products are certified to international quality standards.') }}
            </p>
        </div>

        <div class="home-doc-grid">
            @foreach($certificates as $cert)
            <a class="home-doc-card" href="{{ $cert['href'] }}" target="_blank" rel="noopener">
                <div class="home-doc-file">
                    <div class="home-doc-icon">PDF</div>
                    <p class="home-doc-title">{{ $cert['title'] }}</p>
                </div>
                <span class="home-doc-download-btn" aria-label="Download">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <path d="M7 1v8M4 7l3 3 3-3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 11h10" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                </span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<style>
/* ══ CERTIFICATES SECTION ══ */
.home-cert-section {
    padding: 80px 0 90px;
    background: #f4f7fb;
}
.home-cert-header {
    text-align: center;
    margin-bottom: 42px;
}
.home-cert-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(10,82,158,.1);
    color: #0a529e;
    font-size: .68rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 6px 16px;
    border-radius: 50px;
    margin-bottom: 16px;
}
.home-cert-title {
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    font-weight: 800;
    color: #0d1f3c;
    margin: 0 0 12px;
}
.home-cert-sub {
    color: #5a6a82;
    font-size: .95rem;
    max-width: 520px;
    margin: 0 auto;
    line-height: 1.65;
}
.home-doc-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
    max-width: 860px;
    margin: 0 auto;
}
.home-doc-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 18px 24px;
    border-radius: 22px;
    background: #fff;
    border: 1px solid rgba(10,82,158,0.12);
    box-shadow: 0 15px 40px rgba(10,82,158,0.08);
    text-decoration: none;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.home-doc-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 45px rgba(10,82,158,0.12);
}
.home-doc-file {
    display: flex;
    align-items: center;
    gap: 16px;
    min-width: 0;
}
.home-doc-icon {
    width: 58px;
    height: 58px;
    border-radius: 16px;
    background: linear-gradient(135deg, #ff6a00, #ffa63f);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 18px;
    flex-shrink: 0;
    box-shadow: 0 12px 25px rgba(255,106,0,0.35);
}
.home-doc-title {
    font-size: 15px;
    font-weight: 600;
    color: #0a0a0a;
    margin: 0;
    line-height: 1.35;
}
.home-doc-download-btn {
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #f0f2f5;
    color: #4a5568;
    transition: background 0.22s ease, color 0.22s ease;
}
.home-doc-card:hover .home-doc-download-btn {
    background: #dde1e8;
    color: #1a202c;
}
.home-doc-card:hover .home-doc-download-btn svg {
    transform: translateY(2px);
    transition: transform 0.22s ease;
}
@media (max-width: 576px) {
    .home-cert-section { padding: 52px 0 60px; }
    .home-doc-grid { grid-template-columns: 1fr; }
    .home-doc-card { flex-direction: column; align-items: flex-start; gap: 12px; }
}
</style>

@include('inc.contact')
@include('inc.footer')

@endsection

@section('css')
<style>
/* ══════════════════════════════════════════
   GLOBAL TOKENS
══════════════════════════════════════════ */
:root {
    --brand:        #0a529e;
    --brand-mid:    #1271cc;
    --brand-light:  #e8f0fb;
    --brand-lighter:#f0f5ff;
    --text-dark:    #1a2340;
    --text-muted:   #6b7a9a;
    --border:       #dde6f5;
    --white:        #ffffff;
    --radius-sm:    10px;
    --radius:       16px;
    --radius-lg:    24px;
    --shadow-sm:    0 2px 12px rgba(10,82,158,.07);
    --shadow-md:    0 8px 32px rgba(10,82,158,.14);
    --shadow-lg:    0 16px 56px rgba(10,82,158,.18);
}

/* ══════════════════════════════════════════
   SHARED COMPONENTS
══════════════════════════════════════════ */
.wlc-section-header {
    text-align: center;
    margin-bottom: 48px;
}
.wlc-section-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--brand-light);
    color: var(--brand);
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 6px 16px;
    border-radius: 50px;
    margin-bottom: 14px;
}
.wlc-section-badge--dark {
    background: rgba(10,82,158,.10);
    color: var(--brand);
}
.wlc-section-title {
    font-size: clamp(1.6rem, 3.5vw, 2.4rem);
    font-weight: 800;
    color: var(--text-dark);
    margin: 0 0 10px;
    letter-spacing: -.4px;
}
.wlc-section-sub {
    color: var(--text-muted);
    font-size: .95rem;
    margin: 0;
    max-width: 520px;
    margin-inline: auto;
}

.wlc-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, var(--brand) 0%, var(--brand-mid) 100%);
    color: #fff;
    font-weight: 700;
    font-size: .92rem;
    padding: 13px 26px;
    border-radius: 50px;
    text-decoration: none;
    transition: transform .2s, box-shadow .2s, opacity .2s;
    box-shadow: 0 4px 18px rgba(10,82,158,.28);
}
.wlc-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(10,82,158,.38);
    color: #fff;
    opacity: .93;
}
.wlc-btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    color: var(--brand);
    font-weight: 700;
    font-size: .92rem;
    padding: 12px 24px;
    border-radius: 50px;
    border: 2px solid var(--brand);
    text-decoration: none;
    transition: background .2s, color .2s;
}
.wlc-btn-ghost:hover { background: var(--brand); color: #fff; }

/* ══════════════════════════════════════════
   SPOTLIGHT — ASMA PATALOK HERO
══════════════════════════════════════════ */
.wlc-spotlight {
    padding: 80px 0 72px;
    background: linear-gradient(160deg, #f0f5ff 0%, #ffffff 55%, #e8f0fb 100%);
    position: relative;
    overflow: hidden;
}
.wlc-spotlight::before {
    content: '';
    position: absolute;
    top: -60px; right: -80px;
    width: 420px; height: 420px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(10,82,158,.06) 0%, transparent 70%);
    pointer-events: none;
}
.wlc-spotlight-inner {
    position: relative;
}
.wlc-spotlight-badge-wrap {
    margin-bottom: 28px;
}
.wlc-spotlight-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: linear-gradient(135deg, var(--brand), var(--brand-mid));
    color: #fff;
    font-size: .73rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 7px 18px;
    border-radius: 50px;
    box-shadow: 0 4px 16px rgba(10,82,158,.25);
}
.wlc-spotlight-text-col { padding-right: 40px; }
@media (max-width: 991px) { .wlc-spotlight-text-col { padding-right: 0; } }

.wlc-spotlight-title {
    font-size: clamp(1.9rem, 4vw, 3rem);
    font-weight: 900;
    color: var(--text-dark);
    line-height: 1.15;
    margin-bottom: 18px;
    letter-spacing: -.5px;
}
.wlc-spotlight-title-accent {
    display: block;
    background: linear-gradient(135deg, var(--brand), var(--brand-mid));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.wlc-spotlight-desc {
    font-size: 1rem;
    color: var(--text-muted);
    line-height: 1.7;
    margin-bottom: 28px;
    max-width: 480px;
}
.wlc-spotlight-features {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-bottom: 32px;
}
.wlc-sf-item {
    display: flex;
    align-items: center;
    gap: 14px;
}
.wlc-sf-icon {
    width: 44px; height: 44px;
    background: var(--brand-lighter);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--brand);
    flex-shrink: 0;
}
.wlc-sf-label {
    font-weight: 700;
    color: var(--text-dark);
    font-size: .9rem;
}
.wlc-sf-sub {
    font-size: .78rem;
    color: var(--text-muted);
    margin-top: 2px;
}
.wlc-spotlight-actions {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

/* Image grid */
.wlc-spotlight-visual {
    position: relative;
    padding: 20px 0 20px 20px;
}
.wlc-spotlight-img-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 12px;
}
.wlc-sig-main, .wlc-sig-small {
    position: relative;
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow-md);
}
.wlc-sig-main { grid-row: 1; }
.wlc-sig-side { display: flex; flex-direction: column; gap: 12px; }
.wlc-sig-main img, .wlc-sig-small img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .4s ease;
}
.wlc-sig-main { aspect-ratio: 1/1; }
.wlc-sig-small { aspect-ratio: 1/1; }
.wlc-sig-main:hover img, .wlc-sig-small:hover img { transform: scale(1.05); }
.wlc-sig-label {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    background: linear-gradient(0deg, rgba(10,30,70,.75) 0%, transparent 100%);
    color: #fff;
    font-size: .72rem;
    font-weight: 700;
    padding: 10px 10px 8px;
    letter-spacing: .5px;
    text-transform: uppercase;
}
.wlc-spotlight-stat-bubble {
    position: absolute;
    background: #fff;
    border-radius: 14px;
    padding: 10px 16px;
    box-shadow: var(--shadow-md);
    display: flex;
    flex-direction: column;
    align-items: center;
    border: 1.5px solid var(--border);
    z-index: 2;
}
.wlc-spotlight-stat-bubble strong {
    font-size: 1.15rem;
    font-weight: 900;
    color: var(--brand);
    line-height: 1;
}
.wlc-spotlight-stat-bubble span {
    font-size: .7rem;
    color: var(--text-muted);
    font-weight: 600;
    margin-top: 2px;
}
.wlc-ssb-1 { top: 0; left: 0; }
.wlc-ssb-2 { bottom: 10px; right: 0; }

@media (max-width: 991px) {
    .wlc-spotlight { padding: 50px 0 44px; }
    .wlc-spotlight-visual { margin-top: 36px; padding: 0; }
    .wlc-ssb-1 { top: -10px; left: 0; }
    .wlc-ssb-2 { bottom: 0; right: 0; }
}

/* ══════════════════════════════════════════
   CATEGORIES
══════════════════════════════════════════ */
.wlc-categories-section {
    padding: 80px 0;
    background: #f7f9fc;
}
.wlc-cat-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}
@media (max-width: 991px) { .wlc-cat-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 480px)  { .wlc-cat-grid { grid-template-columns: 1fr 1fr; gap: 12px; } }

.wlc-cat-card {
    display: block;
    border-radius: var(--radius);
    overflow: hidden;
    text-decoration: none;
    box-shadow: var(--shadow-sm);
    transition: transform .25s, box-shadow .25s;
    background: var(--white);
}
.wlc-cat-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-lg);
}
.wlc-cat-img-wrap {
    position: relative;
    aspect-ratio: 4/3;
    overflow: hidden;
}
.wlc-cat-img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform .45s ease;
    display: block;
}
.wlc-cat-card:hover .wlc-cat-img { transform: scale(1.08); }
.wlc-cat-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 40%, rgba(10,30,80,.55) 100%);
    transition: opacity .25s;
}
.wlc-cat-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 16px;
    background: var(--white);
}
.wlc-cat-name {
    font-size: .88rem;
    font-weight: 700;
    color: var(--text-dark);
    line-height: 1.35;
    flex: 1;
}
.wlc-cat-arrow {
    width: 30px; height: 30px;
    border-radius: 50%;
    background: var(--brand-lighter);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--brand);
    flex-shrink: 0;
    transition: background .2s, transform .2s;
}
.wlc-cat-card:hover .wlc-cat-arrow {
    background: var(--brand);
    color: #fff;
    transform: translateX(2px);
}
.wlc-cat-cta-wrap {
    text-align: center;
    margin-top: 40px;
}

/* ══════════════════════════════════════════
   BOARDLINE SECTION
══════════════════════════════════════════ */
.wlc-boardline-section {
    padding: 80px 0;
    background: #fff;
}
.wlc-boardline-card {
    background: linear-gradient(135deg, #051437 0%, var(--brand) 55%, var(--brand-mid) 100%);
    border-radius: var(--radius-lg);
    overflow: hidden;
    position: relative;
    box-shadow: var(--shadow-lg);
}
.wlc-boardline-bg-deco {
    position: absolute;
    inset: 0;
    background-image:
        radial-gradient(circle at 10% 80%, rgba(255,255,255,.06) 0%, transparent 40%),
        radial-gradient(circle at 90% 20%, rgba(255,255,255,.05) 0%, transparent 40%);
    pointer-events: none;
}
.wlc-boardline-content {
    padding: 56px 48px;
    position: relative;
    z-index: 1;
}
@media (max-width: 991px) { .wlc-boardline-content { padding: 40px 28px; } }

.wlc-boardline-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255,255,255,.15);
    border: 1px solid rgba(255,255,255,.25);
    color: #fff;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 6px 14px;
    border-radius: 50px;
    margin-bottom: 20px;
}
.wlc-boardline-title {
    font-size: clamp(2rem, 5vw, 3.2rem);
    font-weight: 900;
    color: #fff;
    letter-spacing: -1px;
    margin-bottom: 8px;
    line-height: 1.1;
}
.wlc-boardline-sub {
    color: rgba(255,255,255,.75);
    font-size: 1rem;
    margin-bottom: 28px;
    line-height: 1.55;
}
.wlc-boardline-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 28px;
}
.wlc-bl-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,.13);
    border: 1px solid rgba(255,255,255,.22);
    color: #fff;
    font-size: .82rem;
    font-weight: 600;
    padding: 8px 14px;
    border-radius: 10px;
    backdrop-filter: blur(4px);
}
.wlc-boardline-specs {
    display: grid;
    grid-template-columns: repeat(3, auto);
    gap: 12px 20px;
    margin-bottom: 32px;
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,.15);
}
@media (max-width: 480px) { .wlc-boardline-specs { grid-template-columns: 1fr; } }
.wlc-bl-spec {
    display: flex;
    flex-direction: column;
    gap: 3px;
}
.wlc-bl-spec-label {
    font-size: .7rem;
    color: rgba(255,255,255,.55);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.wlc-bl-spec-val {
    font-size: .9rem;
    color: #fff;
    font-weight: 700;
}
.wlc-boardline-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    color: var(--brand);
    font-weight: 700;
    font-size: .92rem;
    padding: 13px 26px;
    border-radius: 50px;
    text-decoration: none;
    transition: transform .2s, box-shadow .2s;
    box-shadow: 0 4px 20px rgba(0,0,0,.18);
}
.wlc-boardline-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 32px rgba(0,0,0,.25); color: var(--brand); }

.wlc-boardline-img-col {
    display: flex;
    align-items: stretch;
    min-height: 360px;
}
.wlc-boardline-img-wrap {
    position: relative;
    width: 100%;
    overflow: hidden;
}
.wlc-boardline-img {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
    opacity: .85;
    transition: opacity .3s;
}
.wlc-boardline-img-wrap:hover .wlc-boardline-img { opacity: 1; }
.wlc-boardline-img-badge {
    position: absolute;
    top: 20px; right: 20px;
    background: rgba(255,255,255,.92);
    backdrop-filter: blur(8px);
    border-radius: 12px;
    padding: 10px 16px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: .82rem;
    font-weight: 700;
    color: var(--brand);
    box-shadow: var(--shadow-sm);
}
@media (max-width: 991px) { .wlc-boardline-img-col { min-height: 240px; } }

/* ══════════════════════════════════════════
   CEILING TILES PREVIEW
══════════════════════════════════════════ */
.wlc-ceiling-preview {
    padding: 80px 0;
    background: #f7f9fc;
}
.wlc-cp-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
}
@media (max-width: 991px)  { .wlc-cp-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 575px)  { .wlc-cp-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; } }

.wlc-cp-item {
    display: flex;
    flex-direction: column;
    gap: 10px;
    text-decoration: none;
    border-radius: var(--radius);
    overflow: hidden;
    background: var(--white);
    box-shadow: var(--shadow-sm);
    transition: transform .25s, box-shadow .25s;
}
.wlc-cp-item:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
}
.wlc-cp-img-wrap {
    position: relative;
    aspect-ratio: 1/1;
    overflow: hidden;
    background: #edf1f8;
}
.wlc-cp-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .45s ease;
}
.wlc-cp-item:hover .wlc-cp-img { transform: scale(1.08); }
.wlc-cp-overlay {
    position: absolute;
    inset: 0;
    background: rgba(10,82,158,.32);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity .25s;
}
.wlc-cp-item:hover .wlc-cp-overlay { opacity: 1; }
.wlc-cp-label {
    font-size: .82rem;
    font-weight: 600;
    color: var(--text-dark);
    padding: 0 14px 14px;
    line-height: 1.3;
}

/* ══════════════════════════════════════════
   VIDEO WRAP  — clean standalone block
══════════════════════════════════════════ */
.wlc-video-wrap {
    background: #f0f4fa;
    padding: 64px 0;
    border-top: 1px solid #e2e9f5;
    border-bottom: 1px solid #e2e9f5;
}

/* ══════════════════════════════════════════
   EXPORT SECTION separator
══════════════════════════════════════════ */
.wlc-export-section {
    background: #fff;
    padding: 72px 0 64px;
    border-bottom: 1px solid #e8eef8;
}

/* ══════════════════════════════════════════
   STATS STRIP
══════════════════════════════════════════ */
.wlc-stats-section {
    padding: 72px 0;
    background: linear-gradient(135deg, #0a3d7a 0%, #1271cc 60%, #1a8fe8 100%);
    position: relative;
    overflow: hidden;
}
/* subtle radial glow */
.wlc-stats-section::before {
    content: '';
    position: absolute;
    top: -60%;
    left: 50%;
    transform: translateX(-50%);
    width: 800px;
    height: 800px;
    background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 65%);
    pointer-events: none;
}
.wlc-stats-grid {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0;
    flex-wrap: wrap;
}
.wlc-stat-item {
    text-align: center;
    padding: 16px 40px;
}
@media (max-width: 767px) { .wlc-stat-item { padding: 14px 20px; } }
.wlc-stat-number {
    font-size: clamp(1.6rem, 4vw, 2.5rem);
    font-weight: 900;
    color: #fff;
    line-height: 1;
    margin-bottom: 6px;
    letter-spacing: -.5px;
}
.wlc-stat-label {
    font-size: .75rem;
    color: rgba(255,255,255,.7);
    font-weight: 600;
    letter-spacing: .5px;
    text-transform: uppercase;
}
.wlc-stat-divider {
    width: 1px;
    height: 48px;
    background: rgba(255,255,255,.2);
    flex-shrink: 0;
}
@media (max-width: 575px) { .wlc-stat-divider { display: none; } }

/* ══════════════════════════════════════════
   EXPORT SECTION
══════════════════════════════════════════ */
.wlc-export-countries {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
}
.wlc-export-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--brand-lighter);
    border: 1.5px solid var(--brand-light);
    color: var(--text-dark);
    font-size: .88rem;
    font-weight: 600;
    padding: 10px 20px;
    border-radius: 50px;
    transition: background .2s, color .2s, transform .18s, box-shadow .18s;
}
.wlc-export-chip:hover {
    background: var(--brand);
    border-color: var(--brand);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 4px 14px rgba(10,82,158,.22);
}
.wlc-export-flag { font-size: 1.15rem; }

/* ══════════════════════════════════════════
   VIDEO ELEMENT
══════════════════════════════════════════ */
.wlc-video {
    width: 100%;
    max-height: 560px;
    object-fit: cover;
    display: block;
    background: #000;
}

/* ══════════════════════════════════════════
   PROJECTS GALLERY SECTION
══════════════════════════════════════════ */
.pg-section {
    padding: 100px 0 80px;
    background: #0d1828;
}

.pg-header {
    margin-bottom: 56px;
}
.pg-header__inner {
    text-align: center;
}
.pg-badge {
    display: inline-block;
    background: rgba(18,113,204,0.18);
    color: rgba(255,255,255,0.7);
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    padding: 6px 18px;
    border-radius: 50px;
    border: 1px solid rgba(255,255,255,0.1);
    margin-bottom: 18px;
}
.pg-title {
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 800;
    color: #fff;
    margin: 0 0 14px;
    letter-spacing: -0.5px;
}
.pg-sub {
    font-size: 1.05rem;
    color: rgba(255,255,255,0.5);
    max-width: 580px;
    margin: 0 auto;
    line-height: 1.6;
}

/* ── Editorial layout ── */
.pg-layout {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.pg-row {
    display: flex;
    gap: 6px;
}

/* Row A & C: big (2/3) + stack (1/3) */
.pg-row--A,
.pg-row--C {
    height: 480px;
}
.pg-row--B {
    height: 320px;
}

@media (max-width: 1199px) {
    .pg-row--A, .pg-row--C { height: 380px; }
    .pg-row--B { height: 260px; }
}
@media (max-width: 767px) {
    .pg-row--A, .pg-row--C { flex-direction: column; height: auto; }
    .pg-row--B { flex-direction: column; height: auto; }
}

/* Stack = vertical flex of two halves */
.pg-stack {
    display: flex;
    flex-direction: column;
    gap: 6px;
    flex: 1;
    min-width: 0;
}

/* Cells */
.pg-cell {
    position: relative;
    overflow: hidden;
    border-radius: 14px;
    display: block;
    background: #111c2e;
    text-decoration: none;
    flex-shrink: 0;
}
.pg-cell--big   { flex: 2; min-width: 0; }
.pg-cell--half  { flex: 1; min-width: 0; }
.pg-cell--third { flex: 1; min-width: 0; }

@media (max-width: 767px) {
    .pg-cell--big  { height: 280px; flex: none; }
    .pg-cell--half { height: 160px; flex: none; }
    .pg-cell--third { height: 200px; flex: none; }
    .pg-stack { flex-direction: row; }
}
@media (max-width: 480px) {
    .pg-cell--big  { height: 220px; }
    .pg-cell--half { height: 130px; }
    .pg-cell--third { height: 160px; }
}

.pg-cell__img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.65s cubic-bezier(0.25,0.46,0.45,0.94);
}
.pg-cell:hover .pg-cell__img { transform: scale(1.07); }

/* Always-visible caption at bottom */
.pg-cell__caption {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    padding: 40px 20px 18px;
    background: linear-gradient(0deg, rgba(4,12,35,0.88) 0%, transparent 100%);
    display: flex;
    flex-direction: column;
    gap: 3px;
    transform: translateY(4px);
    transition: transform 0.3s ease;
}
.pg-cell:hover .pg-cell__caption { transform: translateY(0); }

.pg-cell__num {
    font-size: .62rem;
    font-weight: 800;
    color: rgba(255,255,255,0.4);
    letter-spacing: 2px;
    line-height: 1;
}
.pg-cell__name {
    font-size: clamp(.82rem, 1.3vw, 1rem);
    font-weight: 700;
    color: #fff;
    line-height: 1.25;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.pg-cell--big .pg-cell__name {
    font-size: clamp(1rem, 1.8vw, 1.25rem);
    font-weight: 800;
}
.pg-cell__loc {
    font-size: .72rem;
    color: rgba(255,255,255,0.55);
    display: flex;
    align-items: center;
    gap: 4px;
    margin-top: 2px;
}

/* ── Footer button ── */
.pg-footer {
    display: flex;
    justify-content: center;
    padding-top: 48px;
}
.pg-footer__btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: transparent;
    border: 1.5px solid rgba(255,255,255,0.25);
    color: rgba(255,255,255,0.85);
    font-size: .92rem;
    font-weight: 700;
    padding: 14px 32px;
    border-radius: 50px;
    text-decoration: none;
    transition: background 0.25s, border-color 0.25s, color 0.25s, transform 0.2s;
    letter-spacing: 0.3px;
}
.pg-footer__btn:hover {
    background: rgba(18,113,204,0.35);
    border-color: rgba(255,255,255,0.5);
    color: #fff;
    transform: translateY(-2px);
}
</style>
@endsection

@section('js')
<script>
    var catFallbackMap = [
        { keywords: ['acoustic', 'akustik', 'wooden ceiling', 'wall cladding', 'tahta', 'agaç', 'дерев'], src: '{{ asset('storage/categories/661/akustik-22.webp') }}' },
        { keywords: ['accessor', 'aksesu', 'аксессуар', 'agraf', 'klip'], src: '{{ asset('storage/products/567/Agraf.webp') }}' },
        { keywords: ['gips', 'гипс', 'plaster', 'drywall'], src: '{{ asset('storage/products/628/GIPS-11.webp') }}' },
        { keywords: ['lay-in', 'layin', 'лэй'], src: '{{ asset('images/layin.webp') }}' },
        { keywords: ['clip', 'клип', 'klip-in'], src: '{{ asset('storage/products/556/klipinnn.webp') }}' },
        { keywords: ['profil', 'profile', 'профил', 't-bar'], src: '{{ asset('storage/products/569/T-profil.webp') }}' },
    ];
    function catImgFallback(img) {
        img.onerror = null;
        var name = (img.alt || '').toLowerCase();
        var found = false;
        for (var i = 0; i < catFallbackMap.length; i++) {
            var entry = catFallbackMap[i];
            for (var j = 0; j < entry.keywords.length; j++) {
                if (name.indexOf(entry.keywords[j]) !== -1) {
                    img.src = entry.src;
                    found = true;
                    break;
                }
            }
            if (found) break;
        }
        if (!found) img.src = '{{ asset('images/placeholder_category_1x05.webp') }}';
    }

    var loadingText = '{{trans("main.loading")}}';
    var sendText = '{{trans("main.send")}}';
    var button = `<a class="text-decoration-none text-white" disabled>
  <span class="spinner-border spinner-border-sm text-white" role="status" aria-hidden="true"></span>
  `+loadingText+`...
</a>`;

    $(document).ready(function() {
        var hash = window.location.hash;
        if (hash && hash.length > 1) {
            var target = $(hash);
            if (target.length) {
                setTimeout(function() {
                    $('html, body').animate({ scrollTop: target.offset().top - 100 }, 800);
                }, 100);
            }
        }

        $(".contact-btn").click(function(e){
            e.preventDefault();
            var fio = $("input[name=contact_name]").val();
            var phone = $("input[name=contact_phone]").val();
            var text_body = $("textarea[name=text_body]").val();
            $('.contact-btn').html(button);
            $.ajax({
                type:'POST',
                url:"/api/feedback",
                data:{ name:fio, phone:phone, body:text_body },
                success:function(data){
                    $('.contact-btn').html(sendText);
                    $("input[name=contact_name]").val('');
                    $("input[name=contact_phone]").val('');
                    $("textarea[name=text_body]").val('');
                    document.getElementById('contactSuccessOverlay').classList.add('show');
                    fetch('https://hook.eu1.make.com/rv55a48znv0l59gd2cnp10g67aepxm4q', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({ action: 'create_contact', email: '', firstName: fio, phone: phone, message: text_body, source: 'website_contact_form', language: '{{ app()->getLocale() }}' }) });
                },
                error: function (params) {
                    var errMsg = '';
                    if(params.responseJSON && params.responseJSON.error){
                        if(params.responseJSON.error.phone) errMsg = params.responseJSON.error.phone[0];
                        else if(params.responseJSON.error.name) errMsg = params.responseJSON.error.name[0];
                        else if(params.responseJSON.error.body) errMsg = params.responseJSON.error.body[0];
                    }
                    if(errMsg) alert(errMsg);
                    $('.contact-btn').html(sendText);
                }
            });
        });
    });
</script>
@endsection
