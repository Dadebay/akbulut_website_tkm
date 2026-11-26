<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- SEO: Title --}}
    @hasSection('seo_title')
        <title>@yield('seo_title') | Akbulut</title>
    @else
        <title>Akbulut — ES Ak Bulut</title>
    @endif

    {{-- SEO: Description --}}
    @hasSection('seo_description')
        <meta name="description" content="@yield('seo_description')">
    @else
        <meta name="description" content="{{ trans('main.default_description') }}">
    @endif

    {{-- SEO: Keywords --}}
    @hasSection('seo_keywords')
        <meta name="keywords" content="@yield('seo_keywords')">
    @elseif(app()->getLocale() === 'ru')
        <meta name="keywords" content="Акбулют, Ак Булут, подвесные потолки, Туркменистан, виниловые потолки, lay-in, clip-in, строительные материалы, потолочные системы, гипсокартон, профиль, дюбель, подвесная система, монтаж потолка, отделочные материалы, потолочная плитка, металлический профиль, строительство, ремонт, отделка, интерьер, T-bar, Armstrong, Rockfon, Ecophon, потолочные панели, кассетный потолок, реечный потолок">
    @elseif(app()->getLocale() === 'en')
        <meta name="keywords" content="Akbulut, Ak Bulut, suspended ceiling, Turkmenistan, vinyl ceiling, lay-in, clip-in, construction materials, ceiling systems, gypsum board, ceiling profile, dowel, suspension system, ceiling installation, interior materials, ceiling tile, metal profile, construction, renovation, interior design, T-bar, Armstrong ceiling, ceiling panels, cassette ceiling, strip ceiling, building materials, drywall, plasterboard">
    @else
        <meta name="keywords" content="Akbulut, Ak Bulut, asma potolok, Türkmenistan, winil potolok, lay-in, clip-in, gurluşyk materiallary, potolok sistemleri, gipskarton, profil, dübel, asma ulgam, potolok gurnamak, bezeg materiallary, potolok plitasy, metal profil, gurluşyk, abatlaýyş, içerki dizaýn, potolok panelleri, kaset potolok, reýka potolok">
    @endif

    {{-- Canonical URL --}}
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Hreflang (çok dilli) --}}
    @php $rawPath = ltrim(preg_replace('#^(tk|ru|en)/#', '', request()->path()), '/'); @endphp
    <link rel="alternate" hreflang="tk" href="{{ url('tk/' . $rawPath) }}">
    <link rel="alternate" hreflang="ru" href="{{ url('ru/' . $rawPath) }}">
    <link rel="alternate" hreflang="en" href="{{ url('en/' . $rawPath) }}">
    <link rel="alternate" hreflang="x-default" href="{{ url('/') }}">

    {{-- Open Graph --}}
    <meta property="og:type"        content="@yield('og_type', 'website')">
    <meta property="og:site_name"   content="Akbulut — ES Ak Bulut">
    <meta property="og:title"       content="@yield('og_title', 'Akbulut — ES Ak Bulut')">
    <meta property="og:description" content="@yield('og_description', trans('main.default_description'))">
    <meta property="og:image"       content="@yield('og_image', asset('images/brand/logo-blue.webp'))">
    <meta property="og:image:width"  content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url"         content="{{ url()->current() }}">
    <meta property="og:locale"      content="{{ app()->getLocale() }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="@yield('og_title', 'Akbulut — ES Ak Bulut')">
    <meta name="twitter:description" content="@yield('og_description', 'ES Ak Bulut — Türkmenistanyň öňdebaryjy asma potolok önümçilik kärhanasy.')">
    <meta name="twitter:image"       content="@yield('og_image', asset('images/brand/logo-blue.webp'))">

    {{-- Google Search Console --}}
    <meta name="google-site-verification" content="fca6f0b571c8d1af">

    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> --}}
    {{-- <link rel="stylesheet" href="{{asset('css/app.css')}}" rel="stylesheet"> --}}
    <link href="{{asset('css/bootstrap.css')}}" rel="stylesheet">


    <link rel="stylesheet" href="{{asset('css/style.css')}}">

    <link rel="stylesheet" href="{{asset('dist/assets/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('dist/assets/owl.theme.default.min.css')}}">

    <link rel="icon" href="{{ asset('images/brand/favicon.png') }}?v=2" type="image/png" sizes="64x64">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/touch-icon.png') }}?v=2" sizes="180x180">

    {{-- Google Analytics 4 --}}
    @if(config('app.google_analytics_id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('app.google_analytics_id') }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ config('app.google_analytics_id') }}', {
            anonymize_ip: true,
            cookie_flags: 'SameSite=None;Secure'
        });
    </script>
    @endif


    <style>
        html { scrollbar-width: none; }
        body::-webkit-scrollbar { display: none; }

        .carousel-item{
            aspect-ratio: 16/7;
        }

        .static-banner-padding {
            width: 80% !important;
            height:80%;
            object-fit: contain !important;
            margin: 0 auto;
            display: block;
        }

    </style>

    @yield('css')


</head>
<body>
@include('inc.navbar_new')
@yield('content')

{{-- //@include('inc.constant_about') --}}

@include('inc.calculator')
@include('inc.chatbot')
</body>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": ["LocalBusiness", "Organization"],
  "name": "ES Ak Bulut",
  "alternateName": ["Akbulut", "Ak Bulut", "Акбулют"],
  "url": "https://akbulut.com.tm",
  "logo": {
    "@type": "ImageObject",
    "url": "{{ asset('images/brand/logo-blue.webp') }}",
    "width": 3505,
    "height": 2031
  },
  "image": "{{ asset('images/brand/logo-blue.webp') }}",
  "description": "ES Ak Bulut — Türkmenistanyň öňdebaryjy asma potolok (winil, lay-in, clip-in) önümçilik kärhanasy. Ведущий производитель подвесных потолочных систем в Туркменистане.",
  "foundingDate": "2014",
  "priceRange": "$$",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "2127 (G. Kuliyev) Street, 1/2, Nurly Gadam Building",
    "addressLocality": "Aşgabat",
    "addressCountry": "TM"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 37.946762,
    "longitude": 58.441262
  },
  "hasMap": "https://maps.app.goo.gl/FZgbxQoPjz5ViL2X7",
  "department": {
    "@type": "LocalBusiness",
    "name": "Ak Bulut Showroom",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "G. Kuliyev Street, 29",
      "addressLocality": "Aşgabat",
      "addressCountry": "TM"
    },
    "geo": {
      "@type": "GeoCoordinates",
      "latitude": 37.9563845,
      "longitude": 58.4241547
    },
    "hasMap": "https://www.google.com/maps/place/Ak+bulut+%22HJ%22/@37.9565135,58.4239424,448m/data=!3m1!1e3!4m6!3m5!1s0x3f6fffea54fa4265:0x9e8711703cd46699!8m2!3d37.9563845!4d58.4241547!16s%2Fg%2F11h0bhhg48?entry=ttu"
  },
  "telephone": ["+99312754244", "+99362140044"],
  "email": "info.akbulut.es@gmail.com",
  "sameAs": [
    "https://apps.apple.com/us/app/ak-bulut/id1639050009",
    "https://play.google.com/store/apps/details?id=com.gurbanov.akbulut"
  ],
  "knowsAbout": [
    "Suspended ceiling systems",
    "Vinyl ceiling panels",
    "Lay-in ceiling",
    "Clip-in ceiling",
    "T-bar profiles",
    "Construction materials",
    "Gypsum board",
    "Acoustic ceiling"
  ]
}
</script>

