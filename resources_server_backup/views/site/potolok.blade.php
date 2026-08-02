@extends('layouts.site')

@section('seo_title'){{ app()->getLocale() === 'ru' ? 'Потолочные плитки' : (app()->getLocale() === 'tk' ? 'Potolok plitalary' : 'Ceiling Tiles') }}@endsection
@section('seo_description'){{ app()->getLocale() === 'ru' ? 'Полная коллекция потолочных плиток Акбулут. Виниловые, металлические, акустические системы. Более 60 вариантов дизайна.' : (app()->getLocale() === 'tk' ? 'Akbulut potolok plitalarynyň doly kolleksiýasy. Winil, metal, akustik sistemler. 60-dan gowrak dizaýn.' : 'Complete collection of Akbulut ceiling tiles. Vinyl, metal, acoustic systems. Over 60 design options.') }}@endsection

@section('content')

{{-- ══════════════════════════════════════════════
     HERO
══════════════════════════════════════════════ --}}
<section class="ptl-hero">
    <div class="ptl-hero-bg"></div>
    <div class="container">
        <div class="ptl-hero-inner">
            <span class="ptl-hero-badge">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                {{ app()->getLocale() === 'ru' ? 'Коллекция' : (app()->getLocale() === 'tk' ? 'Kolleksiýa' : 'Collection') }}
            </span>
            <h1 class="ptl-hero-title">
                {{ app()->getLocale() === 'ru' ? 'Потолочные' : (app()->getLocale() === 'tk' ? 'Potolok' : 'Ceiling') }}
                <span class="ptl-hero-accent">{{ app()->getLocale() === 'ru' ? 'плитки' : (app()->getLocale() === 'tk' ? 'plitalary' : 'Tiles') }}</span>
            </h1>
            <p class="ptl-hero-sub">
                {{ app()->getLocale() === 'ru'
                    ? 'Более 60 вариантов дизайна. Виниловые 60×60, Lay-in, Clip-in и металлические системы от Ak Bulut.'
                    : (app()->getLocale() === 'tk'
                        ? '60-dan gowrak dizaýn görnüşi. Ak Bulut-dan winil 60×60, Lay-in, Clip-in we metal sistemler.'
                        : 'Over 60 design options. Vinyl 60×60, Lay-in, Clip-in and metal systems from Ak Bulut.') }}
            </p>
            <div class="ptl-hero-stats">
                <div class="ptl-hero-stat">
                    <strong>60+</strong>
                    <span>{{ app()->getLocale() === 'ru' ? 'Вариантов' : (app()->getLocale() === 'tk' ? 'Görnüş' : 'Variants') }}</span>
                </div>
                <div class="ptl-hero-stat-div"></div>
                <div class="ptl-hero-stat">
                    <strong>60×60</strong>
                    <span>{{ app()->getLocale() === 'ru' ? 'см формат' : (app()->getLocale() === 'tk' ? 'sm format' : 'cm format') }}</span>
                </div>
                <div class="ptl-hero-stat-div"></div>
                <div class="ptl-hero-stat">
                    <strong>ISO 9001</strong>
                    <span>{{ app()->getLocale() === 'ru' ? 'Сертификат' : (app()->getLocale() === 'tk' ? 'Şahadatnama' : 'Certified') }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
     FILTER BAR
══════════════════════════════════════════════ --}}
<section class="ptl-filter-bar">
    <div class="container">
        <div class="ptl-filter-inner">
            <button class="ptl-filter-btn ptl-filter-btn--active" data-filter="all">
                {{ app()->getLocale() === 'ru' ? 'Все' : (app()->getLocale() === 'tk' ? 'Hemmesi' : 'All') }}
                <span class="ptl-filter-count">60</span>
            </button>
            <button class="ptl-filter-btn" data-filter="white">
                {{ app()->getLocale() === 'ru' ? 'Белые' : (app()->getLocale() === 'tk' ? 'Ak' : 'White') }}
            </button>
            <button class="ptl-filter-btn" data-filter="color">
                {{ app()->getLocale() === 'ru' ? 'Цветные' : (app()->getLocale() === 'tk' ? 'Reňkli' : 'Colored') }}
            </button>
            <button class="ptl-filter-btn" data-filter="pattern">
                {{ app()->getLocale() === 'ru' ? 'С узором' : (app()->getLocale() === 'tk' ? 'Nagyşly' : 'Patterned') }}
            </button>

            {{-- View toggle --}}
            <div class="ptl-view-toggle" style="margin-left:auto;">
                <button class="ptl-view-btn" id="ptlViewGrid" aria-label="Grid view" title="{{ app()->getLocale() === 'ru' ? 'Сетка' : (app()->getLocale() === 'tk' ? 'Setka' : 'Grid') }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                </button>
                <button class="ptl-view-btn ptl-view-btn--active" id="ptlViewList" aria-label="List view" title="{{ app()->getLocale() === 'ru' ? 'Список' : (app()->getLocale() === 'tk' ? 'Sanaw' : 'List') }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════
     GALLERY GRID
