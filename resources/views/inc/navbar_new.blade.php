@php use Illuminate\Support\Str; @endphp
@php
  $navLinks = [
    [
      'label' => trans('main.main_page'),
      'href' => route('web.welcome'),
      'pattern' => '*/welcome*',
    ],
    [
      'label' => trans('main.products'),
      'href' => route('category.products'),
      'pattern' => '*/products*',
    ],
    [
      'label' => app()->getLocale() === 'ru' ? 'Потолки' : (app()->getLocale() === 'tk' ? 'Potoloklar' : 'Ceilings'),
      'href' => route('web.potolok'),
      'pattern' => '*/potolok*',
    ],
    [
      'label' => app()->getLocale() === 'ru' ? 'Проекты' : (app()->getLocale() === 'tk' ? 'Taslamalar' : 'Projects'),
      'href' => route('web.projects'),
      'pattern' => '*/projects*',
    ],
    [
      'label' => app()->getLocale() === 'ru' ? 'BoardLine' : (app()->getLocale() === 'tk' ? 'BoardLine' : 'BoardLine'),
      'href' => route('web.boardline'),
      'pattern' => '*/boardline*',
    ],
    [
      'label' => trans('main.about_us'),
      'href' => route('about_us'),
      'pattern' => '*/about_us*',
    ],
    [
      'label' => trans('main.privacy'),
      'href' => route('web.privacy'),
      'pattern' => '*/privacy*',
    ],
    [
      'label' => trans('main.turkmen_gips'),
      'href' => route('turkmen.gips'),
      'pattern' => '*/turkmen-gips*',
    ],
    [
      'label' => trans('main.contact_us'),
      'href' => route('web.welcome') . '#contact',
      'pattern' => null,
      'variant' => 'cta',
    ],
  ];

  $supportedLocales = LaravelLocalization::getSupportedLocales();
  $currentLocale = LaravelLocalization::getCurrentLocale();
  $flagMap = [
    'ru' => asset('images/ru.svg'),
    'en' => asset('images/us.svg'),
    'tk' => asset('images/tm.svg'),
  ];
  $currentFlag = $flagMap[$currentLocale] ?? $flagMap['en'];
  $currentLanguage = Str::ucfirst($supportedLocales[$currentLocale]['native'] ?? strtoupper($currentLocale));
@endphp

@php
  $isHeroPage = request()->routeIs('web.home', 'web.welcome');
  $solidClass = $isHeroPage ? '' : ' sn-header--solid';
@endphp
<header class="sn-header{{ $solidClass }}">
  <nav class="navbar navbar-expand-xxl sn-nav">
    <div class="container-fluid sn-inner">

      {{-- Logo --}}
      <a class="navbar-brand sn-logo" href="{{ route('web.home') }}">
        <img src="{{ asset('images/akbulut-logo-blue.png') }}" alt="Ak Bulut">
      </a>

      {{-- Mobile toggle --}}
      <button class="navbar-toggler sn-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#snMenu" aria-controls="snMenu" aria-expanded="false"
              aria-label="Toggle navigation">
        <span></span><span></span><span></span>
      </button>

      {{-- Collapsible area --}}
      <div class="collapse navbar-collapse" id="snMenu">
        <div class="sn-collapse">

          {{-- Nav links --}}
          <div class="sn-links">
            @foreach($navLinks as $link)
              @php
                $isActive = $link['pattern'] ? request()->is($link['pattern']) : false;
                $variant  = $link['variant'] ?? 'default';
                $extraAttrs = $link['attrs'] ?? '';
              @endphp
              <a href="{{ $link['href'] }}"
                 class="sn-link sn-link--{{ $variant }}{{ $isActive ? ' sn-link--active' : '' }}"
                 {!! $extraAttrs !!}>
                {{ $link['label'] }}
                @if ($isActive && $variant === 'default')<span class="sn-active-dot"></span>@endif
              </a>
            @endforeach
          </div>

          <button type="button" class="sn-search-btn" id="snSearchToggle" aria-label="@lang('main.search')" title="@lang('main.search')">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          </button>

          {{-- Language picker --}}
          <details class="sn-lang">
            <summary>
              <span class="sn-lang-pill">
                <img src="{{ $currentFlag }}" alt="{{ $currentLanguage }}" width="24" height="17">
                <span class="sn-lang-name">{{ $currentLanguage }}</span>
                <svg class="sn-lang-caret" width="12" height="8" viewBox="0 0 12 8" fill="none">
                  <path d="M1 1l5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </span>
            </summary>
            <div class="sn-lang-panel">
              <p class="sn-lang-heading">@lang('main.select_language')</p>
              @foreach($supportedLocales as $localeCode => $properties)
                @php $panelFlag = $flagMap[$localeCode] ?? $flagMap['en']; @endphp
                <a rel="alternate" hreflang="{{ $localeCode }}"
                   href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                   class="sn-lang-option{{ $localeCode === $currentLocale ? ' sn-lang-option--active' : '' }}">
                  <span class="sn-lang-opt-left">
                    <img src="{{ $panelFlag }}" alt="{{ Str::ucfirst($properties['native']) }}" width="22" height="16">
                    <span>{{ Str::ucfirst($properties['native']) }}</span>
                  </span>
                  <span class="sn-lang-code">{{ strtoupper($localeCode) }}</span>
                </a>
              @endforeach
            </div>
          </details>

        </div>{{-- /.sn-collapse --}}
      </div>{{-- /.collapse.navbar-collapse --}}

    </div>
  </nav>
