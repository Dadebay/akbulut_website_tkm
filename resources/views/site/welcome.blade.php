@extends('layouts.site')

@section('seo_title'){{ app()->getLocale() === 'ru' ? 'Главная' : (app()->getLocale() === 'tk' ? 'Baş Sahypa' : 'Home') }}@endsection
@section('seo_description'){{ app()->getLocale() === 'ru' ? 'Каталог подвесных потолков ES Ak Bulut: виниловые потолки 60×60 и 60×120, системы Lay-in и Clip-in, профили, дюбели, подвесы и пружинные клипсы. Качественная продукция из Туркменистана.' : (app()->getLocale() === 'tk' ? 'ES Ak Bulut potolok önümleri: 60×60 we 60×120 winil potoloklar, Lay-in we Clip-in ulgamlary, profiller, metal dübeller, asgyçlar we ýaý klipsleri. Türkmenistanda öndürilen ýokary hilli önümler.' : 'ES Ak Bulut ceiling catalog: 60×60 and 60×120 vinyl ceilings, Lay-in and Clip-in systems, profiles, metal dowels, hangers and spring clips. Quality products made in Turkmenistan.') }}@endsection
@section('seo_keywords'){{ app()->getLocale() === 'ru' ? 'подвесные потолки, виниловые потолки 60х60, виниловые потолки 60х120, lay-in потолок, clip-in потолок, T-профиль потолок, L-профиль, пружинная клипса, металлический дюбель, подвес для потолка, крестообразный профиль, главный профиль, угловой профиль, потолочные панели, монтаж потолка, строительные материалы, Акбулют, Ак Булут, Туркменистан, Ашхабад, гипсокартон, сухая смесь, армстронг, кассетный потолок, реечный потолок, потолочная плитка, строительство, ремонт, отделка' : (app()->getLocale() === 'tk' ? 'asma potolok, winil potolok 60x60, winil potolok 60x120, lay-in potolok, clip-in potolok, T-profil, L-profil, ýaý klips, metal dübel, potolok asgyçy, kesiş profil, esasy profil, burç profil, potolok panelleri, potolok gurnamak, gurluşyk materiallary, Akbulut, Ak Bulut, Türkmenistan, Aşgabat, gipskarton, gury garyndy, armstronk, kaset potolok, reýka potolok, potolok plitasy, gurluşyk, abatlaýyş, bezeg' : 'suspended ceiling, vinyl ceiling 60x60, vinyl ceiling 60x120, lay-in ceiling, clip-in ceiling, T-bar profile, L-profile, spring clip, metal dowel, ceiling hanger, cross tee, main runner, wall angle, ceiling panels, ceiling installation, construction materials, Akbulut, Ak Bulut, Turkmenistan, Ashgabat, gypsum board, dry mix, Armstrong ceiling, cassette ceiling, strip ceiling, ceiling tile, construction, renovation, interior finishing') }}@endsection
@section('og_title'){{ app()->getLocale() === 'ru' ? 'Подвесные потолки Акбулют — Каталог' : (app()->getLocale() === 'tk' ? 'Akbulut Asma Potolok — Katalog' : 'Akbulut Suspended Ceilings — Catalog') }}@endsection
@section('og_description'){{ app()->getLocale() === 'ru' ? 'Виниловые, Lay-in, Clip-in потолочные системы, профили и комплектующие — ES Ak Bulut, Туркменистан.' : (app()->getLocale() === 'tk' ? 'Winil, Lay-in, Clip-in potolok sistemleri, profiller we goşundylar — ES Ak Bulut, Türkmenistan.' : 'Vinyl, Lay-in, Clip-in ceiling systems, profiles and accessories — ES Ak Bulut, Turkmenistan.') }}@endsection

