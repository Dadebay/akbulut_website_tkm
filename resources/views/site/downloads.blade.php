@extends('layouts.site')

@php
    $loc = app()->getLocale();
    $t = [
        'title'   => $loc==='ru' ? 'Документы и каталоги' : ($loc==='tk' ? 'Resminamalar we kataloglar' : 'Documents & Catalogs'),
        'lead'    => $loc==='ru'
            ? 'Технические каталоги, сертификаты и документация AK BULUT для архитекторов, подрядчиков и дистрибьюторов. Скачивайте, изучайте, запрашивайте коммерческое предложение.'
            : ($loc==='tk'
                ? 'AK BULUT tehniki kataloglary, sertifikatlary we resminamalary — binagärler, potratçylar we dilerler üçin.'
                : 'AK BULUT technical catalogs, certificates and documentation for architects, contractors and distributors. Download, review, request a quotation.'),
        'home'    => $loc==='ru' ? 'Главная' : ($loc==='tk' ? 'Baş sahypa' : 'Home'),
        'crumb'   => $loc==='ru' ? 'Документы' : ($loc==='tk' ? 'Resminamalar' : 'Documents'),
        'catalog' => $loc==='ru' ? 'Корпоративный каталог' : ($loc==='tk' ? 'Korporatiw katalog' : 'Corporate Catalog'),
        'cert'    => $loc==='ru' ? 'Сертификаты' : ($loc==='tk' ? 'Sertifikatlar' : 'Certificates'),
        'tech'    => $loc==='ru' ? 'Техническая документация' : ($loc==='tk' ? 'Tehniki resminama' : 'Technical Documentation'),
        'download'=> $loc==='ru' ? 'Скачать' : ($loc==='tk' ? 'Ýükle' : 'Download'),
        'rfq_h'   => $loc==='ru' ? 'Нужны цены или спецификации под проект?' : ($loc==='tk' ? 'Baha ýa-da spesifikasiýa gerekmi?' : 'Need project pricing or specifications?'),
        'rfq_p'   => $loc==='ru' ? 'Свяжитесь с экспортным отделом — прямые цены завода, EAC/ISO документация, условия дистрибуции.' : ($loc==='tk' ? 'Eksport bölümi bilen habarlaşyň.' : 'Contact our export team — direct factory pricing, EAC/ISO documentation, distributor terms.'),
        'rfq_btn' => $loc==='ru' ? 'Запросить предложение (RFQ)' : ($loc==='tk' ? 'Teklip soraň' : 'Request a Quotation (RFQ)'),
    ];
    $docs = [
        ['group'=>$t['catalog'], 'name'=>'Каталог / Catalog (RU)', 'file'=>'files/akbulut_barada_ru.pdf', 'size'=>'15.3 MB', 'icon'=>'RU'],
        ['group'=>$t['catalog'], 'name'=>'Каталог / Catalog (EN)', 'file'=>'files/akbulut_barada_en.pdf', 'size'=>'3.5 MB', 'icon'=>'EN'],
        ['group'=>$t['catalog'], 'name'=>'Каталог / Catalog (TM)', 'file'=>'files/akbulut_barada_tm.pdf', 'size'=>'5.0 MB', 'icon'=>'TM'],
        ['group'=>$t['cert'],    'name'=>'ISO 9001', 'file'=>'files/iso.pdf', 'size'=>'1.8 MB', 'icon'=>'ISO'],
        ['group'=>$t['tech'],    'name'=>$loc==='ru'?'Приложение / спецификации':'Appendix / specifications', 'file'=>'files/appendix.pdf', 'size'=>'1.5 MB', 'icon'=>'DOC'],
    ];
@endphp

@section('seo_title', $t['title'])
@section('seo_description', $t['lead'])
@section('og_title', $t['title'] . ' — AK BULUT')
@section('og_description', $t['lead'])