══════════════════════════════════════════════ --}}
<section class="ptl-gallery-section">
    <div class="container">

        @php
        $images = [
            ['file' => '401A0584.webp', 'type' => 'color'],
            ['file' => '401A0585.webp', 'type' => 'color'],
            ['file' => '401A0586.webp', 'type' => 'color'],
            ['file' => '401A0587.webp', 'type' => 'white'],
            ['file' => '401A0588.webp', 'type' => 'white'],
            ['file' => '401A0589.webp', 'type' => 'white'],
            ['file' => '401A0590.webp', 'type' => 'white'],
            ['file' => '401A0591.webp', 'type' => 'white'],
            ['file' => '401A0592.webp', 'type' => 'white'],
            ['file' => '401A0593.webp', 'type' => 'color'],
            ['file' => '401A0594.webp', 'type' => 'color'],
            ['file' => '401A0595.webp', 'type' => 'color'],
            ['file' => '401A0597.webp', 'type' => 'white'],
            ['file' => '401A0598.webp', 'type' => 'white'],
            ['file' => '401A0599.webp', 'type' => 'color'],
            ['file' => '401A0600.webp', 'type' => 'color'],
            ['file' => '401A0601.webp', 'type' => 'color'],
            ['file' => '401A0602.webp', 'type' => 'white'],
            ['file' => '401A0603.webp', 'type' => 'white'],
            ['file' => '401A0604.webp', 'type' => 'color'],
            ['file' => '401A0605.webp', 'type' => 'color'],
            ['file' => '401A0606.webp', 'type' => 'pattern'],
            ['file' => '401A0607.webp', 'type' => 'white'],
            ['file' => '401A0608.webp', 'type' => 'white'],
            ['file' => '401A0609.webp', 'type' => 'white'],
            ['file' => '401A0610.webp', 'type' => 'white'],
            ['file' => '401A0611.webp', 'type' => 'white'],
            ['file' => '401A0612.webp', 'type' => 'white'],
            ['file' => '401A0613.webp', 'type' => 'pattern'],
            ['file' => '401A0614.webp', 'type' => 'white'],
            ['file' => '401A0615.webp', 'type' => 'white'],
            ['file' => '401A0616.webp', 'type' => 'pattern'],
            ['file' => '401A0617.webp', 'type' => 'pattern'],
            ['file' => '401A0618.webp', 'type' => 'pattern'],
            ['file' => '401A0619.webp', 'type' => 'pattern'],
            ['file' => '401A0620.webp', 'type' => 'white'],
            ['file' => '401A0621.webp', 'type' => 'white'],
            ['file' => '401A0622.webp', 'type' => 'white'],
            ['file' => '401A0623.webp', 'type' => 'white'],
            ['file' => '401A0624.webp', 'type' => 'white'],
            ['file' => '401A0625.webp', 'type' => 'white'],
            ['file' => '401A0626.webp', 'type' => 'white'],
            ['file' => '401A0627.webp', 'type' => 'white'],
            ['file' => '401A0628.webp', 'type' => 'white'],
            ['file' => '401A0629.webp', 'type' => 'white'],
            ['file' => '401A0630.webp', 'type' => 'white'],
            ['file' => '401A0631.webp', 'type' => 'white'],
            ['file' => '401A0632.webp', 'type' => 'white'],
            ['file' => '401A0633.webp', 'type' => 'white'],
            ['file' => '401A0634.webp', 'type' => 'white'],
            ['file' => '401A0635.webp', 'type' => 'white'],
            ['file' => '401A0636.webp', 'type' => 'white'],
            ['file' => '401A0637.webp', 'type' => 'white'],
            ['file' => '401A0638.webp', 'type' => 'white'],
            ['file' => '401A0639.webp', 'type' => 'white'],
            ['file' => '401A0640.webp', 'type' => 'white'],
            ['file' => '401A0641.webp', 'type' => 'white'],
            ['file' => '401A0642.webp', 'type' => 'white'],
            ['file' => '401A0643.webp', 'type' => 'white'],
            ['file' => '401A0644.webp', 'type' => 'white'],
        ];
        @endphp

        <div class="ptl-grid is-list" id="ptlGrid">
            @foreach($images as $i => $img)
            <div class="ptl-item" data-type="{{ $img['type'] }}">
                <div class="ptl-item-inner">
                    <img
                        src="{{ asset('images/potolok/thumb/' . $img['file']) }}"
                        alt="{{ app()->getLocale() === 'ru' ? 'Потолочная плитка' : (app()->getLocale() === 'tk' ? 'Potolok plitasy' : 'Ceiling Tile') }} {{ $i + 1 }}"
                        class="ptl-img"
                        loading="{{ $i < 8 ? 'eager' : 'lazy' }}"
                        width="300" height="300"
                    >
                    <div class="ptl-item-overlay">
                        <button class="ptl-zoom-btn" data-src="{{ asset('images/potolok/' . $img['file']) }}" data-index="{{ $i }}" aria-label="Zoom">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                        </button>
                    </div>
                    <div class="ptl-item-label">
                        <span class="ptl-item-label-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="ptl-item-label-name">{{ app()->getLocale() === 'ru' ? 'Потолочная плитка' : (app()->getLocale() === 'tk' ? 'Potolok plitasy' : 'Ceiling Tile') }} {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="ptl-item-label-sub">
                            <span class="ptl-label-dot ptl-label-dot--{{ $img['type'] }}"></span>
                            60 × 60 cm &nbsp;·&nbsp;
                            @if($img['type']==='white'){{ app()->getLocale() === 'ru' ? 'Белый' : (app()->getLocale() === 'tk' ? 'Ak' : 'White') }}@elseif($img['type']==='color'){{ app()->getLocale() === 'ru' ? 'Цветной' : (app()->getLocale() === 'tk' ? 'Reňkli' : 'Colored') }}@else{{ app()->getLocale() === 'ru' ? 'С узором' : (app()->getLocale() === 'tk' ? 'Nagyşly' : 'Patterned') }}@endif
                        </span>
                        <button class="ptl-item-label-zoom ptl-zoom-btn" data-src="{{ asset('images/potolok/' . $img['file']) }}" data-index="{{ $i }}" aria-label="Zoom">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            {{ app()->getLocale() === 'ru' ? 'Увеличить' : (app()->getLocale() === 'tk' ? 'Ulalt' : 'Preview') }}
                        </button>
                    </div>
                    <div class="ptl-item-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- No results --}}
        <div class="ptl-no-results" id="ptlNoResults" style="display:none;">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#c0cadf" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <p>{{ app()->getLocale() === 'ru' ? 'Ничего не найдено' : (app()->getLocale() === 'tk' ? 'Netije ýok' : 'No results') }}</p>
        </div>

    </div>
</section>

