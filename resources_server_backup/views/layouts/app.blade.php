<x-laravel-ui-adminlte::adminlte-layout>
    <head>
        <meta charset="UTF-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name') }}</title>
        <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>

        <link href="{{ asset('css/app.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        @yield('third_party_stylesheets')

        @stack('page_css')
{{-- ============================================================
     AKBULUT.INFO — <head> TAM DEĞİŞİKLİK PAKETİ
     Dosya: resources/views/layouts/app.blade.php
     </head> etiketinden HEMEN ÖNCE yapıştır
     ============================================================ --}}

{{-- 1. TITLE TAG — dil bazlı --}}
@if(App::getLocale() == 'ru')
<title>@yield('title', 'Подвесные потолки оптом | Akbulut HJ — Поставки в Казахстан и СНГ')</title>
<meta name="description" content="@yield('description', 'Akbulut HJ — производитель подвесных потолков из Туркменистана. Поставки в Казахстан, Узбекистан и страны СНГ. ISO 9001, CE. От 500 м². Звоните: +993 63 404363')">
@elseif(App::getLocale() == 'en')
<title>@yield('title', 'Suspended Ceilings Manufacturer | Akbulut HJ — Export to Kazakhstan & CIS')</title>
<meta name="description" content="@yield('description', 'Akbulut HJ — suspended ceiling & drywall manufacturer in Turkmenistan. Factory-direct export to Kazakhstan and CIS. ISO 9001, CE certified. 4M m²/year. +993 63 404363')">
@else
<title>@yield('title', 'Akbulut HJ — Asma Tavan we Gips-Karton Öndürijisi')</title>
<meta name="description" content="@yield('description', 'Akbulut HJ — Türkmenistanda asma tavan öndürijisi. Gazagystana we GDA ýurtlaryna eksport. ISO 9001, CE. +993 63 404363')">
@endif

{{-- 2. HREFLANG — dil kanonikası --}}
<link rel="alternate" hreflang="ru" href="https://akbulut.info/ru/welcome" />
<link rel="alternate" hreflang="en" href="https://akbulut.info/en/welcome" />
<link rel="alternate" hreflang="tk" href="https://akbulut.info/tk/welcome" />
<link rel="alternate" hreflang="x-default" href="https://akbulut.info/ru/welcome" />

{{-- 3. CANONICAL --}}
<link rel="canonical" href="https://akbulut.info{{ request()->getPathInfo() }}" />

{{-- 4. ORGANIZATION SCHEMA --}}
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Akbulut HJ",
  "alternateName": "ES Ak Bulut",
  "url": "https://akbulut.info",
  "logo": "https://akbulut.info/images/logo.png",
  "foundingDate": "2015",
  "description": "Manufacturer of suspended ceilings and drywall systems in Turkmenistan. Exporting to Kazakhstan, Uzbekistan, Azerbaijan and 7+ CIS countries. ISO 9001 certified. Annual capacity 4 million m².",
  "contactPoint": [
    {
      "@type": "ContactPoint",
      "telephone": "+993-63-404363",
      "contactType": "sales",
      "areaServed": ["TM","KZ","UZ","AZ","GE","KG","TJ","AF","AM","TR"],
      "availableLanguage": ["Russian","Turkmen","English"],
      "contactOption": "TollFree"
    }
  ],
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "G. Kuliyev st. 29",
    "addressLocality": "Ashgabat",
    "addressCountry": "TM"
  },
  "email": "export@akbulut.info",
  "telephone": "+993-63-404363",
  "hasOfferCatalog": {
    "@type": "OfferCatalog",
    "name": "Suspended Ceiling & Drywall Systems",
    "itemListElement": [
      {"@type": "Offer", "itemOffered": {"@type": "Product", "name": "Vinyl Laminated Suspended Ceilings"}},
      {"@type": "Offer", "itemOffered": {"@type": "Product", "name": "Acoustic Suspended Ceilings"}},
      {"@type": "Offer", "itemOffered": {"@type": "Product", "name": "Premium Metal Ceilings"}},
      {"@type": "Offer", "itemOffered": {"@type": "Product", "name": "Gypsum Board / Plasterboard"}},
      {"@type": "Offer", "itemOffered": {"@type": "Product", "name": "Suspended Ceiling Profiles"}}
    ]
  },
  "award": ["ISO 9001:2015", "CE Mark"],
  "numberOfEmployees": {"@type": "QuantitativeValue", "value": 500}
}
</script>

{{-- GTM: GTM ID hazır olunca buraya ekle --}}

{{-- 6. GA4 — zaten aktif, sadece doğru ID --}}
<script async src="https://www.googletagmanager.com/gtag/js?id=G-BT0EC6LVFC"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-BT0EC6LVFC', {
    'send_page_view': true,
    'cookie_flags': 'SameSite=None;Secure'
  });
</script>

{{-- 7. OPEN GRAPH --}}
<meta property="og:type" content="website" />
<meta property="og:url" content="https://akbulut.info{{ request()->getPathInfo() }}" />
<meta property="og:title" content="@yield('title', 'Akbulut HJ — Suspended Ceiling Manufacturer')" />
<meta property="og:description" content="@yield('description', 'Factory-direct suspended ceilings & drywall. Export to Kazakhstan and CIS. ISO 9001 certified.')" />
<meta property="og:image" content="https://akbulut.info/images/og-image.jpg" />
<meta property="og:locale" content="{{ App::getLocale() == 'ru' ? 'ru_RU' : (App::getLocale() == 'en' ? 'en_US' : 'tk_TM') }}" />

    </head>
    <body class="hold-transition sidebar-mini layout-fixed">
        <div class="wrapper">
            <!-- Main Header -->
            <nav class="main-header navbar navbar-expand navbar-white navbar-light">
                <!-- Left navbar links -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                                class="fas fa-bars"></i></a>
                    </li>
                </ul>

                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown user-menu">
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                            <!-- User image -->
                            <li class="user-header bg-primary">
                                <img src="https://assets.infyom.com/logo/blue_logo_150x150.png"
                                    class="img-circle elevation-2" alt="User Image">
                                <p>
                                    {{-- {{ Auth::user()->name }} --}}
                                    {{-- <small>Member since {{ Auth::user()->created_at->format('M. Y') }}</small> --}}
                                </p>
                            </li>
                            <!-- Menu Footer-->
                            <li class="user-footer">
                                <a href="#" class="btn btn-default btn-flat">Profile</a>
                                <a href="#" class="btn btn-default btn-flat float-right"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Sign out
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <!-- Left side column. contains the logo and sidebar -->
            @include('layouts.sidebar')

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                @yield('content')
            </div>

            <!-- Main Footer -->

        </div>
    </body>
    <script  type="text/javascript"  src="{{asset('js/jquery.js')}}"></script>
    @yield('third_party_scripts')
</x-laravel-ui-adminlte::adminlte-layout>
