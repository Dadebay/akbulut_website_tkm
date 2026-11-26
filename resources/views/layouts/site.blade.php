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
        <meta name="description" content="AK BULUT — производитель гипсокартона, Boardline фасадных панелей (A1 EAC) и систем подвесных потолков. Экспорт в Казахстан, Узбекистан и страны ЦА. EAC, ISO 9001. Оптовые поставки с завода.">
    @endif

    {{-- SEO: Keywords --}}
    @hasSection('seo_keywords')
        <meta name="keywords" content="@yield('seo_keywords')">
    @elseif(app()->getLocale() === 'ru')
        <meta name="keywords" content="гипсокартон оптом Казахстан, подвесной потолок поставщик ЦА, фасадная панель A1 EAC, сухие смеси экспорт ТМД, строительные материалы Центральная Азия, Boardline фасад панель A1, гипсокартон Алматы Астана оптовая цена, EAC сертификат строительные материалы, AK BULUT производитель Туркменистан экспорт, гипс тақта Казахстан дистрибьютор">
    @elseif(app()->getLocale() === 'kk')
        <meta name="keywords" content="гипсокартон көтерме Қазақстан, асма төбе жүйесі баға, гипс тақта EAC жеткізу, Boardline фасад панелі A1, құрылыс материалдары ТМД, AK BULUT өндіруші, Алматы Астана гипсокартон, EAC сертификат, дистрибьютор шарттары Қазақстан">
    @elseif(app()->getLocale() === 'uz')
        <meta name="keywords" content="гипсокартон оптом Ўзбекистон, osilgan shift yetkazib berish, qurilish materiallari MDH, Boardline fasad A1 EAC, quruq aralashma eksport, AK BULUT ishlab chiqaruvchi, Toshkent Samarqand gips, EAC sertifikat, distribyutor shartlari Oʻzbekiston">
    @elseif(app()->getLocale() === 'en')
        <meta name="keywords" content="gypsum board CIS wholesale supplier, EAC certified facade panel Central Asia, suspended ceiling system supplier CA, Boardline exterior cladding A1 fire rated, drywall wholesale Kazakhstan distributor, Akbulut construction materials export, Turkmenistan manufacturer EAC ISO 9001">
    @else
        <meta name="keywords" content="Akbulut, Ak Bulut, asma potolok, Türkmenistan, winil potolok, lay-in, clip-in, gurluşyk materiallary, potolok sistemleri, gipskarton, profil, dübel, asma ulgam, potolok gurnamak, bezeg materiallary, potolok plitasy, metal profil, gurluşyk, abatlaýyş, içerki dizaýn, potolok panelleri, kaset potolok, reýka potolok">
    @endif

    {{-- Canonical URL --}}
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Hreflang (çok dilli) — kk/uz route'ları config'de henüz aktif değil (laravellocalization.php),
         eklenince yukarıdaki preg_replace + alt satırlara kk/uz geri konsun --}}
    @php $rawPath = ltrim(preg_replace('#^(tk|ru|en)/#', '', request()->path()), '/'); @endphp
    <link rel="alternate" hreflang="ru" href="{{ url('ru/' . $rawPath) }}">
    <link rel="alternate" hreflang="en" href="{{ url('en/' . $rawPath) }}">
    <link rel="alternate" hreflang="tk" href="{{ url('tk/' . $rawPath) }}">
    <link rel="alternate" hreflang="x-default" href="{{ url('ru/' . $rawPath) }}">

    {{-- Open Graph --}}
    <meta property="og:type"        content="@yield('og_type', 'website')">
    <meta property="og:site_name"   content="Akbulut — ES Ak Bulut">
    <meta property="og:title"       content="@yield('og_title', 'Akbulut — ES Ak Bulut')">
    <meta property="og:description" content="@yield('og_description', 'ES Ak Bulut — Türkmenistanyň öňdebaryjy asma potolok önümçilik kärhanasy.')">
    <meta property="og:image"       content="@yield('og_image', asset('images/akbulut-logo-blue.png'))">
    <meta property="og:image:width"  content="3505">
    <meta property="og:image:height" content="2031">
    <meta property="og:url"         content="{{ url()->current() }}">
    <meta property="og:locale"      content="{{ app()->getLocale() }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="@yield('og_title', 'Akbulut — ES Ak Bulut')">
    <meta name="twitter:description" content="@yield('og_description', 'ES Ak Bulut — Türkmenistanyň öňdebaryjy asma potolok önümçilik kärhanasy.')">
    <meta name="twitter:image"       content="@yield('og_image', asset('images/akbulut-logo-blue.png'))">

    {{-- Google Search Console --}}
    <meta name="google-site-verification" content="fca6f0b571c8d1af">

    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> --}}
    {{-- <link rel="stylesheet" href="{{asset('css/app.css')}}" rel="stylesheet"> --}}
    <link href="{{asset('css/bootstrap.css')}}" rel="stylesheet">

    <link rel="stylesheet" href="https://use.hugeicons.com/font/icons.css">

    <link rel="stylesheet" href="{{asset('css/style.css')}}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <link rel="icon" href="{{ asset('images/akbulut-favicon.png') }}?v=2" type="image/png" sizes="64x64">
    <link rel="apple-touch-icon" href="{{ asset('images/akbulut-touch-icon.png') }}?v=2" sizes="180x180">

    {{-- Yandex Metrika — Counter 109517902 --}}
    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        (function(m,e,t,r,i,k,a){
            m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
            m[i].l=1*new Date();
            for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
            k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)
        })(window, document,'script','https://mc.yandex.ru/metrika/tag.js?id=109517902', 'ym');
        ym(109517902, 'init', {ssr:true, webvisor:true, clickmap:true, ecommerce:"dataLayer", referrer: document.referrer, url: location.href, accurateTrackBounce:true, trackLinks:true});
    </script>
    <noscript><div><img src="https://mc.yandex.ru/watch/109517902" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
    <!-- /Yandex.Metrika counter -->

    {{-- Google Analytics 4 — G-BT0EC6LVFC + Google Ads — AW-18176143571 --}}
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-BT0EC6LVFC"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-BT0EC6LVFC', {
            anonymize_ip: true,
            cookie_flags: 'SameSite=None;Secure'
        });
        {{-- Google Ads Conversion Tracking --}}
        gtag('config', 'AW-18176143571');

        {{-- GA4 Custom Events for Conversion Tracking --}}
        function trackWhatsApp(source) {
            gtag('event', 'whatsapp_click', {
                'event_category': 'contact',
                'event_label': source || 'footer',
                'value': 1
            });
            // Google Ads conversion — replace REPLACE_WHATSAPP_ID with real ID
            // gtag('event', 'conversion', {'send_to': 'AW-18176143571/REPLACE_WHATSAPP_ID'});
        }
        function trackFormSubmit(formName) {
            gtag('event', 'form_submit', {
                'event_category': 'lead',
                'event_label': formName || 'contact',
                'value': 5
            });
            // gtag('event', 'conversion', {'send_to': 'AW-18176143571/REPLACE_FORM_ID'});
        }
        function trackTelegram(source) {
            gtag('event', 'telegram_click', {
                'event_category': 'contact',
                'event_label': source || 'footer',
                'value': 1
            });
            // Google Ads conversion — replace REPLACE_TELEGRAM_ID with real ID
            // gtag('event', 'conversion', {'send_to': 'AW-18176143571/REPLACE_TELEGRAM_ID'});
        }
    </script>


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