{{-- ══════════════════════════════════════════════
     CTA STRIP
══════════════════════════════════════════════ --}}
<section class="ptl-cta-section">
    <div class="container">
        <div class="ptl-cta-card">
            <div class="ptl-cta-content">
                <h2 class="ptl-cta-title">
                    {{ app()->getLocale() === 'ru' ? 'Заинтересованы?' : (app()->getLocale() === 'tk' ? 'Gyzyklanýarsyňyzmy?' : 'Interested?') }}
                </h2>
                <p class="ptl-cta-sub">
                    {{ app()->getLocale() === 'ru'
                        ? 'Свяжитесь с нами для получения прайс-листа и технических характеристик.'
                        : (app()->getLocale() === 'tk'
                            ? 'Baha sanawy we tehniki häsiýetnamalar üçin biz bilen habarlaşyň.'
                            : 'Contact us for a price list and technical specifications.') }}
                </p>
            </div>
            <div class="ptl-cta-actions">
                <a href="{{ route('web.welcome') }}#contact" class="ptl-cta-btn-primary">
                    {{ app()->getLocale() === 'ru' ? 'Связаться' : (app()->getLocale() === 'tk' ? 'Habarlaşmak' : 'Contact Us') }}
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <a href="{{ route('category.products') }}" class="ptl-cta-btn-ghost">
                    {{ app()->getLocale() === 'ru' ? 'Весь каталог' : (app()->getLocale() === 'tk' ? 'Doly katalog' : 'Full Catalog') }}
                </a>
            </div>
        </div>
    </div>
</section>


{{-- AI Visualizer Modal --}}
<div class="ptl-ai-modal" id="ptlAiModal">
  <div class="ptl-ai-box">
    <button class="ptl-ai-close" id="ptlAiClose">×</button>

{{-- ══════════════════════════════════════════════
     LIGHTBOX
══════════════════════════════════════════════ --}}
<div class="ptl-lightbox" id="ptlLightbox" role="dialog" aria-modal="true">
    <div class="ptl-lb-backdrop"></div>
    <div class="ptl-lb-content">
        <button class="ptl-lb-close" id="ptlLbClose" aria-label="Close">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <button class="ptl-lb-nav ptl-lb-prev" id="ptlLbPrev" aria-label="Previous">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <div class="ptl-lb-img-wrap">
            <div class="ptl-lb-spinner" id="ptlLbSpinner">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.7)" stroke-width="2.5"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
            </div>
            <img src="" alt="" id="ptlLbImg" class="ptl-lb-img">
            <div class="ptl-lb-counter" id="ptlLbCounter">1 / 60</div>
        </div>
        <button class="ptl-lb-nav ptl-lb-next" id="ptlLbNext" aria-label="Next">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
        </button>
    </div>
</div>

@include('inc.contact')
@include('inc.footer')


{{-- AI Floating Button --}}
<button id="ptlAiFloat" style="
  position: fixed;
  bottom: 28px;
  right: 28px;
  z-index: 9000;
  background: linear-gradient(135deg, #6c3fc5, #a855f7);
  color: #fff;
  border: none;
  border-radius: 50px;
  padding: 14px 22px;
  font-size: 15px;
  font-weight: 800;
  cursor: pointer;
  box-shadow: 0 8px 32px rgba(108,63,197,0.45);
  display: flex;
  align-items: center;
  gap: 8px;
  transition: transform 0.2s, box-shadow 0.2s;
" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='none'">
  <span style="font-size:20px;">✨</span>
  <span>{{ app()->getLocale() === "ru" ? "AI Визуализатор" : (app()->getLocale() === "tk" ? "AI Görkeziji" : "AI Room Preview") }}</span>
</button>

@endsection

@section('css')
<style>
/* ══════════ TOKENS ══════════ */
:root {
    --brand:       #0a529e;
    --brand-mid:   #1271cc;
    --brand-light: #e8f0fb;
    --text-dark:   #1a2340;
    --text-muted:  #6b7a9a;
    --border:      #dde6f5;
    --radius:      14px;
    --radius-lg:   22px;
    --shadow-sm:   0 2px 12px rgba(10,82,158,.08);
    --shadow-md:   0 8px 32px rgba(10,82,158,.14);
    --shadow-lg:   0 20px 60px rgba(10,82,158,.20);
}

/* ══════════ HERO ══════════ */
.ptl-hero {
    position: relative;
    padding: 90px 0 72px;
    overflow: hidden;
    background: linear-gradient(160deg, #f0f5ff 0%, #ffffff 50%, #e8f0fb 100%);
}
.ptl-hero-bg {
    position: absolute;
    inset: 0;
    background-image:
        radial-gradient(circle at 80% 20%, rgba(10,82,158,.07) 0%, transparent 45%),
        radial-gradient(circle at 10% 80%, rgba(18,113,204,.05) 0%, transparent 40%);
    pointer-events: none;
}
.ptl-hero-inner {
    max-width: 680px;
    position: relative;
}
.ptl-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: linear-gradient(135deg, var(--brand), var(--brand-mid));
    color: #fff;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 7px 18px;
    border-radius: 50px;
    margin-bottom: 22px;
    box-shadow: 0 4px 16px rgba(10,82,158,.25);
}
.ptl-hero-title {
    font-size: clamp(2.2rem, 5vw, 3.6rem);
    font-weight: 900;
    color: var(--text-dark);
    line-height: 1.1;
    margin-bottom: 16px;
    letter-spacing: -.6px;
}
.ptl-hero-accent {
    display: block;
    background: linear-gradient(135deg, var(--brand), var(--brand-mid));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.ptl-hero-sub {
    font-size: 1.05rem;
    color: var(--text-muted);
    line-height: 1.7;
    margin-bottom: 36px;
    max-width: 540px;
}
.ptl-hero-stats {
    display: flex;
    align-items: center;
    gap: 0;
    flex-wrap: wrap;
}
.ptl-hero-stat {
    display: flex;
    flex-direction: column;
    padding: 0 28px 0 0;
}
.ptl-hero-stat strong {
    font-size: 1.6rem;
    font-weight: 900;
    color: var(--brand);
    line-height: 1;
}
.ptl-hero-stat span {
    font-size: .72rem;
    color: var(--text-muted);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .5px;
    margin-top: 3px;
}
.ptl-hero-stat-div {
    width: 1px;
    height: 36px;
    background: var(--border);
    margin: 0 28px 0 0;
}

/* ══════════ FILTER BAR ══════════ */
.ptl-filter-bar {
    background: #fff;
    border-bottom: 1px solid var(--border);
    padding: 16px 0;
    position: sticky;
    top: 70px;
    z-index: 100;
}
.ptl-filter-inner {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.ptl-filter-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f4f8ff;
    border: 1.5px solid var(--border);
    color: var(--text-muted);
    font-size: .82rem;
    font-weight: 600;
    padding: 8px 18px;
    border-radius: 50px;
    cursor: pointer;
    transition: all .2s;
}
.ptl-filter-btn:hover {
    background: var(--brand-light);
    border-color: var(--brand);
    color: var(--brand);
}
.ptl-filter-btn--active {
    background: var(--brand);
    border-color: var(--brand);
    color: #fff;
}
.ptl-filter-btn--active:hover {
    background: var(--brand-mid);
    border-color: var(--brand-mid);
    color: #fff;
}
.ptl-filter-count {
    background: rgba(255,255,255,.25);
    font-size: .7rem;
    padding: 1px 6px;
    border-radius: 50px;
    font-weight: 700;
}
.ptl-filter-btn--active .ptl-filter-count {
    background: rgba(255,255,255,.3);
}

/* ══════════ GALLERY GRID ══════════ */
.ptl-gallery-section {
    padding: 48px 0 80px;
    background: #f7f9fc;
}
.ptl-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 14px;
}
@media (max-width: 1199px) { .ptl-grid { grid-template-columns: repeat(4, 1fr); } }
@media (max-width: 899px)  { .ptl-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 575px)  { .ptl-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; } }