</header>

<script>
/* ── Transparent → solid on scroll ── */
(function () {
  var header = document.querySelector('.sn-header');
  if (!header) return;
  function onScroll() {
    if (window.scrollY > 10) {
      header.classList.add('is-scrolled');
    } else {
      header.classList.remove('is-scrolled');
    }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
})();
</script>

{{-- ── Search Overlay ── --}}
<div id="snSearchOverlay" class="sn-search-overlay" role="dialog" aria-modal="true" aria-label="@lang('main.search')">
  <div class="sn-search-box">
    <form action="{{ route('web.search') }}" method="GET" class="sn-search-form" id="snSearchForm">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#9aa3b2" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" class="sn-search-icon"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input
        id="snSearchInput"
        type="text"
        name="q"
        class="sn-search-input"
        placeholder="{{ app()->getLocale() === 'ru' ? 'Поиск товаров...' : (app()->getLocale() === 'tk' ? 'Önüm gözlegi...' : 'Search products...') }}"
        autocomplete="off"
        spellcheck="false"
      >
      <button type="button" id="snSearchClose" class="sn-search-close" aria-label="@lang('main.close')">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </form>
    <div id="snSearchResults" class="sn-search-results" aria-live="polite"></div>
  </div>
</div>

<style>
  /* Search button in navbar */
  .sn-search-btn {
    background: none;
    border: none;
    padding: 6px 8px;
    cursor: pointer;
    color: #4a5568;
    display: flex;
    align-items: center;
    border-radius: 8px;
    transition: background 0.18s, color 0.18s;
    flex-shrink: 0;
  }
  .sn-search-btn:hover { background: #f0f5ff; color: #0a529e; }

  /* Overlay */
  .sn-search-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(15,28,60,0.55);
    backdrop-filter: blur(4px);
    align-items: flex-start;
    justify-content: center;
    padding-top: 80px;
  }
  .sn-search-overlay.is-open { display: flex; }

  .sn-search-box {
    background: #fff;
    border-radius: 18px;
    width: 100%;
    max-width: 640px;
    margin: 0 16px;
    box-shadow: 0 24px 80px rgba(10,82,158,0.22);
    overflow: hidden;
  }

  .sn-search-form {
    display: flex;
    align-items: center;
    padding: 14px 18px;
    gap: 12px;
    border-bottom: 1px solid #f0f3fa;
  }
  .sn-search-icon { flex-shrink: 0; }
  .sn-search-input {
    flex: 1;
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
    font-size: 1.05rem;
    color: #1a2340 !important;
    background: #ffffff !important;
    min-width: 0;
    -webkit-text-fill-color: #1a2340 !important;
  }
  .sn-search-input::placeholder { color: #9aa3b2 !important; opacity: 1; }
  .sn-search-input:focus { color: #1a2340 !important; background: #ffffff !important; }
  .sn-search-close {
    background: none;
    border: none;
    padding: 4px;
    cursor: pointer;
    color: #9aa3b2;
    border-radius: 6px;
    display: flex;
    transition: background 0.15s, color 0.15s;
  }
  .sn-search-close:hover { background: #f0f5ff; color: #0a529e; }

  .sn-search-results {
    max-height: 420px;
    overflow-y: auto;
    padding: 8px 0;
  }
  .sn-search-results:empty { display: none; }

  /* Result items */
  .sn-sr-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 10px 18px;
    text-decoration: none;
    color: #1a2340;
    transition: background 0.15s;
  }
  .sn-sr-item:hover { background: #f4f8ff; color: #0a529e; }
  .sn-sr-item__thumb {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    object-fit: cover;
    background: #f0f5ff;
    flex-shrink: 0;
  }
  .sn-sr-item__name {
    font-size: 0.92rem;
    font-weight: 600;
    flex: 1;
    line-height: 1.35;
  }
  .sn-sr-item__arrow {
    color: #c0cadf;
    flex-shrink: 0;
  }
  .sn-sr-empty {
    text-align: center;
    padding: 28px 20px;
    color: #9aa3b2;
    font-size: 0.9rem;
  }
  .sn-sr-loading {
    text-align: center;
    padding: 20px;
    color: #9aa3b2;
    font-size: 0.88rem;
  }
  .sn-sr-footer {
    border-top: 1px solid #f0f3fa;
    padding: 12px 18px;
    text-align: center;
  }
  .sn-sr-footer a {
    font-size: 0.85rem;
    font-weight: 600;
    color: #0a529e;
    text-decoration: none;
  }
  .sn-sr-footer a:hover { text-decoration: underline; }
</style>

<script>
(function () {
  var overlay  = document.getElementById('snSearchOverlay');
  var input    = document.getElementById('snSearchInput');
  var results  = document.getElementById('snSearchResults');
  var toggle   = document.getElementById('snSearchToggle');
  var closeBtn = document.getElementById('snSearchClose');
  var apiBase  = '{{ route("web.search") }}';
  var searchUrl = '{{ route("web.search") }}';
  var labelLoading = '{{ app()->getLocale() === "ru" ? "Поиск..." : (app()->getLocale() === "tk" ? "Gözlenýär..." : "Searching...") }}';
  var labelEmpty   = '{{ app()->getLocale() === "ru" ? "Ничего не найдено" : (app()->getLocale() === "tk" ? "Netije tapylmady" : "No results found") }}';
  var labelAll     = '{{ app()->getLocale() === "ru" ? "Показать все результаты" : (app()->getLocale() === "tk" ? "Hemmesini görkez" : "Show all results") }}';
  var labelView    = '{{ app()->getLocale() === "ru" ? "Перейти" : (app()->getLocale() === "tk" ? "Geçmek" : "View") }}';
  var catUrl       = '{{ route("category.products") }}';

  var debounceTimer;

  function openSearch() {
    overlay.classList.add('is-open');
    document.body.style.overflow = 'hidden';
    setTimeout(function () { input.focus(); }, 60);
  }

  function closeSearch() {
    overlay.classList.remove('is-open');
    document.body.style.overflow = '';
    input.value = '';
    results.innerHTML = '';
  }

  if (toggle)   toggle.addEventListener('click', openSearch);
  if (closeBtn) closeBtn.addEventListener('click', closeSearch);

  overlay.addEventListener('click', function (e) {
    if (e.target === overlay) closeSearch();
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeSearch();
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
      e.preventDefault();
      openSearch();
    }
  });

  input.addEventListener('input', function () {
    clearTimeout(debounceTimer);
    var q = input.value.trim();
    if (q.length < 1) { results.innerHTML = ''; return; }

    results.innerHTML = '<div class="sn-sr-loading">' + labelLoading + '</div>';

    debounceTimer = setTimeout(function () {
      fetch(apiBase + '?q=' + encodeURIComponent(q) + '&format=json&lang={{ app()->getLocale() }}')
        .then(function (r) { return r.json(); })
        .then(function (json) {
          var items = json.data || [];
          if (!items.length) {
            results.innerHTML = '<div class="sn-sr-empty">' + labelEmpty + '</div>';
            return;
          }
          var html = '';
          items.slice(0, 8).forEach(function (p) {
            var thumb = (p.photos && p.photos.thumb) ? p.photos.thumb : '{{ asset("images/placeholder.webp") }}';
            var name  = p.name || '';
            var href  = catUrl + '?category_id=' + (p.category_id || '');
            html += '<a class="sn-sr-item" href="' + href + '">'
              + '<img class="sn-sr-item__thumb" src="' + thumb + '" alt="' + name.replace(/"/g,'') + '" loading="lazy">'
              + '<span class="sn-sr-item__name">' + name + '</span>'
              + '<svg class="sn-sr-item__arrow" xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>'
              + '</a>';
          });
          if (items.length > 8) {
            html += '<div class="sn-sr-footer"><a href="' + searchUrl + '?q=' + encodeURIComponent(q) + '">' + labelAll + ' (' + items.length + ')</a></div>';
          }
          results.innerHTML = html;
        })
        .catch(function () { results.innerHTML = ''; });
    }, 300);
  });

  // Submit form → go to search results page
  document.getElementById('snSearchForm').addEventListener('submit', function (e) {
    var q = input.value.trim();
    if (!q) e.preventDefault();
  });
})();
</script>