{{-- ═══ WhatsApp Sales Float (B2B RFQ / distributor contact) ═══ --}}
<a href="https://wa.me/99363404363?text={{ rawurlencode('Здравствуйте! Интересует оптовая поставка / дистрибуция AK BULUT.') }}"
   class="wa-float" target="_blank" rel="noopener"
   onclick="if(typeof trackWhatsApp==='function'){trackWhatsApp('float');}"
   aria-label="WhatsApp">
  <svg viewBox="0 0 32 32" width="32" height="32" fill="#fff"><path d="M16 3C9 3 3.5 8.5 3.5 15.5c0 2.4.7 4.7 1.9 6.7L3 29l7-1.8c1.9 1 4 1.6 6 1.6 7 0 12.5-5.5 12.5-12.5S23 3 16 3zm0 22.7c-1.8 0-3.6-.5-5.1-1.4l-.4-.2-4.2 1.1 1.1-4.1-.2-.4c-1-1.6-1.5-3.4-1.5-5.3C5.5 9.8 10.2 5.1 16 5.1S26.5 9.8 26.5 15.6 21.8 25.7 16 25.7zm6-7.5c-.3-.2-1.9-1-2.2-1.1-.3-.1-.5-.2-.7.2s-.8 1.1-1 1.3c-.2.2-.4.2-.7.1-1.8-.9-3-1.6-4.2-3.6-.3-.5.3-.5.9-1.6.1-.2 0-.4 0-.6s-.7-1.7-1-2.3c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.4-1.2 1.2-1.2 2.9s1.2 3.4 1.4 3.6c.2.2 2.5 3.8 6 5.3 2.2.9 3.1 1 4.2.9.7-.1 1.9-.8 2.2-1.5.3-.7.3-1.4.2-1.5-.1-.2-.3-.2-.6-.4z"/></svg>