@yield('jsonld')

<script src="{{ asset('js/app.js')}}"></script>
<script src="{{ asset('js/bootstrap.bundle.js')}}"></script>
<script src="{{ asset('js/jquery.js')}}"></script>
<script src="{{ asset('js/owl.carousel.min.js')}}"></script>

<script>

    // (Bootstrap carousel replaced by custom hero slider — no .carousel() init needed)

</script>

@yield('js')

<script>
    $(document).ready(function () {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('.owl-carousel').owlCarousel({
            loop: true,
            margin: 10,
            // navText: [<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"/></svg>, <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right"><polyline points="9 18 15 12 9 6"/></svg>],
            responsive: {
                0: {
                    items: 1.5
                },
                600: {
                    items: 2.2
                },
                1000: {
                    items: 4
                }
            }
        })


        // ── Modal open/close ──────────────────────────────────────
        function openCalcModal() {
            var overlay = document.getElementById('calcModalOverlay');
            if (!overlay) {
                // On pages where calculator is not included, redirect to welcome#calculator
                window.location.href = '{{ route("web.welcome") }}#calculator';
                return;
            }
            overlay.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }

        function closeCalcModal() {
            var overlay = document.getElementById('calcModalOverlay');
            if (overlay) {
                overlay.classList.remove('is-open');
                document.body.style.overflow = '';
                // Reset inputs and results
                $('.ini, .uzynlygy').val('').css({'border-color':'', 'box-shadow':''});
                $('#calcResults').html(`<div class="calc-empty">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="12" y2="14"/></svg>
                    <p>{{ trans('main.calc_empty') }}</p>
                </div>`);
                $('#calcDivider').hide();
                // Scroll modal back to top
                var modal = document.getElementById('calcModal');
                if (modal) modal.scrollTop = 0;
            }
        }

        // Navbar calculator button (present on every page via navbar)
        $(document).on('click', '[data-calc-trigger]', function(e) {
            e.preventDefault();
            openCalcModal();
        });

        // Hash-based open (clicking #calculator anchor link)
        if (window.location.hash === '#calculator') {
            $(document).ready(function() { openCalcModal(); });
        }

        // Close button
        $(document).on('click', '#calcModalClose', function() { closeCalcModal(); });

        // Overlay click closes modal
        $(document).on('click', '#calcModalOverlay', function(e) {
            if (e.target === this) closeCalcModal();
        });

        // ESC key
        $(document).on('keyup', function(e) {
            if (e.key === 'Escape') closeCalcModal();
        });

        // ── Calculate button ──────────────────────────────────────
        function showCalcResults(html) {
            $('#calcResults').html(html);
            $('#calcResults').append('<p class="calc-estimate-note">{{ trans('main.calc_estimate') }}</p>');
            $('#calcDivider').show();
            // Smooth scroll inside modal
            var modal = document.getElementById('calcModal');
            if (modal) {
                setTimeout(function() {
                    modal.scrollTo({ top: modal.scrollHeight, behavior: 'smooth' });
                }, 50);
            }
        }

        $('.calculate_btn').on('click', function (params) {

            params.preventDefault();

            var width = Number($('.ini').val());
            var length = Number($('.uzynlygy').val());
            var widthValid = Number.isFinite(width) && width >= 0.1;
            var lengthValid = Number.isFinite(length) && length >= 0.1;

            if (!widthValid || !lengthValid || !Number.isFinite(width * length)) {
                if (!widthValid) $('.ini').css({'border-color':'#e53e3e','box-shadow':'0 0 0 4px rgba(229,62,62,0.12)'});
                if (!lengthValid) $('.uzynlygy').css({'border-color':'#e53e3e','box-shadow':'0 0 0 4px rgba(229,62,62,0.12)'});
                $('#calcResults').html('<div class="calc-empty"><p>{{ trans('main.calc_invalid') }}</p></div>');
                $('#calcDivider').hide();
                return;
            }
            $('.ini, .uzynlygy').css({'border-color':'', 'box-shadow':''});

            var area = length * width;
            var select_potolok = $('.select_potolok').val();
            var panelName = $('.select_potolok option:selected').text();

            if(select_potolok == 'winil6060' || select_potolok == 'lay-in-6060'){
                renderLayIn6060OrWinil6060(area, panelName);
            } else if(select_potolok == 'clip-in-3030' || select_potolok == 'clip-in-6060') {
                renderKlipIn(area, panelName, select_potolok == 'clip-in-3030' ? 0.09 : 0.36);
            } else if(select_potolok == 'winil60120') {
                renderWinil60120(area);
            }

        })





        function renderLayIn6060OrWinil6060(sum, panelName)
        {
            var html = `<div class="calc-area-badge"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/></svg> ${sum.toFixed(2)} m²</div>
            <div class="calc-results-heading">{{trans('main.calc')}}</div>
            <div class="calc-result-row"><img src="{{asset('images/products/vinyl-panel.webp')}}" class="calc-result-thumb"><span class="calc-result-name">${panelName}</span><span class="calc-result-qty">${Math.ceil(sum / 0.36)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/t15-24-main-runner-3600.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.main-runner')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.22)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/t15-24-edge.webp')}}" class="calc-result-thumb"><span class="calc-result-name">T15/24 {{trans('products.kenar')}} 1200 mm</span><span class="calc-result-qty">${Math.ceil(sum * 1.25)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/t15-24-edge.webp')}}" class="calc-result-thumb"><span class="calc-result-name">T15/24 {{trans('products.kenar')}} 600 mm</span><span class="calc-result-qty">${Math.ceil(sum * 1.25)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/l-profile.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.le-profil')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.22)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/gosha_yay.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.gosha')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/metal-dowel.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.metal_dubel')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/hanger-wire.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.asgy_sim')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>`;
            showCalcResults(html);
        }

        function renderKlipIn(sum, panelName, tileArea)
        {
            var html = `<div class="calc-area-badge"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/></svg> ${sum.toFixed(2)} m²</div>
            <div class="calc-results-heading">{{trans('main.calc')}}</div>
            <div class="calc-result-row"><img src="{{asset('images/products/clip-in-panel.webp')}}" class="calc-result-thumb"><span class="calc-result-name">${panelName}</span><span class="calc-result-qty">${Math.ceil(sum / tileArea)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/omega-profile.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.omega')}}</span><span class="calc-result-qty">${Math.ceil(sum * 1)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/c-profile.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.kenar')}}</span><span class="calc-result-qty">${Math.ceil(sum * 1)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/clip-in-connector.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.clip-in-connection-piece')}}</span><span class="calc-result-qty">${Math.ceil(sum * 1)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/l-profile.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.le-profil')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.22)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/clip-in-spring-clip.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.clip-in-clips')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.22)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/clip-in-hanger.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.clip-in-asgy-masa')}}</span><span class="calc-result-qty">${Math.ceil(sum * 1)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/basys-takoz.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.basys-takoz')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/metal-dowel.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.metal_dubel')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/hanger-wire.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.asgy_sim')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>`;
            showCalcResults(html);
        }


        function renderWinil60120(sum)
        {
            var html = `<div class="calc-area-badge"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/></svg> ${sum.toFixed(2)} m²</div>
            <div class="calc-results-heading">{{trans('main.calc')}}</div>
            <div class="calc-result-row"><img src="{{asset('images/products/vinyl-panel.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('main.vinil')}} 60x120</span><span class="calc-result-qty">${Math.ceil(sum / 0.72)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/t15-24-main-runner-3600.webp')}}" class="calc-result-thumb"><span class="calc-result-name">T15/24 {{trans('products.main-runner')}} 3600 mm</span><span class="calc-result-qty">${Math.ceil(sum * 0.22)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/t15-24-edge.webp')}}" class="calc-result-thumb"><span class="calc-result-name">T15/24 {{trans('products.kenar')}} 1200 mm</span><span class="calc-result-qty">${Math.ceil(sum * 1.25)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/t15-24-edge.webp')}}" class="calc-result-thumb"><span class="calc-result-name">T15/24 {{trans('products.kenar')}} 600 mm</span><span class="calc-result-qty">${Math.ceil(sum * 1.25)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/l-profile.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.le-profil')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.22)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/gosha_yay.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.gosha')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/metal-dowel.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.metal_dubel')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/products/hanger-wire.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.asgy_sim')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>`;
            showCalcResults(html);
        }




    });

</script>



</html>
