@extends('layouts.site')

@section('seo_title'){{ app()->getLocale() === 'ru' ? 'BoardLine — Наружное стеновое покрытие' : (app()->getLocale() === 'tk' ? 'BoardLine — Daşky Diwar Gaplama' : 'BoardLine — Exterior Wall Cladding') }}@endsection
@section('seo_description'){{ app()->getLocale() === 'ru' ? 'BoardLine — огнестойкое и водостойкое наружное стеновое покрытие от Ак Булут. Защита фасадов от огня, влаги, мороза и ультрафиолета.' : (app()->getLocale() === 'tk' ? 'BoardLine — Ak Bulut-dan oda we suwa çydamly daşky diwar gaplama.' : 'BoardLine — fire and moisture resistant exterior wall cladding by Ak Bulut.') }}@endsection

@section('css')
<style>
  .bl-hero {
    background: linear-gradient(135deg, #1a1200 0%, #3d2800 50%, #7a5200 100%);
    padding: 80px 24px 64px;
    text-align: center;
    color: #fff;
    position: relative;
    overflow: hidden;
  }
  .bl-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('/images/boardline/sovremennoe-novoe-zdanie-na-meste.jpg') center/cover no-repeat;
    opacity: 0.18;
  }
  .bl-hero > * { position: relative; z-index: 1; }
  .bl-hero .bl-badge {
    display: inline-block;
    background: rgba(212,168,67,0.2);
    border: 1px solid #d4a843;
    color: #d4a843;
    font-size: 13px;
    font-weight: 700;
    padding: 5px 18px;
    border-radius: 20px;
    margin-bottom: 22px;
    letter-spacing: 1px;
    text-transform: uppercase;
  }
  .bl-hero h1 { font-size: 52px; font-weight: 900; line-height: 1.1; margin-bottom: 8px; }
  .bl-hero h1 span { color: #d4a843; }
  .bl-hero .bl-sub { font-size: 20px; color: rgba(255,255,255,0.75); margin-bottom: 16px; font-style: italic; }
  .bl-hero p { font-size: 17px; color: rgba(255,255,255,0.8); max-width: 620px; margin: 0 auto 36px; line-height: 1.7; }
  .bl-hero-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
  .bl-btn-primary { display: inline-block; background: #d4a843; color: #1a1200; padding: 14px 36px; border-radius: 8px; font-size: 16px; font-weight: 800; text-decoration: none; }
  .bl-btn-outline { display: inline-block; border: 2px solid rgba(255,255,255,0.5); color: #fff; padding: 14px 36px; border-radius: 8px; font-size: 16px; font-weight: 700; text-decoration: none; }
  .bl-specs-bar { background: #d4a843; padding: 20px 24px; }
  .bl-specs-inner { max-width: 960px; margin: 0 auto; display: flex; justify-content: space-around; flex-wrap: wrap; gap: 12px; }
  .bl-spec { text-align: center; }
  .bl-spec .num { font-size: 28px; font-weight: 900; color: #1a1200; line-height: 1; }
  .bl-spec .lbl { font-size: 12px; color: #3a2a00; font-weight: 700; margin-top: 3px; }
  .bl-features { background: #fff; padding: 64px 24px; }
  .bl-features-inner { max-width: 960px; margin: 0 auto; }
  .bl-features h2 { font-size: 34px; font-weight: 800; color: #1a1200; margin-bottom: 8px; }
  .bl-features .sub { font-size: 17px; color: #666; margin-bottom: 40px; line-height: 1.6; }
  .bl-feat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; }
  .bl-feat-card { background: #fdf8f0; border-left: 4px solid #d4a843; border-radius: 10px; padding: 24px; }
  .bl-feat-card .icon { font-size: 32px; margin-bottom: 12px; }
  .bl-feat-card h3 { font-size: 17px; font-weight: 800; color: #1a1200; margin-bottom: 8px; }
  .bl-feat-card p { font-size: 14px; color: #555; line-height: 1.6; }
  .bl-gallery { background: #f7f3ec; padding: 64px 24px; }
  .bl-gallery-inner { max-width: 1100px; margin: 0 auto; }
  .bl-gallery h2 { font-size: 34px; font-weight: 800; color: #1a1200; margin-bottom: 8px; }
  .bl-gallery .sub { font-size: 17px; color: #666; margin-bottom: 36px; }
    .bl-gallery-grid {
    columns: 3;
    column-gap: 14px;
  }
  @media (max-width: 900px) { .bl-gallery-grid { columns: 2; } }
  @media (max-width: 500px) { .bl-gallery-grid { columns: 1; } }
  .bl-gallery-grid img {
    width: 100%;
    height: auto;
    object-fit: cover;
    border-radius: 12px;
    display: block;
    cursor: pointer;
    margin-bottom: 14px;
    break-inside: avoid;
    transition: transform 0.25s, box-shadow 0.25s;
  }
  .bl-gallery-grid img:hover {
    transform: scale(1.02);
    box-shadow: 0 10px 36px rgba(0,0,0,0.22);
  }
  .bl-gallery-grid img:hover { transform: scale(1.02); box-shadow: 0 8px 32px rgba(0,0,0,0.18); }
  .bl-sizes { background: #1a1200; padding: 64px 24px; color: #fff; }
  .bl-sizes-inner { max-width: 960px; margin: 0 auto; }
  .bl-sizes h2 { font-size: 34px; font-weight: 800; color: #fff; margin-bottom: 8px; }
  .bl-sizes .sub { font-size: 17px; color: rgba(255,255,255,0.65); margin-bottom: 36px; }
  .bl-table { width: 100%; border-collapse: collapse; font-size: 15px; }
  .bl-table th { background: rgba(212,168,67,0.2); color: #d4a843; font-weight: 700; padding: 12px 16px; text-align: left; border-bottom: 2px solid #d4a843; }
  .bl-table td { padding: 12px 16px; border-bottom: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.85); }
  .bl-table tr:last-child td { border-bottom: none; }
  .bl-table tr:hover td { background: rgba(255,255,255,0.04); }
  .bl-uses { background: #fff; padding: 64px 24px; }
  .bl-uses-inner { max-width: 960px; margin: 0 auto; }
  .bl-uses h2 { font-size: 34px; font-weight: 800; color: #1a1200; margin-bottom: 8px; }
  .bl-uses .sub { font-size: 17px; color: #666; margin-bottom: 36px; }
  .bl-uses-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; }
  .bl-use-item { background: #fdf8f0; border: 2px solid #eddfc0; border-radius: 10px; padding: 24px 16px; text-align: center; }
  .bl-use-item .icon { font-size: 36px; margin-bottom: 10px; }
  .bl-use-item h4 { font-size: 15px; font-weight: 700; color: #1a1200; }
  .bl-pdf { background: linear-gradient(135deg, #d4a843 0%, #b8882a 100%); padding: 60px 24px; text-align: center; }
  .bl-pdf h2 { font-size: 32px; font-weight: 800; color: #1a1200; margin-bottom: 12px; }
  .bl-pdf p { font-size: 16px; color: rgba(26,18,0,0.75); margin-bottom: 28px; }
  .bl-pdf-btn { display: inline-flex; align-items: center; gap: 10px; background: #1a1200; color: #d4a843; padding: 16px 40px; border-radius: 8px; font-size: 17px; font-weight: 800; text-decoration: none; }
  .bl-cta { background: #1a1200; padding: 64px 24px; text-align: center; color: #fff; }
  .bl-cta h2 { font-size: 34px; font-weight: 800; margin-bottom: 12px; }
  .bl-cta p { font-size: 17px; color: rgba(255,255,255,0.7); margin-bottom: 32px; max-width: 560px; margin-left: auto; margin-right: auto; }
  .bl-contact-links { display: flex; justify-content: center; flex-wrap: wrap; gap: 16px; }
  .bl-contact-link { display: flex; align-items: center; gap: 8px; color: #1a1200; background: #d4a843; text-decoration: none; font-size: 15px; font-weight: 700; padding: 12px 24px; border-radius: 8px; }
  .bl-lightbox { display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.92); align-items: center; justify-content: center; }
  .bl-lightbox.open { display: flex; }
  .bl-lightbox img { max-width: 90vw; max-height: 88vh; border-radius: 8px; object-fit: contain; }
  .bl-lightbox-close { position: absolute; top: 20px; right: 24px; background: none; border: none; color: #fff; font-size: 36px; cursor: pointer; line-height: 1; }
  @media (max-width: 640px) {
    .bl-hero h1 { font-size: 32px; }
    .bl-spec .num { font-size: 22px; }
  }

  .bl-cert { background: #f7f3ec; padding: 64px 24px; }
  .bl-cert-inner { max-width: 960px; margin: 0 auto; }
  .bl-cert h2 { font-size: 34px; font-weight: 800; color: #1a1200; margin-bottom: 8px; }
  .bl-cert .sub { font-size: 17px; color: #666; margin-bottom: 40px; line-height: 1.6; }
  .bl-cert-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 28px; }
  .bl-cert-card { background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.09); transition: transform 0.2s, box-shadow 0.2s; }
  .bl-cert-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(0,0,0,0.15); }
  .bl-cert-card .bl-cert-top { background: linear-gradient(135deg, #1a1200 0%, #3d2800 100%); padding: 28px 24px 20px; text-align: center; }
  .bl-cert-card .bl-cert-top .cert-icon { font-size: 48px; margin-bottom: 10px; }
  .bl-cert-card .bl-cert-top h3 { color: #d4a843; font-size: 20px; font-weight: 900; margin-bottom: 4px; }
  .bl-cert-card .bl-cert-top p { color: rgba(255,255,255,0.7); font-size: 13px; }
  .bl-cert-card .bl-cert-body { padding: 24px; }
  .bl-cert-card .bl-cert-body ul { list-style: none; padding: 0; margin: 0 0 20px; }
  .bl-cert-card .bl-cert-body ul li { font-size: 14px; color: #444; padding: 6px 0; border-bottom: 1px solid #f0ebe0; display: flex; align-items: center; gap: 8px; }
  .bl-cert-card .bl-cert-body ul li:last-child { border-bottom: none; }
  .bl-cert-card .bl-cert-body ul li::before { content: "✓"; color: #d4a843; font-weight: 800; flex-shrink: 0; }
  .bl-cert-dl { display: inline-flex; align-items: center; gap: 8px; background: #d4a843; color: #1a1200; padding: 11px 22px; border-radius: 8px; font-size: 14px; font-weight: 800; text-decoration: none; width: 100%; justify-content: center; }
  .bl-cert-dl:hover { background: #b8882a; }
  .bl-cert-badge { display: inline-flex; align-items: center; gap: 12px; background: #1a1200; border-radius: 12px; padding: 16px 24px; margin-top: 32px; }
  .bl-cert-badge span { color: rgba(255,255,255,0.8); font-size: 14px; line-height: 1.5; }
  .bl-cert-badge .badge-icon { font-size: 32px; flex-shrink: 0; }
</style>
@endsection

@section('content')

<div class="bl-hero">
  <div class="bl-badge">AK BULUT PREMIUM</div>
  <h1>|board|<span>LINE</span></h1>
  <div class="bl-sub">exterior coating</div>
  <p>{{ app()->getLocale() === 'ru' ? 'Огнестойкое и водостойкое наружное стеновое и кровельное покрытие. Защита фасада от огня, влаги, мороза и ультрафиолета.' : (app()->getLocale() === 'tk' ? 'Oda we suwa çydamly daşky diwar we üçek gaplama. Fasady ot, çyglylyk, aýaz we ultramelewşe şöhlelerden goraýar.' : 'Fire and moisture resistant exterior wall and roof cladding. Protects facades from fire, moisture, frost and UV radiation.') }}</p>
  <div class="bl-hero-btns">
    <a href="#contact" class="bl-btn-primary">{{ app()->getLocale() === 'ru' ? 'Запросить прайс' : (app()->getLocale() === 'tk' ? 'Baha soramak' : 'Request a Quote') }}</a>
    <a href="#pdf" class="bl-btn-outline">{{ app()->getLocale() === 'ru' ? 'Скачать каталог' : (app()->getLocale() === 'tk' ? 'Katalogy ýükle' : 'Download Catalogue') }}</a>
  </div>
</div>

<div class="bl-specs-bar">
  <div class="bl-specs-inner">
    <div class="bl-spec"><div class="num">A1</div><div class="lbl">{{ app()->getLocale() === 'ru' ? 'Класс горючести' : (app()->getLocale() === 'tk' ? 'Ýanyjylyk derejesi' : 'Fire class') }}</div></div>
    <div class="bl-spec"><div class="num">IP65</div><div class="lbl">{{ app()->getLocale() === 'ru' ? 'Влагозащита' : (app()->getLocale() === 'tk' ? 'Çyglylyk goragy' : 'Moisture protection') }}</div></div>
    <div class="bl-spec"><div class="num">-72°C</div><div class="lbl">{{ app()->getLocale() === 'ru' ? 'Морозостойкость' : (app()->getLocale() === 'tk' ? 'Sowuga çydamlylyk' : 'Frost resistance') }}</div></div>
    <div class="bl-spec"><div class="num">50+</div><div class="lbl">{{ app()->getLocale() === 'ru' ? 'Лет службы' : (app()->getLocale() === 'tk' ? 'Ýyl hyzmat' : 'Years service') }}</div></div>
    <div class="bl-spec"><div class="num">ISO</div><div class="lbl">{{ app()->getLocale() === 'ru' ? 'Сертификат' : (app()->getLocale() === 'tk' ? 'Sertifikat' : 'Certificate') }}</div></div>
  </div>
</div>

<div class="bl-features">
<div class="bl-features-inner">
  <h2>{{ app()->getLocale() === 'ru' ? 'Технические преимущества' : (app()->getLocale() === 'tk' ? 'Tehniki artykmaçlyklar' : 'Technical Advantages') }}</h2>
  <p class="sub">{{ app()->getLocale() === 'ru' ? 'BoardLine разработан для экстремальных климатических условий Центральной Азии и Туркменистана.' : (app()->getLocale() === 'tk' ? 'BoardLine Merkezi Aziýanyň we Türkmenistanyň aşa howa şertleri üçin işlenip düzüldi.' : 'BoardLine is engineered for the extreme climatic conditions of Central Asia and Turkmenistan.') }}</p>
  <div class="bl-feat-grid">
    <div class="bl-feat-card"><div class="icon">🔥</div><h3>{{ app()->getLocale() === 'ru' ? 'Огнестойкость' : (app()->getLocale() === 'tk' ? 'Oda çydamlylyk' : 'Fire Resistance') }}</h3><p>{{ app()->getLocale() === 'ru' ? 'Класс B1 — трудновоспламеняемый. Замедляет распространение огня по фасаду.' : (app()->getLocale() === 'tk' ? 'B1 derejesi — kyn ýanýan. Otýň fasad boýunça ýaýramagyny haýalladýar.' : 'Class B1 — difficult to ignite. Slows the spread of fire across the facade.') }}</p></div>
    <div class="bl-feat-card"><div class="icon">🌧️</div><h3>{{ app()->getLocale() === 'ru' ? 'Водостойкость' : (app()->getLocale() === 'tk' ? 'Suwa çydamlylyk' : 'Water Resistance') }}</h3><p>{{ app()->getLocale() === 'ru' ? 'IP65 — полная защита от дождя, снега и влажности. Не разбухает при намокании.' : (app()->getLocale() === 'tk' ? 'IP65 — ýagyşdan, gardan we çyglylykdan doly gorag.' : 'IP65 — full protection from rain, snow and moisture.') }}</p></div>
    <div class="bl-feat-card"><div class="icon">❄️</div><h3>{{ app()->getLocale() === 'ru' ? 'Морозостойкость' : (app()->getLocale() === 'tk' ? 'Sowuga çydamlylyk' : 'Frost Resistance') }}</h3><p>{{ app()->getLocale() === 'ru' ? 'Выдерживает до -72°C без растрескивания и потери свойств.' : (app()->getLocale() === 'tk' ? '-72°C-a çenli çatlaman çydaýar.' : 'Withstands down to -72°C without cracking.') }}</p></div>
    <div class="bl-feat-card"><div class="icon">☀️</div><h3>{{ app()->getLocale() === 'ru' ? 'УФ-стойкость' : (app()->getLocale() === 'tk' ? 'Ultramelewşä çydamlylyk' : 'UV Resistance') }}</h3><p>{{ app()->getLocale() === 'ru' ? 'Не выцветает под прямыми солнечными лучами в условиях жаркого климата.' : (app()->getLocale() === 'tk' ? 'Gyzgyn howa şertlerinde gün şöhlesinde solmaýar.' : 'Does not fade under direct sunlight in hot climates.') }}</p></div>
    <div class="bl-feat-card"><div class="icon">🔇</div><h3>{{ app()->getLocale() === 'ru' ? 'Звукоизоляция' : (app()->getLocale() === 'tk' ? 'Ses izolýasiýasy' : 'Sound Insulation') }}</h3><p>{{ app()->getLocale() === 'ru' ? 'Снижает уровень внешнего шума, обеспечивая акустический комфорт внутри.' : (app()->getLocale() === 'tk' ? 'Daşarky ses derejesini peseldýär.' : 'Reduces external noise for acoustic comfort inside.') }}</p></div>
    <div class="bl-feat-card"><div class="icon">♻️</div><h3>{{ app()->getLocale() === 'ru' ? 'Экологичность' : (app()->getLocale() === 'tk' ? 'Ekologiki arassalyk' : 'Eco-Friendly') }}</h3><p>{{ app()->getLocale() === 'ru' ? 'Без токсичных компонентов. Безопасен при монтаже и эксплуатации.' : (app()->getLocale() === 'tk' ? 'Zäherli komponentlersiz. Gurnamak üçin howpsuz.' : 'No toxic components. Safe during installation and use.') }}</p></div>
  </div>
</div>
</div>

<div class="bl-gallery">
<div class="bl-gallery-inner">
  <h2>{{ app()->getLocale() === 'ru' ? 'Фото продукта и объектов' : (app()->getLocale() === 'tk' ? 'Önümiň suratlary' : 'Product & Project Photos') }}</h2>
  <p class="sub">{{ app()->getLocale() === 'ru' ? 'BoardLine в производстве, на строительных объектах и в готовых зданиях.' : (app()->getLocale() === 'tk' ? 'BoardLine önümçilikde we gurluşyk meýdançalarynda.' : 'BoardLine in production, on construction sites and in completed buildings.') }}</p>
  <div class="bl-gallery-grid">
    <img src="{{ asset('images/boardline/bl-product-box.jpg') }}?v={{ filemtime(public_path('images/boardline/bl-product-box.jpg')) }}" alt="BoardLine product" onclick="openLightbox(this.src)" loading="lazy">
    <img src="{{ asset('images/boardline/bl-boards-stack.jpg') }}?v={{ filemtime(public_path('images/boardline/bl-boards-stack.jpg')) }}" alt="BoardLine boards" onclick="openLightbox(this.src)" loading="lazy">
    <img src="{{ asset('images/boardline/bl-banner-city.jpg') }}?v={{ filemtime(public_path('images/boardline/bl-banner-city.jpg')) }}" alt="BoardLine banner" onclick="openLightbox(this.src)" loading="lazy">
    <img src="{{ asset('images/boardline/bl-roof-install.jpg') }}?v={{ filemtime(public_path('images/boardline/bl-roof-install.jpg')) }}" alt="BoardLine roof install" onclick="openLightbox(this.src)" loading="lazy">
    <img src="{{ asset('images/boardline/bl-wall-section.jpg') }}?v={{ filemtime(public_path('images/boardline/bl-wall-section.jpg')) }}" alt="BoardLine wall section" onclick="openLightbox(this.src)" loading="lazy">
    <img src="{{ asset('images/boardline/bl-wall-real.jpg') }}?v={{ filemtime(public_path('images/boardline/bl-wall-real.jpg')) }}" alt="BoardLine on wall" onclick="openLightbox(this.src)" loading="lazy">
    <img src="{{ asset('images/boardline/06012026.jpg') }}?v={{ filemtime(public_path('images/boardline/06012026.jpg')) }}" alt="BoardLine installation" onclick="openLightbox(this.src)" loading="lazy">
    <img src="{{ asset('images/boardline/5263.png') }}?v={{ filemtime(public_path('images/boardline/5263.png')) }}" alt="BoardLine close-up" onclick="openLightbox(this.src)" loading="lazy">
    <img src="{{ asset('images/boardline/park-ucastka-proekta.png') }}?v={{ filemtime(public_path('images/boardline/park-ucastka-proekta.png')) }}" alt="BoardLine on building" onclick="openLightbox(this.src)" loading="lazy">
    <img src="{{ asset('images/boardline/sovremennoe-novoe-zdanie-na-meste.jpg') }}?v={{ filemtime(public_path('images/boardline/sovremennoe-novoe-zdanie-na-meste.jpg')) }}" alt="BoardLine modern building" onclick="openLightbox(this.src)" loading="lazy">
  </div>
</div>
</div>

<div class="bl-sizes">
<div class="bl-sizes-inner">
  <h2>{{ app()->getLocale() === 'ru' ? 'Размеры и характеристики' : (app()->getLocale() === 'tk' ? 'Ölçegler we häsiýetnamalar' : 'Sizes & Specifications') }}</h2>
  <p class="sub">{{ app()->getLocale() === 'ru' ? 'Стандартные размеры плит BoardLine.' : (app()->getLocale() === 'tk' ? 'BoardLine plitalarының standart ölçegleri.' : 'Standard BoardLine panel dimensions.') }}</p>
  <table class="bl-table">
    <thead>
      <tr>
        <th>{{ app()->getLocale() === 'ru' ? 'Размер (мм)' : (app()->getLocale() === 'tk' ? 'Ölçeg (mm)' : 'Size (mm)') }}</th>
        <th>{{ app()->getLocale() === 'ru' ? 'Толщина' : (app()->getLocale() === 'tk' ? 'Galyňlygy' : 'Thickness') }}</th>
        <th>{{ app()->getLocale() === 'ru' ? 'Вес (кг/м²)' : (app()->getLocale() === 'tk' ? 'Agramy (kg/m²)' : 'Weight (kg/m²)') }}</th>
        <th>{{ app()->getLocale() === 'ru' ? 'Применение' : (app()->getLocale() === 'tk' ? 'Ulanylyşy' : 'Application') }}</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>1200 × 2400</td><td>12.5 mm</td><td>32–35 kg/{{ app()->getLocale() === 'ru' ? 'шт' : (app()->getLocale() === 'tk' ? 'sany' : 'pc') }}</td><td>{{ app()->getLocale() === 'ru' ? 'Фасад, стена, кровля' : (app()->getLocale() === 'tk' ? 'Fasad, diwar, üçek' : 'Facade, wall, roof') }}</td></tr>
    </tbody>
  </table>
</div>
</div>

<div class="bl-uses">
<div class="bl-uses-inner">
  <h2>{{ app()->getLocale() === 'ru' ? 'Где применяется' : (app()->getLocale() === 'tk' ? 'Nirelerde ulanylýar' : 'Applications') }}</h2>
  <p class="sub">{{ app()->getLocale() === 'ru' ? 'BoardLine подходит для широкого спектра строительных объектов.' : (app()->getLocale() === 'tk' ? 'BoardLine gurluşyk obýektleriniň giň toplumyna laýyk gelýär.' : 'BoardLine is suitable for a wide range of construction projects.') }}</p>
  <div class="bl-uses-grid">
    <div class="bl-use-item"><div class="icon">🏠</div><h4>{{ app()->getLocale() === 'ru' ? 'Жилые дома' : (app()->getLocale() === 'tk' ? 'Ýaşaýyş jaýlary' : 'Residential') }}</h4></div>
    <div class="bl-use-item"><div class="icon">🏢</div><h4>{{ app()->getLocale() === 'ru' ? 'Офисы и ТЦ' : (app()->getLocale() === 'tk' ? 'Ofisler we TM' : 'Offices & Malls') }}</h4></div>
    <div class="bl-use-item"><div class="icon">🏭</div><h4>{{ app()->getLocale() === 'ru' ? 'Промышленные' : (app()->getLocale() === 'tk' ? 'Senagat binalary' : 'Industrial') }}</h4></div>
    <div class="bl-use-item"><div class="icon">🏫</div><h4>{{ app()->getLocale() === 'ru' ? 'Школы и больницы' : (app()->getLocale() === 'tk' ? 'Mekdepler we hassahanalar' : 'Schools & Hospitals') }}</h4></div>
    <div class="bl-use-item"><div class="icon">🏗️</div><h4>{{ app()->getLocale() === 'ru' ? 'Новострой' : (app()->getLocale() === 'tk' ? 'Täze gurluşyk' : 'New Construction') }}</h4></div>
    <div class="bl-use-item"><div class="icon">🔧</div><h4>{{ app()->getLocale() === 'ru' ? 'Реконструкция' : (app()->getLocale() === 'tk' ? 'Abatlaýyş' : 'Renovation') }}</h4></div>
  </div>
</div>
</div>


<div class="bl-cert">
<div class="bl-cert-inner">
  <h2>{{ app()->getLocale() === 'ru' ? 'Сертификаты и документы' : (app()->getLocale() === 'tk' ? 'Sertifikatlar we resminamalar' : 'Certificates & Documents') }}</h2>
  <p class="sub">{{ app()->getLocale() === 'ru' ? 'BoardLine сертифицирован по европейским стандартам. easyCE — официальный орган по сертификации строительных материалов.' : (app()->getLocale() === 'tk' ? 'BoardLine Ýewropa standartlary boýunça sertifikatlandyryldy.' : 'BoardLine is certified to European standards. easyCE is the official building materials certification body.') }}</p>
  <div class="bl-cert-grid">

    <div class="bl-cert-card">
      <div class="bl-cert-top">
        <div class="cert-icon">🏅</div>
        <h3>easyCE Certificate V1</h3>
        <p>{{ app()->getLocale() === 'ru' ? 'Сертификат соответствия' : (app()->getLocale() === 'tk' ? 'Laýyklyk sertifikaty' : 'Certificate of Conformity') }}</p>
      </div>
      <div class="bl-cert-body">
        <ul>
          <li>{{ app()->getLocale() === 'ru' ? 'Европейский стандарт CE' : (app()->getLocale() === 'tk' ? 'Ýewropa CE standarty' : 'European CE Standard') }}</li>
          <li>{{ app()->getLocale() === 'ru' ? 'Пожарная безопасность' : (app()->getLocale() === 'tk' ? 'Ýangyn howpsuzlygy' : 'Fire Safety Compliance') }}</li>
          <li>{{ app()->getLocale() === 'ru' ? 'Механические свойства' : (app()->getLocale() === 'tk' ? 'Mehaniki häsiýetler' : 'Mechanical Properties') }}</li>
          <li>{{ app()->getLocale() === 'ru' ? 'Выдан: easyCE' : (app()->getLocale() === 'tk' ? 'Berlen: easyCE' : 'Issued by: easyCE') }}</li>
        </ul>
        <a href="{{ asset('images/boardline/easyce-v1.pdf') }}" target="_blank" class="bl-cert-dl">
          📄 {{ app()->getLocale() === 'ru' ? 'Открыть сертификат' : (app()->getLocale() === 'tk' ? 'Sertifikaty aç' : 'View Certificate') }}
        </a>
      </div>
    </div>

    <div class="bl-cert-card">
      <div class="bl-cert-top">
        <div class="cert-icon">🏆</div>
        <h3>easyCE Certificate V2</h3>
        <p>{{ app()->getLocale() === 'ru' ? 'Расширенный сертификат' : (app()->getLocale() === 'tk' ? 'Giňeldilen sertifikat' : 'Extended Certificate') }}</p>
      </div>
      <div class="bl-cert-body">
        <ul>
          <li>{{ app()->getLocale() === 'ru' ? 'Водостойкость IP65' : (app()->getLocale() === 'tk' ? 'Suwa çydamlylyk IP65' : 'Water Resistance IP65') }}</li>
          <li>{{ app()->getLocale() === 'ru' ? 'Морозостойкость −72°C' : (app()->getLocale() === 'tk' ? 'Sowuga çydamlylyk −72°C' : 'Frost Resistance −72°C') }}</li>
          <li>{{ app()->getLocale() === 'ru' ? 'Звукоизоляция' : (app()->getLocale() === 'tk' ? 'Ses izolýasiýasy' : 'Sound Insulation') }}</li>
          <li>{{ app()->getLocale() === 'ru' ? 'Выдан: easyCE' : (app()->getLocale() === 'tk' ? 'Berlen: easyCE' : 'Issued by: easyCE') }}</li>
        </ul>
        <a href="{{ asset('images/boardline/easyce-v2.pdf') }}" target="_blank" class="bl-cert-dl">
          📄 {{ app()->getLocale() === 'ru' ? 'Открыть сертификат' : (app()->getLocale() === 'tk' ? 'Sertifikaty aç' : 'View Certificate') }}
        </a>
      </div>
    </div>

  </div>

  <div style="display:flex; justify-content:center; margin-top:32px;">
    <div class="bl-cert-badge">
      <span class="badge-icon">🇪🇺</span>
      <span>{{ app()->getLocale() === 'ru' ? 'Сертифицировано по стандартам ЕС · easyCE · Официальный документ' : (app()->getLocale() === 'tk' ? 'ÝB standartlary boýunça sertifikatlandyryldy · easyCE · Resmi resminama' : 'Certified to EU Standards · easyCE · Official Document') }}</span>
    </div>
  </div>

</div>
</div>
<div class="bl-pdf" id="pdf">
  <h2>{{ app()->getLocale() === 'ru' ? 'Технический каталог BoardLine' : (app()->getLocale() === 'tk' ? 'BoardLine tehniki katalogy' : 'BoardLine Technical Catalogue') }}</h2>
  <p>{{ app()->getLocale() === 'ru' ? 'Полные технические характеристики, размеры и инструкции по монтажу.' : (app()->getLocale() === 'tk' ? 'Doly tehniki häsiýetnamalar we gurnamak boýunça görkezmeler.' : 'Full technical specifications, dimensions and installation instructions.') }}</p>
  <a href="{{ asset('images/boardline/bl-catalogue.pdf') }}" target="_blank" class="bl-pdf-btn">
    📄 {{ app()->getLocale() === 'ru' ? 'Скачать PDF (9 MB)' : (app()->getLocale() === 'tk' ? 'PDF ýükle (9 MB)' : 'Download PDF (9 MB)') }}
  </a>
</div>

<div class="bl-cta" id="contact">
  <h2>{{ app()->getLocale() === 'ru' ? 'Запросить цену или образец' : (app()->getLocale() === 'tk' ? 'Baha ýa-da nusga soramak' : 'Request a Price or Sample') }}</h2>
  <p>{{ app()->getLocale() === 'ru' ? 'Напишите нам — отправим прайс-лист и образцы BoardLine в течение 24 часов.' : (app()->getLocale() === 'tk' ? 'Bize ýazyň — 24 sagadyň içinde baha sanawyny we BoardLine nusgalaryny ibereris.' : 'Write to us — we will send the price list and BoardLine samples within 24 hours.') }}</p>
  <div class="bl-contact-links">
    <a href="mailto:info@akbulut.info" class="bl-contact-link">📧 info@akbulut.info</a>
    <a href="https://wa.me/99363404363" class="bl-contact-link" target="_blank">💬 WhatsApp</a>
    <a href="https://t.me/+99363404363" class="bl-contact-link" target="_blank">✈️ Telegram</a>
  </div>
</div>

<div class="bl-lightbox" id="blLightbox" onclick="closeLightbox()">
  <button class="bl-lightbox-close" onclick="closeLightbox()">×</button>
  <img id="blLightboxImg" src="" alt="">
</div>

@endsection

@section('js')
<script>
function openLightbox(src) {
  document.getElementById('blLightboxImg').src = src;
  document.getElementById('blLightbox').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeLightbox() {
  document.getElementById('blLightbox').classList.remove('open');
  document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeLightbox(); });
</script>
@endsection