.ptl-item {
    transition: opacity .3s, transform .3s;
}
.ptl-item.hidden {
    display: none;
}
.ptl-item-inner {
    position: relative;
    border-radius: var(--radius);
    overflow: hidden;
    background: #fff;
    box-shadow: var(--shadow-sm);
    aspect-ratio: 1/1;
    cursor: pointer;
    transition: box-shadow .25s, transform .25s;
}
.ptl-item-inner:hover {
    box-shadow: var(--shadow-md);
    transform: translateY(-4px);
}
.ptl-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .4s ease;
}
.ptl-item-inner:hover .ptl-img {
    transform: scale(1.08);
}
.ptl-item-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 50%, rgba(10,20,60,.5) 100%);
    opacity: 0;
    transition: opacity .25s;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ptl-item-inner:hover .ptl-item-overlay {
    opacity: 1;
}
.ptl-zoom-btn {
    background: rgba(255,255,255,.92);
    border: none;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--brand);
    cursor: pointer;
    box-shadow: var(--shadow-md);
    transition: transform .2s, background .2s;
}
.ptl-zoom-btn:hover {
    transform: scale(1.1);
    background: #fff;
}
.ptl-item-num {
    position: absolute;
    bottom: 8px;
    right: 10px;
    font-size: .65rem;
    font-weight: 700;
    color: rgba(255,255,255,.7);
    letter-spacing: .5px;
    pointer-events: none;
}

.ptl-no-results {
    text-align: center;
    padding: 80px 20px;
    color: var(--text-muted);
}
.ptl-no-results svg { display: block; margin: 0 auto 16px; }
.ptl-no-results p { font-size: 1rem; font-weight: 600; }