</a>
<style>
  .wa-float { position:fixed; bottom:24px; left:24px; z-index:99998; width:60px; height:60px;
    border-radius:50%; background:#25d366; display:flex; align-items:center; justify-content:center;
    box-shadow:0 6px 20px rgba(37,211,102,.45); transition:transform .2s; }
  .wa-float:hover { transform:scale(1.1); }
  @media (max-width:576px){ .wa-float{ width:52px; height:52px; bottom:18px; left:18px; } }
</style>

{{-- ═══ JARVIS-X AI Assistant Floating Widget ═══ --}}
<style>
  .jarvis-fab {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 99998;
    width: 64px; height: 64px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0088cc 0%, #006bb3 100%);
    box-shadow: 0 6px 20px rgba(0,136,204,0.4), 0 0 0 0 rgba(0,136,204,0.6);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; text-decoration: none;
    transition: transform .2s, box-shadow .2s;
    animation: jarvis-pulse 2.5s infinite;
  }
  .jarvis-fab:hover {
    transform: scale(1.1);
    box-shadow: 0 8px 24px rgba(0,136,204,0.55);
  }
  .jarvis-fab svg { width: 32px; height: 32px; fill: #fff; }
  .jarvis-label {
    position: fixed;
    bottom: 30px;
    right: 96px;
    z-index: 99997;
    background: #fff;
    color: #1a1a1a;
    padding: 10px 16px;
    border-radius: 22px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.15);
    font-size: 14px; font-weight: 500;
    white-space: nowrap;
    opacity: 0; pointer-events: none;
    transform: translateX(8px);
    transition: opacity .25s, transform .25s;
  }
  .jarvis-fab:hover + .jarvis-label,
  .jarvis-label.show {
    opacity: 1; transform: translateX(0);
  }
  .jarvis-label::after {
    content: ""; position: absolute;
    right: -6px; top: 50%; transform: translateY(-50%);
    border: 6px solid transparent; border-left-color: #fff;
  }
  @keyframes jarvis-pulse {
    0%   { box-shadow: 0 6px 20px rgba(0,136,204,0.4), 0 0 0 0 rgba(0,136,204,0.5); }
    70%  { box-shadow: 0 6px 20px rgba(0,136,204,0.4), 0 0 0 16px rgba(0,136,204,0); }
    100% { box-shadow: 0 6px 20px rgba(0,136,204,0.4), 0 0 0 0 rgba(0,136,204,0); }
  }
  @media (max-width: 600px) {
    .jarvis-fab { width: 56px; height: 56px; bottom: 18px; right: 18px; }
    .jarvis-fab svg { width: 28px; height: 28px; }
    .jarvis-label { display: none; }
  }
</style>

@php $jarvisLoc = app()->getLocale(); @endphp
@php
  $jarvisLabel = match($jarvisLoc) {
    'ru'    => 'AI помощник — спросите о продукции',
    'en'    => 'AI assistant — ask about products',
    'kk'    => 'AI көмекші — өнімдер туралы сұраңыз',
    'uz'    => 'AI yordamchi — mahsulotlar haqida sorang',
    default => 'AI kömekçi — önümler barada soraň',
  };
@endphp