@section('content')
    @include('inc.carousel')

    <!-- ═══════════════ CATEGORIES SECTION ═══════════════ -->
    <section class="wlc-categories-section">
        <div class="container">
            <div class="wlc-section-header">
                <div class="wlc-section-badge">@lang('main.products')</div>
                <h2 class="wlc-section-title">@lang('main.categories')</h2>
                <p class="wlc-section-sub">@lang('main.categories_subtitle')</p>
            </div>

            <div class="wlc-cat-grid">
                @foreach ($categories as $item)
                    @php
                        $item = is_array($item) ? (object)$item : $item;
                        $categoryName = $item->name ?? 'Category';
                        $categoryImage = $item->image ?? asset('images/placeholders/category-wide.webp');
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
        </div>
    </section>
    <!-- ═══════════════ END CATEGORIES ═══════════════ -->

    @include('inc.video')


    <!-- ═══════════════ NEWS SECTION ═══════════════ -->
    <section class="wlc-news-section">
        <div class="container">
            <div class="wlc-section-header wlc-section-header--light">
                <div class="wlc-section-badge wlc-section-badge--dark">@lang('main.news')</div>
                <h2 class="wlc-section-title">@lang('main.latest_news')</h2>
            </div>

            <div class="owl-carousel wlc-news-carousel">
                @foreach ($news as $news_item)
                    @php
                        $news_item = is_array($news_item) ? (object)$news_item : $news_item;
                        $newsTitle = $news_item->title ?? $news_item->name ?? 'News';
                        $newsPhotos = is_array($news_item->photos ?? null) ? (object)$news_item->photos : $news_item->photos;
                        $newsImage = $newsPhotos->thumb ?? $newsPhotos->original ?? asset('images/placeholder.webp');
                        $newsDate = $news_item->posted_date ?? $news_item->created_at ?? date('Y-m-d');
                    @endphp
                    <div class="wlc-news-item">
                        @php
                            $wlcNewsSlug = \Illuminate\Support\Str::slug(\Illuminate\Support\Str::limit($newsTitle, 60, ''));
                            $wlcNewsUrl  = $wlcNewsSlug
                                ? route('web.news.slug', ['id' => $news_item->id, 'slug' => $wlcNewsSlug])
                                : route('web.news', $news_item->id);
                        @endphp
                        <a href="{{ $wlcNewsUrl }}" class="wlc-news-card">
                            <div class="wlc-news-img-wrap">
                                <img src="{{ $newsImage }}" alt="{{ $newsTitle }}" class="wlc-news-img" loading="lazy" />
                                <div class="wlc-news-overlay"></div>
                            </div>
                            <div class="wlc-news-body">
                                <span class="wlc-news-date">
                                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none"><rect x="1" y="2" width="11" height="10" rx="2" stroke="currentColor" stroke-width="1.2"/><path d="M4 1v2M9 1v2M1 5h11" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
                                    {{ date('d.m.Y', strtotime($newsDate)) }}
                                </span>
                                <h3 class="wlc-news-title">{{ \Illuminate\Support\Str::limit($newsTitle, 55, '...') }}</h3>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <div class="wlc-news-all-wrap">
                <a href="{{ route('web.allnews') }}" class="wlc-news-all-btn">
                    @lang('main.all_news')
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
        </div>
    </section>
    <!-- ═══════════════ END NEWS ═══════════════ -->
    @include('inc.contact')
    @include('inc.footer')


@endsection
@section('js')
    <script>
        // ── Category image fallback (maps broken API images to local files) ──
        var catFallbackMap = [
            { keywords: ['acoustic', 'akustik', 'wooden ceiling', 'wall cladding', 'tahta', 'agaç', 'дерев'], src: '{{ asset('storage/categories/661/akustik-22.webp') }}' },
            { keywords: ['accessor', 'aksesu', 'аксессуар', 'agraf', 'klip'], src: '{{ asset('storage/products/567/agraf.webp') }}' },
            { keywords: ['gips', 'гипс', 'plaster', 'drywall'], src: '{{ asset('storage/products/628/gips-11.webp') }}' },
            { keywords: ['lay-in', 'layin', 'лэй'], src: '{{ asset('images/products/lay-in-panel.webp') }}' },
            { keywords: ['clip', 'клип', 'klip-in'], src: '{{ asset('storage/products/556/klipinnn.webp') }}' },
            { keywords: ['profil', 'profile', 'профил', 't-bar'], src: '{{ asset('storage/products/569/t-profil.webp') }}' },
        ];
        function catImgFallback(img) {
            img.onerror = null; // prevent infinite loop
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
            if (!found) {
                img.src = '{{ asset('images/placeholders/category-wide.webp') }}';
            }
        }

        var loadingText = '{{trans("main.loading")}}';
        var sendText = '{{trans("main.send")}}';
        var button = `<a class="text-decoration-none text-white" disabled>
  <span class="spinner-border spinner-border-sm text-white" role="status" aria-hidden="true"></span>
  `+loadingText+`...
</a>`;

        const toastTrigger = document.getElementById('liveToastBtn')

        // Smooth scroll to anchor on page load (only if hash exists)
        $(document).ready(function() {
            var hash = window.location.hash;
            if (hash && hash.length > 1) {
                var target = $(hash);
                if (target.length) {
                    setTimeout(function() {
                        $('html, body').animate({
                            scrollTop: target.offset().top - 100
                        }, 800);
                    }, 100);
                }
            }
        });

        $(".contact-btn").click(function(e){

            e.preventDefault();

            var fio = $("input[name=contact_name]").val();
            var phone = $("input[name=contact_phone]").val();
            var text_body = $("textarea[name=text_body]").val();

            $('.contact-btn').html(button);

            $.ajax({
                type:'POST',
                url:"/api/feedback",
                data:{
                    name:fio,
                    phone:phone,
                    body:text_body
                },
                success:function(data){
                    $('.contact-btn').html(sendText);
                    $("input[name=contact_name]").val('');
                    $("input[name=contact_phone]").val('');
                    $("textarea[name=text_body]").val('');
                    document.getElementById('contactSuccessOverlay').classList.add('show');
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
                    return;
                }
            });

        });

    </script>

@endsection