/* ══════════ VIEW TOGGLE ══════════ */
.ptl-view-toggle {
    display: flex;
    align-items: center;
    gap: 4px;
    background: #f4f8ff;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    padding: 4px;
}
.ptl-view-btn {
    background: none;
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 7px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-muted);
    cursor: pointer;
    transition: background .18s, color .18s;
}
.ptl-view-btn:hover { background: var(--brand-light); color: var(--brand); }
.ptl-view-btn--active {
    background: var(--brand);
    color: #fff;
}
.ptl-view-btn--active:hover { background: var(--brand-mid); color: #fff; }

/* ══════════ LIST MODE ══════════ */
.ptl-grid.is-list {
    grid-template-columns: 1fr 1fr;
    grid-auto-rows: auto;
    gap: 12px;
}
@media (max-width: 767px) {
    .ptl-grid.is-list { grid-template-columns: 1fr; }
}

.ptl-grid.is-list .ptl-item-inner {
    display: flex;
    flex-direction: row;
    aspect-ratio: unset;
    height: 140px;
    border-radius: 14px;
    border: 1.5px solid var(--border);
    background: #fff;
    overflow: hidden;
    transition: border-color .22s, box-shadow .22s, transform .22s;
}
.ptl-grid.is-list .ptl-item-inner:hover {
    border-color: var(--brand);
    box-shadow: 0 6px 28px rgba(10,82,158,.14);
    transform: translateY(-2px);
}

.ptl-grid.is-list .ptl-img {
    width: 140px;
    height: 140px;
    flex-shrink: 0;
    object-fit: cover;
    border-radius: 0;
    transition: transform .4s ease;
}
.ptl-grid.is-list .ptl-item-inner:hover .ptl-img {
    transform: scale(1.06);
}

/* hide grid overlay in list mode */
.ptl-grid.is-list .ptl-item-overlay {
    display: none;
}

/* label shown in list mode */
.ptl-item-label { display: none; }
.ptl-grid.is-list .ptl-item-label {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 0 20px;
    flex: 1;
    gap: 4px;
    min-width: 0;
}

.ptl-item-label-num {
    font-size: .65rem;
    font-weight: 800;
    color: var(--text-muted);
    letter-spacing: 1.5px;
    text-transform: uppercase;
}
.ptl-item-label-name {
    font-size: 1rem;
    font-weight: 700;
    color: var(--text-dark);
    line-height: 1.3;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.ptl-item-label-sub {
    font-size: .8rem;
    color: var(--text-muted);
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 2px;
}
.ptl-item-label-sub .ptl-label-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    display: inline-block;
    flex-shrink: 0;
}
.ptl-item-label-sub .ptl-label-dot--white  { background: #c0c8d8; }
.ptl-item-label-sub .ptl-label-dot--color  { background: #e07c2b; }
.ptl-item-label-sub .ptl-label-dot--pattern { background: #0a529e; }

.ptl-item-label-zoom {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 10px;
    font-size: .75rem;
    font-weight: 700;
    color: var(--brand);
    cursor: pointer;
    background: none;
    border: none;
    padding: 0;
    opacity: 0;
    transition: opacity .18s;
}
.ptl-grid.is-list .ptl-item-inner:hover .ptl-item-label-zoom {
    opacity: 1;
}

/* hide grid-only num badge in list mode */
.ptl-grid.is-list .ptl-item-num {
    display: none;
}

@media (max-width: 575px) {
    .ptl-grid.is-list .ptl-item-inner { height: 100px; }
    .ptl-grid.is-list .ptl-img { width: 100px; height: 100px; }
    .ptl-item-label-name { font-size: .88rem; }
}

/* ══════════ CTA ══════════ */
.ptl-cta-section {
    padding: 72px 0;
    background: #fff;
}
.ptl-cta-card {
    background: linear-gradient(135deg, #051437 0%, var(--brand) 60%, var(--brand-mid) 100%);
    border-radius: var(--radius-lg);
    padding: 52px 56px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 32px;
    flex-wrap: wrap;
    box-shadow: var(--shadow-lg);
}
@media (max-width: 767px) { .ptl-cta-card { padding: 36px 28px; } }
.ptl-cta-title {
    font-size: clamp(1.5rem, 3vw, 2rem);
    font-weight: 900;
    color: #fff;
    margin-bottom: 8px;
    letter-spacing: -.3px;
}
.ptl-cta-sub {
    color: rgba(255,255,255,.75);
    font-size: .95rem;
    line-height: 1.6;
    margin: 0;
    max-width: 460px;
}
.ptl-cta-actions {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-shrink: 0;
    flex-wrap: wrap;
}
.ptl-cta-btn-primary {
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
    box-shadow: 0 4px 20px rgba(0,0,0,.2);
    transition: transform .2s, box-shadow .2s;
    white-space: nowrap;
}
.ptl-cta-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 32px rgba(0,0,0,.28);
    color: var(--brand);
}
.ptl-cta-btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,.12);
    border: 1.5px solid rgba(255,255,255,.35);
    color: #fff;
    font-weight: 700;
    font-size: .92rem;
    padding: 12px 22px;
    border-radius: 50px;
    text-decoration: none;
    transition: background .2s, border-color .2s;
    white-space: nowrap;
}
.ptl-cta-btn-ghost:hover {
    background: rgba(255,255,255,.2);
    border-color: rgba(255,255,255,.55);
    color: #fff;
}

/* ══════════ LIGHTBOX ══════════ */
.ptl-lightbox {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    align-items: center;
    justify-content: center;
}
.ptl-lightbox.is-open {
    display: flex;
}
.ptl-lb-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(5,10,30,.92);
    backdrop-filter: blur(8px);
    cursor: pointer;
}
.ptl-lb-content {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    gap: 16px;
    max-width: calc(100vw - 32px);
    max-height: calc(100vh - 32px);
}
.ptl-lb-img-wrap {
    position: relative;
    max-width: calc(100vw - 160px);
    max-height: calc(100vh - 80px);
}
.ptl-lb-spinner {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ptl-lb-spinner svg {
    animation: ptl-spin 1s linear infinite;
}
@keyframes ptl-spin { to { transform: rotate(360deg); } }
.ptl-lb-img {
    max-width: 100%;
    max-height: calc(100vh - 80px);
    border-radius: 16px;
    object-fit: contain;
    box-shadow: 0 24px 80px rgba(0,0,0,.5);
    display: block;
    transition: opacity .25s;
}
.ptl-lb-img.is-loading { opacity: 0; }
.ptl-lb-counter {
    position: absolute;
    bottom: -34px;
    left: 50%;
    transform: translateX(-50%);
    color: rgba(255,255,255,.6);
    font-size: .78rem;
    font-weight: 600;
    white-space: nowrap;
}
.ptl-lb-close {
    position: fixed;
    top: 20px;
    right: 20px;
    background: rgba(255,255,255,.12);
    border: 1.5px solid rgba(255,255,255,.2);
    color: #fff;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background .2s;
    z-index: 2;
}
.ptl-lb-close:hover { background: rgba(255,255,255,.22); }
.ptl-lb-nav {
    background: rgba(255,255,255,.1);
    border: 1.5px solid rgba(255,255,255,.18);
    color: #fff;
    width: 52px;
    height: 52px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
    transition: background .2s;
}
.ptl-lb-nav:hover { background: rgba(255,255,255,.2); }
@media (max-width: 575px) {
    .ptl-lb-nav { display: none; }
    .ptl-lb-img-wrap { max-width: 100%; }
}

  /* AI Visualizer Button */
  .ptl-ai-btn {
    margin-top: 6px;
    background: linear-gradient(135deg, #6c3fc5, #a855f7);
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 7px 12px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    width: 100%;
    transition: opacity 0.2s;
  }
  .ptl-ai-btn:hover { opacity: 0.85; }

  /* AI Modal */
  .ptl-ai-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 10000;
    background: rgba(5,10,30,0.92);
    backdrop-filter: blur(8px);
    align-items: center;
    justify-content: center;
    padding: 16px;
  }
  .ptl-ai-modal.is-open { display: flex; }
  .ptl-ai-box {
    background: #fff;
    border-radius: 20px;
    width: 100%;
    max-width: 680px;
    max-height: 90vh;
    overflow-y: auto;
    padding: 32px;
    position: relative;
  }
  .ptl-ai-close {
    position: absolute;
    top: 16px; right: 16px;
    background: #f0f0f0;
    border: none;
    border-radius: 50%;
    width: 36px; height: 36px;
    font-size: 20px;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
  }
  .ptl-ai-box h2 { font-size: 22px; font-weight: 800; color: #1a1a2e; margin-bottom: 6px; }
  .ptl-ai-box .ai-sub { font-size: 14px; color: #666; margin-bottom: 24px; }
  .ptl-ai-tile-preview { display: flex; align-items: center; gap: 14px; background: #f7f8fc; border-radius: 12px; padding: 12px 16px; margin-bottom: 24px; }
  .ptl-ai-tile-preview img { width: 64px; height: 64px; object-fit: cover; border-radius: 8px; }
  .ptl-ai-tile-preview span { font-size: 14px; font-weight: 600; color: #333; }
  .ptl-ai-upload-area {
    border: 2px dashed #d0d5e8;
    border-radius: 14px;
    padding: 40px 24px;
    text-align: center;
    cursor: pointer;
    transition: border-color 0.2s, background 0.2s;
    margin-bottom: 20px;
  }
  .ptl-ai-upload-area:hover, .ptl-ai-upload-area.dragover { border-color: #6c3fc5; background: #f8f4ff; }
  .ptl-ai-upload-area .upload-icon { font-size: 40px; margin-bottom: 10px; }
  .ptl-ai-upload-area p { font-size: 15px; font-weight: 600; color: #333; margin-bottom: 4px; }
  .ptl-ai-upload-area small { font-size: 13px; color: #888; }
  .ptl-ai-preview-img { width: 100%; border-radius: 10px; margin-bottom: 16px; display: none; }
  .ptl-ai-generate-btn {
    width: 100%;
    background: linear-gradient(135deg, #6c3fc5, #a855f7);
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 15px;
    font-size: 16px;
    font-weight: 800;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }
  .ptl-ai-generate-btn.visible { display: flex; }
  .ptl-ai-generate-btn:disabled { opacity: 0.65; cursor: not-allowed; }
  .ptl-ai-result { display: none; margin-top: 20px; }
  .ptl-ai-result.visible { display: block; }
  .ptl-ai-result img { width: 100%; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.15); }
  .ptl-ai-result-actions { display: flex; gap: 12px; margin-top: 14px; }
  .ptl-ai-result-actions a, .ptl-ai-result-actions button {
    flex: 1; padding: 11px; border-radius: 8px; font-size: 14px; font-weight: 700;
    text-align: center; text-decoration: none; cursor: pointer; border: none;
  }
  .ptl-ai-dl { background: #6c3fc5; color: #fff; }
  .ptl-ai-retry { background: #f0f0f0; color: #333; }
  .ptl-ai-loading {
    display: none;
    flex-direction: column;
    align-items: center;
    padding: 32px;
    gap: 16px;
  }
  .ptl-ai-loading.visible { display: flex; }
  .ptl-ai-loading .ai-spinner {
    width: 48px; height: 48px;
    border: 4px solid #e0e0e0;
    border-top-color: #6c3fc5;
    border-radius: 50%;
    animation: ptl-spin 0.9s linear infinite;
  }
  .ptl-ai-loading p { font-size: 15px; color: #555; font-weight: 600; text-align: center; }
  .ptl-ai-loading small { font-size: 13px; color: #888; }
  .ptl-ai-error { display: none; background: #fff0f0; border: 1px solid #ffcccc; border-radius: 8px; padding: 14px; color: #c0392b; font-size: 14px; margin-top: 12px; }
  .ptl-ai-error.visible { display: block; }
</style>
@endsection

@section('js')
<script>
(function () {
    /* ── Filter ── */
    var btns   = document.querySelectorAll('.ptl-filter-btn');
    var items  = document.querySelectorAll('.ptl-item');
    var noRes  = document.getElementById('ptlNoResults');

    btns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var filter = this.dataset.filter;
            btns.forEach(function (b) { b.classList.remove('ptl-filter-btn--active'); });
            this.classList.add('ptl-filter-btn--active');

            var visible = 0;
            items.forEach(function (item) {
                if (filter === 'all' || item.dataset.type === filter) {
                    item.classList.remove('hidden');
                    visible++;
                } else {
                    item.classList.add('hidden');
                }
            });
            noRes.style.display = visible === 0 ? 'block' : 'none';
        });
    });

    /* ── View toggle (Grid / List) ── */
    var gridEl    = document.getElementById('ptlGrid');
    var btnGrid   = document.getElementById('ptlViewGrid');
    var btnList   = document.getElementById('ptlViewList');
    var viewKey   = 'ptl_view';

    function setView(mode) {
        if (mode === 'list') {
            gridEl.classList.add('is-list');
            btnList.classList.add('ptl-view-btn--active');
            btnGrid.classList.remove('ptl-view-btn--active');
        } else {
            gridEl.classList.remove('is-list');
            btnGrid.classList.add('ptl-view-btn--active');
            btnList.classList.remove('ptl-view-btn--active');
        }
        try { localStorage.setItem(viewKey, mode); } catch(e) {}
    }

    // Restore from localStorage — default is 'list'
    try {
        var saved = localStorage.getItem(viewKey);
        if (saved === 'grid') setView('grid');
        // else already is-list in HTML
    } catch(e) {}

    if (btnGrid) btnGrid.addEventListener('click', function () { setView('grid'); });
    if (btnList) btnList.addEventListener('click', function () { setView('list'); });

    /* ── Lightbox ── */
    var lightbox = document.getElementById('ptlLightbox');
    var lbImg    = document.getElementById('ptlLbImg');
    var lbCount  = document.getElementById('ptlLbCounter');
    var lbClose  = document.getElementById('ptlLbClose');
    var lbPrev   = document.getElementById('ptlLbPrev');
    var lbNext   = document.getElementById('ptlLbNext');
    var lbSpinner = document.getElementById('ptlLbSpinner');
    var backdrop = lightbox.querySelector('.ptl-lb-backdrop');

    var allSrcs  = [];
    var curIndex = 0;

    document.querySelectorAll('.ptl-zoom-btn').forEach(function (btn) {
        allSrcs.push(btn.dataset.src);
    });

    function loadLbImg(src, count) {
        lbImg.classList.add('is-loading');
        lbSpinner.style.display = 'flex';
        lbCount.textContent = count;
        lbImg.onload = function () {
            lbSpinner.style.display = 'none';
            lbImg.classList.remove('is-loading');
        };
        lbImg.onerror = function () {
            lbSpinner.style.display = 'none';
            lbImg.classList.remove('is-loading');
        };
        lbImg.src = src;
    }

    function openLb(index) {
        curIndex = index;
        lightbox.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        loadLbImg(allSrcs[curIndex], (curIndex + 1) + ' / ' + allSrcs.length);
    }

    function closeLb() {
        lightbox.classList.remove('is-open');
        document.body.style.overflow = '';
        lbImg.src = '';
        lbSpinner.style.display = 'none';
    }

    function goNext() {
        curIndex = (curIndex + 1) % allSrcs.length;
        loadLbImg(allSrcs[curIndex], (curIndex + 1) + ' / ' + allSrcs.length);
    }

    function goPrev() {
        curIndex = (curIndex - 1 + allSrcs.length) % allSrcs.length;
        loadLbImg(allSrcs[curIndex], (curIndex + 1) + ' / ' + allSrcs.length);
    }

    document.querySelectorAll('.ptl-zoom-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            openLb(parseInt(this.dataset.index));
        });
    });

    document.querySelectorAll('.ptl-item-inner').forEach(function (inner) {
        inner.addEventListener('click', function () {
            var btn = this.querySelector('.ptl-zoom-btn');
            if (btn) openLb(parseInt(btn.dataset.index));
        });
    });

    lbClose.addEventListener('click', closeLb);
    backdrop.addEventListener('click', closeLb);
    lbNext.addEventListener('click', goNext);
    lbPrev.addEventListener('click', goPrev);

    document.addEventListener('keydown', function (e) {
        if (!lightbox.classList.contains('is-open')) return;
        if (e.key === 'Escape')      closeLb();
        if (e.key === 'ArrowRight')  goNext();
        if (e.key === 'ArrowLeft')   goPrev();
    });

    /* Touch swipe */
    var touchX = null;
    lightbox.addEventListener('touchstart', function (e) { touchX = e.touches[0].clientX; }, { passive: true });
    lightbox.addEventListener('touchend', function (e) {
        if (touchX === null) return;
        var dx = e.changedTouches[0].clientX - touchX;
        if (Math.abs(dx) > 50) { dx < 0 ? goNext() : goPrev(); }
        touchX = null;
    });
})();

/* ── AI Visualizer ── */
document.addEventListener("DOMContentLoaded", function() {
(function () {
  var modal       = document.getElementById('ptlAiModal');
  var floatBtn    = document.getElementById('ptlAiFloat');
  if (floatBtn) {
    floatBtn.addEventListener('click', function () {
      currentTileSrc = '';
      currentTileNum = '';
      tileImg.src = '';
      tileNum.textContent = '{{ app()->getLocale() === "ru" ? "Не выбрана" : "Not selected" }}';
      resetModal();
      modal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    });
  }
  var closeBtn    = document.getElementById('ptlAiClose');
  var uploadArea  = document.getElementById('ptlAiUploadArea');
  var fileInput   = document.getElementById('ptlAiFileInput');
  var previewImg  = document.getElementById('ptlAiPreviewImg');
  var generateBtn = document.getElementById('ptlAiGenerateBtn');
  var loading     = document.getElementById('ptlAiLoading');
  var result      = document.getElementById('ptlAiResult');
  var resultImg   = document.getElementById('ptlAiResultImg');
  var dlBtn       = document.getElementById('ptlAiDownload');
  var retryBtn    = document.getElementById('ptlAiRetry');
  var errorDiv    = document.getElementById('ptlAiError');
  var tileImg     = document.getElementById('ptlAiTileImg');
  var tileNum     = document.getElementById('ptlAiTileNum');

  var currentTileSrc = '';
  var currentTileNum = '';
  var roomBase64 = '';

  document.querySelectorAll('.ptl-ai-btn').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      currentTileSrc = this.dataset.tile;
      currentTileNum = this.dataset.num;
      tileImg.src = currentTileSrc;
      tileNum.textContent = '#' + currentTileNum;
      resetModal();
      modal.classList.add('is-open');
      document.body.style.overflow = 'hidden';
    });
  });

  function resetModal() {
    roomBase64 = '';
    previewImg.style.display = 'none';
    previewImg.src = '';
    generateBtn.classList.remove('visible');
    loading.classList.remove('visible');
    result.classList.remove('visible');
    errorDiv.classList.remove('visible');
    uploadArea.style.display = 'block';
  }

  closeBtn.addEventListener('click', closeModal);
  modal.addEventListener('click', function (e) {
    if (e.target === modal) closeModal();
  });

  function closeModal() {
    modal.classList.remove('is-open');
    document.body.style.overflow = '';
  }

  uploadArea.addEventListener('click', function () { fileInput.click(); });
  uploadArea.addEventListener('dragover', function (e) { e.preventDefault(); this.classList.add('dragover'); });
  uploadArea.addEventListener('dragleave', function () { this.classList.remove('dragover'); });
  uploadArea.addEventListener('drop', function (e) {
    e.preventDefault();
    this.classList.remove('dragover');
    if (e.dataTransfer.files[0]) handleFile(e.dataTransfer.files[0]);
  });

  fileInput.addEventListener('change', function () {
    if (this.files[0]) handleFile(this.files[0]);
  });

  function handleFile(file) {
    if (file.size > 10 * 1024 * 1024) {
      showError('File too large. Max 10 MB.');
      return;
    }
    var reader = new FileReader();
    reader.onload = function (e) {
      roomBase64 = e.target.result;
      previewImg.src = roomBase64;
      previewImg.style.display = 'block';
      generateBtn.classList.add('visible');
      result.classList.remove('visible');
      errorDiv.classList.remove('visible');
    };
    reader.readAsDataURL(file);
  }

  generateBtn.addEventListener('click', generate);
  retryBtn.addEventListener('click', function () {
    result.classList.remove('visible');
    errorDiv.classList.remove('visible');
    generateBtn.classList.add('visible');
  });

  function generate() {
    if (!roomBase64) return;
    generateBtn.classList.remove('visible');
    loading.classList.add('visible');
    result.classList.remove('visible');
    errorDiv.classList.remove('visible');

    var formData = new FormData();
    formData.append('room_image', roomBase64);
    formData.append('tile_image', currentTileSrc);
    formData.append('tile_number', currentTileNum);

    fetch('/ai-visualizer.php', {
      method: 'POST',
      body: formData
    })
    .then(function (r) { return r.json(); })
    .then(function (data) {
      loading.classList.remove('visible');
      if (data.success && data.image_url) {
        resultImg.src = data.image_url;
        dlBtn.href = data.image_url;
        result.classList.add('visible');
      } else {
        showError(data.error || 'Something went wrong. Please try again.');
        generateBtn.classList.add('visible');
      }
    })
    .catch(function (err) {
      loading.classList.remove('visible');
      showError('Network error. Please try again.');
      generateBtn.classList.add('visible');
    });
  }

  function showError(msg) {
    errorDiv.textContent = '⚠️ ' + msg;
    errorDiv.classList.add('visible');
  }
})();
}); // DOMContentLoaded

</script>

    <h2>✨ {{ app()->getLocale() === "ru" ? "Посмотреть в своей комнате" : (app()->getLocale() === "tk" ? "Öz otagymda görmek" : "See in My Room") }}</h2>
    <p class="ai-sub">{{ app()->getLocale() === "ru" ? "Загрузите фото вашей комнаты — AI покажет как будет выглядеть потолок" : (app()->getLocale() === "tk" ? "Otagyňyzyň suratyny ýükläň — AI potologyň nähili görünjekdigini görkezer" : "Upload a photo of your room — AI will show how the ceiling will look") }}</p>

    <div class="ptl-ai-tile-preview">
      <img id="ptlAiTileImg" src="" alt="Selected tile">
      <span>{{ app()->getLocale() === "ru" ? "Выбранная плитка" : (app()->getLocale() === "tk" ? "Saýlanan plita" : "Selected tile") }}: <strong id="ptlAiTileNum"></strong></span>
    </div>

    <div class="ptl-ai-upload-area" id="ptlAiUploadArea">
      <div class="upload-icon">📷</div>
      <p>{{ app()->getLocale() === "ru" ? "Нажмите или перетащите фото комнаты" : (app()->getLocale() === "tk" ? "Otag suratyny basyň ýa-da süýräň" : "Click or drag your room photo here") }}</p>
      <small>{{ app()->getLocale() === "ru" ? "JPG, PNG — до 10 МБ" : (app()->getLocale() === "tk" ? "JPG, PNG — 10 MB çenli" : "JPG, PNG — up to 10 MB") }}</small>
      <input type="file" id="ptlAiFileInput" accept="image/*" style="display:none">
    </div>

    <img class="ptl-ai-preview-img" id="ptlAiPreviewImg" src="" alt="Room preview">

    <button class="ptl-ai-generate-btn" id="ptlAiGenerateBtn">
      ✨ {{ app()->getLocale() === "ru" ? "Визуализировать с AI" : (app()->getLocale() === "tk" ? "AI bilen görkezmek" : "Visualize with AI") }}
    </button>

    <div class="ptl-ai-loading" id="ptlAiLoading">
      <div class="ai-spinner"></div>
      <p>{{ app()->getLocale() === "ru" ? "AI генерирует визуализацию..." : (app()->getLocale() === "tk" ? "AI görkezme döredýär..." : "AI is generating your visualization...") }}</p>
      <small>{{ app()->getLocale() === "ru" ? "Это займёт 15–30 секунд" : (app()->getLocale() === "tk" ? "Bu 15–30 sekunt alar" : "This will take 15–30 seconds") }}</small>
    </div>

    <div class="ptl-ai-error" id="ptlAiError"></div>

    <div class="ptl-ai-result" id="ptlAiResult">
      <p style="font-weight:700;margin-bottom:10px;">{{ app()->getLocale() === "ru" ? "Результат:" : (app()->getLocale() === "tk" ? "Netije:" : "Result:") }}</p>
      <img id="ptlAiResultImg" src="" alt="AI Result">
      <div class="ptl-ai-result-actions">
        <a id="ptlAiDownload" href="#" download="akbulut-ceiling-preview.jpg" class="ptl-ai-dl">
          ⬇ {{ app()->getLocale() === "ru" ? "Скачать" : (app()->getLocale() === "tk" ? "Ýükle" : "Download") }}
        </a>
        <button class="ptl-ai-retry" id="ptlAiRetry">
          🔄 {{ app()->getLocale() === "ru" ? "Попробовать снова" : (app()->getLocale() === "tk" ? "Täzeden synlamak" : "Try Again") }}
        </button>
      </div>
    </div>
  </div>
</div>



@endsection