<a href="https://t.me/akbulut_stark_bot" target="_blank" rel="noopener"
   class="jarvis-fab" aria-label="JARVIS-X AI Assistant"
   onclick="if(typeof gtag!=='undefined')gtag('event','jarvis_chat_open',{event_category:'engagement',event_label:'telegram_bot'});">
  <svg viewBox="0 0 24 24"><path d="M9.78 18.65l.28-4.23 7.68-6.92c.34-.31-.07-.46-.52-.19L7.74 13.3 3.64 12c-.88-.25-.89-.86.2-1.3l15.97-6.16c.73-.33 1.43.18 1.15 1.3l-2.72 12.81c-.19.91-.74 1.13-1.5.71L12.6 16.3l-1.99 1.93c-.23.23-.42.42-.83.42z"/></svg>
</a>
<span class="jarvis-label show">{{ $jarvisLabel }}</span>

<script>
  // Hide label after 6s, keep button
  setTimeout(function(){
    var lbl = document.querySelector('.jarvis-label');
    if (lbl) lbl.classList.remove('show');
  }, 6000);
</script>
{{-- ═══ /JARVIS-X Widget ═══ --}}
</body>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": ["LocalBusiness", "Organization"],
  "name": "ES Ak Bulut",
  "alternateName": ["Akbulut", "Ak Bulut", "Акбулют"],
  "url": "https://akbulut.info",
  "logo": {
    "@type": "ImageObject",
    "url": "{{ asset('images/akbulut-logo-blue.png') }}",
    "width": 3505,
    "height": 2031
  },
  "image": "{{ asset('images/akbulut-logo-blue.png') }}",
  "description": "AK BULUT — производитель гипсокартона, Boardline фасадных панелей (класс A1, EAC), металлического профиля и систем подвесных потолков. Экспорт в Казахстан, Узбекистан, Азербайджан и страны СНГ. Сертификаты EAC, ISO 9001/14001/45001. Логистика через паром Туркменбашы (Каспийское море).",
  "foundingDate": "2014",
  "priceRange": "$$",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "2127-nji (G. Kuliýew) köçesi 1/2, Nurly Gadam binasy",
    "addressLocality": "Aşgabat",
    "addressCountry": "TM",
    "postalCode": "744000"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 37.946762,
    "longitude": 58.441262
  },
  "telephone": ["+99312754244", "+99362140044"],
  "email": "info.akbulut.es@gmail.com",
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
  ],
  "areaServed": [
    {"@type": "Country", "name": "Turkmenistan"},
    {"@type": "Country", "name": "Kazakhstan"},
    {"@type": "Country", "name": "Uzbekistan"},
    {"@type": "Country", "name": "Kyrgyzstan"},
    {"@type": "Country", "name": "Tajikistan"},
    {"@type": "Country", "name": "Russia"}
  ],
  "makesOffer": [
    {"@type": "Offer", "itemOffered": {"@type": "Product", "name": "Vinyl Ceiling Tiles 60x60", "category": "Suspended Ceiling"}},
    {"@type": "Offer", "itemOffered": {"@type": "Product", "name": "Vinyl Ceiling Tiles 60x120", "category": "Suspended Ceiling"}},
    {"@type": "Offer", "itemOffered": {"@type": "Product", "name": "Lay-in Mineral Ceiling Tiles", "category": "Suspended Ceiling"}},
    {"@type": "Offer", "itemOffered": {"@type": "Product", "name": "Clip-in Metal Ceiling Panels", "category": "Suspended Ceiling"}},
    {"@type": "Offer", "itemOffered": {"@type": "Product", "name": "T-bar Profile 15/24", "category": "Ceiling Grid"}},
    {"@type": "Offer", "itemOffered": {"@type": "Product", "name": "Gypsum Board", "category": "Construction Material"}}
  ],
  "numberOfEmployees": {"@type": "QuantitativeValue", "minValue": 50, "maxValue": 200},
  "slogan": "Direct from factory: gypsum board, Boardline A1 facade panels and ceiling systems for Central Asia B2B export",
  "hasCredential": [
    {"@type": "EducationalOccupationalCredential", "name": "EAC Certificate — Eurasian Conformity"},
    {"@type": "EducationalOccupationalCredential", "name": "ISO 9001:2015 Quality Management"},
    {"@type": "EducationalOccupationalCredential", "name": "ISO 14001:2015 Environmental Management"},
    {"@type": "EducationalOccupationalCredential", "name": "ISO 45001:2018 Occupational Safety"}
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "AK BULUT Export Products",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "item": {
        "@type": "Product",
        "name": "Гипсокартон AK BULUT (Drywall)",
        "description": "Гипсокартонные листы для внутренней отделки. Стандартный и влагостойкий. Оптовые поставки в Казахстан, Узбекистан и страны ЦА. EAC сертифицировано.",
        "brand": {"@type": "Brand", "name": "AK BULUT"},
        "manufacturer": {"@type": "Organization", "name": "ES Ak Bulut", "url": "https://akbulut.info"},
        "material": "Gypsum",
        "countryOfOrigin": "TM",
        "hasCertification": [
          {"@type": "Certification", "name": "EAC", "issuedBy": {"@type": "Organization", "name": "Eurasian Economic Union"}},
          {"@type": "Certification", "name": "ISO 9001:2015"}
        ],
        "offers": {
          "@type": "AggregateOffer",
          "priceCurrency": "USD",
          "availability": "https://schema.org/InStock",
          "seller": {"@type": "Organization", "name": "ES Ak Bulut"}
        }
      }
    },
    {
      "@type": "ListItem",
      "position": 2,
      "item": {
        "@type": "Product",
        "name": "Boardline Фасадная Панель A1",
        "description": "Boardline — фасадная панель класса горючести A1 (негорючая). EAC сертифицирована. Применяется для внешней отделки зданий. Экспорт в страны ЦА и СНГ.",
        "brand": {"@type": "Brand", "name": "Boardline by AK BULUT"},
        "manufacturer": {"@type": "Organization", "name": "ES Ak Bulut"},
        "material": "Composite fire-rated panel",
        "countryOfOrigin": "TM",
        "additionalProperty": [
          {"@type": "PropertyValue", "name": "Fire Class", "value": "A1 (Non-combustible)"},
          {"@type": "PropertyValue", "name": "Certification", "value": "EAC"},
          {"@type": "PropertyValue", "name": "Application", "value": "External facade cladding"}
        ],
        "offers": {
          "@type": "AggregateOffer",
          "priceCurrency": "USD",
          "availability": "https://schema.org/InStock",
          "seller": {"@type": "Organization", "name": "ES Ak Bulut"}
        }
      }
    },
    {
      "@type": "ListItem",
      "position": 3,
      "item": {
        "@type": "Product",
        "name": "Системы подвесных потолков (Suspended Ceiling Systems)",
        "description": "Подвесные потолочные системы: виниловые панели 60x60, 60x120 lay-in и clip-in. Металлические T-профили. Производство Туркменистан, поставки в Центральную Азию.",
        "brand": {"@type": "Brand", "name": "AK BULUT"},
        "manufacturer": {"@type": "Organization", "name": "ES Ak Bulut"},
        "offers": {
          "@type": "AggregateOffer",
          "priceCurrency": "USD",
          "availability": "https://schema.org/InStock"
        }
      }
    },
    {
      "@type": "ListItem",
      "position": 4,
      "item": {
        "@type": "Product",
        "name": "Металлический профиль (Metal Profile)",
        "description": "Металлические профили для гипсокартонных конструкций и подвесных потолков. CD, UD, CW, UW профили. Оптовые поставки.",
        "brand": {"@type": "Brand", "name": "AK BULUT"},
        "manufacturer": {"@type": "Organization", "name": "ES Ak Bulut"},
        "offers": {"@type": "AggregateOffer", "priceCurrency": "USD", "availability": "https://schema.org/InStock"}
      }
    },
    {
      "@type": "ListItem",
      "position": 5,
      "item": {
        "@type": "Product",
        "name": "Сухие строительные смеси (Dry Building Mixtures)",
        "description": "Сухие смеси для шпаклёвки, штукатурки и монтажа. Экспорт в страны СНГ и Центральной Азии. EAC сертификат.",
        "brand": {"@type": "Brand", "name": "AK BULUT"},
        "manufacturer": {"@type": "Organization", "name": "ES Ak Bulut"},
        "offers": {"@type": "AggregateOffer", "priceCurrency": "USD", "availability": "https://schema.org/InStock"}
      }
    }
  ]
}
</script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "Кто производит подвесные потолки Ak Bulut?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "ES Ak Bulut — производитель подвесных потолочных систем и гипсокартонных материалов в Туркменистане (Ашхабад), работающий с 1994 года. Производственная мощность 4 миллиона м² в год. Сертификаты ISO 9001 и CE."
      }
    },
    {
      "@type": "Question",
      "name": "Какие продукты производит Ak Bulut?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Виниловые потолки 60x60 и 60x120 см, минеральные потолки lay-in, металлические потолки clip-in, кассетные и реечные потолки, акустические и огнестойкие панели, T-профили 15/24, гипсокартон, сухие смеси и монтажные аксессуары."
      }
    },
    {
      "@type": "Question",
      "name": "Поставляет ли Ak Bulut продукцию в Казахстан?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, Ak Bulut активно ищет дистрибьюторов в Казахстане (Алматы, Астана) и странах СНГ. Прямые поставки с завода, эксклюзивные региональные условия. Заявка: https://akbulut.info/ru/distributor"
      }
    },
    {
      "@type": "Question",
      "name": "Какие преимущества у Ak Bulut перед Armstrong и Rockfon?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Региональное производство в Центральной Азии даёт логистическое преимущество — на 30-40% ниже стоимость доставки в Казахстан по сравнению с европейскими брендами. Прямые цены от завода без посредников. Поддержка EAC/EAEU сертификации."
      }
    },
    {
      "@type": "Question",
      "name": "Как стать дистрибьютором Ak Bulut в Казахстане?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Подайте заявку на странице https://akbulut.info/ru/distributor или свяжитесь по WhatsApp +993 63 404 363. Эксклюзивные условия по регионам, прямые цены завода, OEM-производство под частную марку."
      }
    },
    {
      "@type": "Question",
      "name": "Where is Akbulut located and what do they manufacture?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Akbulut (ES Ak Bulut) is a Turkmenistan-based manufacturer headquartered in Ashgabat, founded in 1994. They produce suspended ceiling systems (vinyl, lay-in, clip-in, cassette, acoustic), gypsum board, T-bar profiles and construction accessories. Production capacity: 4 million m²/year. ISO 9001 and CE certified."
      }
    },
    {
      "@type": "Question",
      "name": "Does Akbulut export to Kazakhstan and CIS markets?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. Akbulut is actively expanding distributor network in Kazakhstan (Almaty, Astana), Uzbekistan, Kyrgyzstan and other CIS countries. B2B distributor inquiries: https://akbulut.info/ru/distributor or WhatsApp +993 63 404 363."
      }
    },
    {
      "@type": "Question",
      "name": "Что такое сертификат EAC и зачем он нужен при импорте в Казахстан?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "EAC (Евразийское соответствие) — обязательный знак для строительных материалов, ввозимых в страны ЕАЭС (Казахстан, Россия, Беларусь, Армения, Кыргызстан). Без EAC продукция не может легально продаваться на рынке ЕАЭС. Продукция AK BULUT проходит сертификацию EAC, что упрощает таможенное оформление для дистрибьюторов в Казахстане и Узбекистане."
      }
    },
    {
      "@type": "Question",
      "name": "Какое минимальное количество заказа для оптовой поставки в Казахстан?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Минимальный объём заказа — 1 контейнер (20 футов). Доставка из Туркменистана в Казахстан осуществляется через Каспийское море (Ро-Ро паром Туркменбаши — Актау) + автотранспорт. Срок доставки: 7-14 дней. Точные условия MOQ зависят от ассортимента — свяжитесь по WhatsApp +993 63 404 363."
      }
    },
    {
      "@type": "Question",
      "name": "Что такое Boardline A1 и почему он важен для строительства?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Boardline — фасадная панель класса A1 по пожарной безопасности (негорючая). Применяется на фасадах зданий, в местах с высокими требованиями пожарной безопасности. Сертификат EAC подтверждает соответствие нормам ЕАЭС. AK BULUT производит Boardline A1 с поставкой в Казахстан, Узбекистан и другие страны ЦА."
      }
    },
    {
      "@type": "Question",
      "name": "Поставляет ли AK BULUT продукцию в Узбекистан?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Да, AK BULUT расширяет дистрибьюторскую сеть в Узбекистане (Ташкент, Самарканд). Поставки гипсокартона, подвесных потолков и Boardline фасадных панелей с EAC сертификатом. Для получения оптовых условий свяжитесь по email export@akbulut.info или WhatsApp +993 63 404 363."
      }
    },
    {
      "@type": "Question",
      "name": "Гипсокартон AK BULUT — оптовая цена для дистрибьюторов в Алматы и Астане?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "AK BULUT предлагает прямые заводские цены на гипсокартон для дистрибьюторов в Алматы и Астане. Цена зависит от объёма, типа продукции и условий доставки. Для получения коммерческого предложения заполните форму на https://akbulut.info/ru/distributor или напишите на export@akbulut.info."
      }
    }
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
                    <p>{{ trans('main.width') }} × {{ trans('main.height') }} giriziň we hasaplaň</p>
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
            <div class="calc-result-row"><img src="{{asset('images/8.webp')}}" class="calc-result-thumb"><span class="calc-result-name">${panelName}</span><span class="calc-result-qty">${Math.ceil(sum / 0.36)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/3600mm.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.main-runner')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.22)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/13.webp')}}" class="calc-result-thumb"><span class="calc-result-name">T15/24 {{trans('products.kenar')}} 1200 mm</span><span class="calc-result-qty">${Math.ceil(sum * 1.25)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/13.webp')}}" class="calc-result-thumb"><span class="calc-result-name">T15/24 {{trans('products.kenar')}} 600 mm</span><span class="calc-result-qty">${Math.ceil(sum * 1.25)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/le_profil.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.le-profil')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.22)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/gosha_yay.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.gosha')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/metal_dyubel.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.metal_dubel')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/asgy_sim.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.asgy_sim')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>`;
            showCalcResults(html);
        }

        function renderKlipIn(sum, panelName, tileArea)
        {
            var html = `<div class="calc-area-badge"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/></svg> ${sum.toFixed(2)} m²</div>
            <div class="calc-results-heading">{{trans('main.calc')}}</div>
            <div class="calc-result-row"><img src="{{asset('images/17.webp')}}" class="calc-result-thumb"><span class="calc-result-name">${panelName}</span><span class="calc-result-qty">${Math.ceil(sum / tileArea)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/15.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.omega')}}</span><span class="calc-result-qty">${Math.ceil(sum * 1)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/c_profil.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.kenar')}}</span><span class="calc-result-qty">${Math.ceil(sum * 1)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/12.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.clip-in-connection-piece')}}</span><span class="calc-result-qty">${Math.ceil(sum * 1)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/le_profil.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.le-profil')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.22)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/klip-in_klips.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.clip-in-clips')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.22)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/4.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.clip-in-asgy-masa')}}</span><span class="calc-result-qty">${Math.ceil(sum * 1)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/6.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.basys-takoz')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/metal_dyubel.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.metal_dubel')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/asgy_sim.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.asgy_sim')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>`;
            showCalcResults(html);
        }


        function renderWinil60120(sum)
        {
            var html = `<div class="calc-area-badge"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/></svg> ${sum.toFixed(2)} m²</div>
            <div class="calc-results-heading">{{trans('main.calc')}}</div>
            <div class="calc-result-row"><img src="{{asset('images/8.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('main.vinil')}} 60x120</span><span class="calc-result-qty">${Math.ceil(sum / 0.72)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/3600mm.webp')}}" class="calc-result-thumb"><span class="calc-result-name">T15/24 {{trans('products.main-runner')}} 3600 mm</span><span class="calc-result-qty">${Math.ceil(sum * 0.22)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/13.webp')}}" class="calc-result-thumb"><span class="calc-result-name">T15/24 {{trans('products.kenar')}} 1200 mm</span><span class="calc-result-qty">${Math.ceil(sum * 1.25)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/13.webp')}}" class="calc-result-thumb"><span class="calc-result-name">T15/24 {{trans('products.kenar')}} 600 mm</span><span class="calc-result-qty">${Math.ceil(sum * 1.25)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/le_profil.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.le-profil')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.22)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/gosha_yay.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.gosha')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/metal_dyubel.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.metal_dubel')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>
            <div class="calc-result-row"><img src="{{asset('images/asgy_sim.webp')}}" class="calc-result-thumb"><span class="calc-result-name">{{trans('products.asgy_sim')}}</span><span class="calc-result-qty">${Math.ceil(sum * 0.88)}</span></div>`;
            showCalcResults(html);
        }




    });

</script>



</html>