@section('css')
<style>
    .dl-shell { min-height: 100vh; padding: 40px 0 80px; }
    .dl-crumb { display:flex; gap:8px; font-size:13px; letter-spacing:.05em; text-transform:uppercase; color:rgba(0,0,0,.55); margin-bottom:24px; }
    .dl-crumb a { color:#0a529e; text-decoration:none; font-weight:600; }
    .dl-crumb .sep { opacity:.4; }
    .dl-hero { background:linear-gradient(135deg,#0b3d91 0%,#093070 100%); color:#fff; border-radius:28px; padding:48px 44px; margin-bottom:40px; }
    .dl-hero h1 { font-size:34px; font-weight:800; margin:0 0 12px; }
    .dl-hero p { font-size:16px; line-height:1.7; opacity:.92; max-width:760px; margin:0; }
    .dl-group-title { font-size:15px; font-weight:700; text-transform:uppercase; letter-spacing:.06em; color:#0b3d91; margin:32px 0 16px; }
    .dl-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(300px,1fr)); gap:18px; }
    .dl-card { display:flex; align-items:center; gap:16px; background:#fff; border:1px solid #e6ebf3; border-radius:16px; padding:20px; transition:box-shadow .2s,transform .2s; }
    .dl-card:hover { box-shadow:0 10px 30px rgba(11,61,145,.1); transform:translateY(-2px); }
    .dl-icon { flex:0 0 52px; width:52px; height:52px; border-radius:12px; background:#eef3fb; color:#0b3d91; font-weight:800; font-size:14px; display:flex; align-items:center; justify-content:center; }
    .dl-meta { flex:1; }
    .dl-meta .n { font-weight:700; font-size:15px; color:#1a1a1a; }
    .dl-meta .s { font-size:13px; color:#6b7280; margin-top:2px; }
    .dl-btn { flex:0 0 auto; background:#0b3d91; color:#fff; text-decoration:none; font-weight:600; font-size:14px; padding:10px 18px; border-radius:10px; }
    .dl-btn:hover { background:#093070; color:#fff; }
    .dl-cta { margin-top:48px; background:#f6f8fb; border:1px solid #e6ebf3; border-radius:24px; padding:40px; text-align:center; }
    .dl-cta h2 { font-size:24px; font-weight:800; color:#0b3d91; margin:0 0 8px; }
    .dl-cta p { color:#4b5563; font-size:16px; max-width:620px; margin:0 auto 24px; line-height:1.6; }
    .dl-cta-btns { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; }
    .dl-cta .primary { background:#0b3d91; color:#fff; }
    .dl-cta .wa { background:#25d366; color:#fff; }
    .dl-cta a { text-decoration:none; font-weight:600; font-size:15px; padding:13px 26px; border-radius:10px; }
    @media (max-width:576px){ .dl-hero{padding:32px 24px;} .dl-hero h1{font-size:26px;} }
</style>
@endsection

@section('content')
<div class="dl-shell">
  <div class="container">
    <nav class="dl-crumb" aria-label="breadcrumb">
      <a href="{{ route('web.home') }}">{{ $t['home'] }}</a>
      <span class="sep">/</span>
      <span>{{ $t['crumb'] }}</span>
    </nav>

    <div class="dl-hero">
      <h1>{{ $t['title'] }}</h1>
      <p>{{ $t['lead'] }}</p>
    </div>

    @foreach(collect($docs)->groupBy('group') as $group => $items)
      <div class="dl-group-title">{{ $group }}</div>
      <div class="dl-grid">
        @foreach($items as $d)
          <div class="dl-card">
            <div class="dl-icon">{{ $d['icon'] }}</div>
            <div class="dl-meta">
              <div class="n">{{ $d['name'] }}</div>
              <div class="s">PDF · {{ $d['size'] }}</div>
            </div>
            <a class="dl-btn" href="{{ asset($d['file']) }}" target="_blank" rel="noopener"
               onclick="if(typeof gtag==='function'){gtag('event','file_download',{'event_category':'documents','event_label':'{{ $d['name'] }}'});}">
              {{ $t['download'] }}
            </a>
          </div>
        @endforeach
      </div>
    @endforeach

    <div class="dl-cta">
      <h2>{{ $t['rfq_h'] }}</h2>
      <p>{{ $t['rfq_p'] }}</p>
      <div class="dl-cta-btns">
        <a class="primary" href="{{ route('web.distributor') }}">{{ $t['rfq_btn'] }}</a>
        <a class="wa" href="https://wa.me/99363404363" target="_blank" rel="noopener"
           onclick="if(typeof trackWhatsApp==='function'){trackWhatsApp('downloads');}">WhatsApp +993 63 404 363</a>
      </div>
    </div>
  </div>
</div>
@endsection
