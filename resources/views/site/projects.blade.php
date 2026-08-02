@extends('layouts.site')

@section('seo_title'){{ app()->getLocale() === 'ru' ? 'Проекты' : (app()->getLocale() === 'tk' ? 'Taslamalar' : 'Projects') }}@endsection
@section('seo_description'){{ app()->getLocale() === 'ru' ? 'Галерея реализованных проектов ES Ak Bulut в Туркменистане.' : (app()->getLocale() === 'tk' ? 'ES Ak Bulut tamamlanan taslamalarynyň galereýasy.' : 'Gallery of completed ES Ak Bulut projects across Turkmenistan.') }}@endsection

@section('content')
@php $locale = app()->getLocale(); @endphp

@php
$projects = [
    [
        'img'  => 'g1.webp',
        'name' => ['tk' => ' Coworking',             'ru' => ' Coworking',                      'en' => ' Coworking'],
        'city' => ['tk' => 'Aşgabat',                         'ru' => 'Ашгабад',                                   'en' => 'Ashgabat'],
        'type' => ['tk' => 'Iş merkezi',                      'ru' => 'Деловой центр',                             'en' => 'Business Center'],
        'area' => '1 200 m²', 'year' => '2023',
        'desc' => ['tk' => 'Aşgabadyň döwrebap koworking giňişligi üçin açyk planlama we ses siňdiriji potolok sistemleri.', 'ru' => 'Современное коворкинг-пространство с акустическими потолочными системами.', 'en' => 'Modern coworking space featuring open-plan layout with acoustic ceiling systems.'],
    ],
    [
        'img'  => 'g2.webp',
        'name' => ['tk' => 'Aşgabat Mall',                    'ru' => 'Ашхабад Молл',                              'en' => 'Ashgabat Mall'],
        'city' => ['tk' => 'Aşgabat',                         'ru' => 'Ашгабад',                                   'en' => 'Ashgabat'],
        'type' => ['tk' => 'Söwda merkezi',                   'ru' => 'Торговый центр',                            'en' => 'Shopping Mall'],
        'area' => '8 500 m²', 'year' => '2022',
        'desc' => ['tk' => 'Türkmenistanyň iň uly söwda merkezlerinden biri. Lay-in we winil potolok sistemleri oturdyldy.', 'ru' => 'Один из крупнейших ТЦ Туркменистана. Lay-in и виниловые потолки.', 'en' => 'One of Turkmenistan\'s largest malls. Lay-in and vinyl ceiling systems installed.'],
    ],
    [
        'img'  => 'g3.webp',
        'name' => ['tk' => 'Arkach Işewürlik Merkezi',        'ru' => 'Бизнес-Центр Аркач',                        'en' => 'Arkach Business Center'],
        'city' => ['tk' => 'Aşgabat',                         'ru' => 'Ашгабад',                                   'en' => 'Ashgabat'],
        'type' => ['tk' => 'Ofis binasy',                     'ru' => 'Офисное здание',                            'en' => 'Office Building'],
        'area' => '3 200 m²', 'year' => '2022',
        'desc' => ['tk' => 'Köp gatly ofis binasynda Clip-in we gipskarton potolok sistemleri hünärmenlik bilen gurnalandyr.', 'ru' => 'Clip-in и гипсокартонные потолки в многоэтажном офисном центре.', 'en' => 'Clip-in and plasterboard ceiling systems across a multi-storey office tower.'],
    ],
    [
        'img'  => 'g4.webp',
        'name' => ['tk' => 'Halkara Telekeçiler Uniwersiteti', 'ru' => 'Международный университет предпринимателей', 'en' => 'Intl. Entrepreneurs University'],
        'city' => ['tk' => 'Aşgabat',                         'ru' => 'Ашгабад',                                   'en' => 'Ashgabat'],
        'type' => ['tk' => 'Bilim edarasy',                   'ru' => 'Образование',                               'en' => 'Education'],
        'area' => '2 600 m²', 'year' => '2023',
        'desc' => ['tk' => 'Täze açylan uniwersitetiň okuw zallarynda we koridorlarynda akustik we gipskarton potolok sistemleri.', 'ru' => 'Акустические и гипсокартонные потолки в учебных залах нового университета.', 'en' => 'Acoustic and plasterboard ceilings across lecture halls and corridors.'],
    ],
    [
        'img'  => 'g5.webp',
        'name' => ['tk' => 'Aý Şemaly Restaurant',           'ru' => 'Ресторан Ай Шемалы',                        'en' => 'Ay Shemaly Restaurant'],
        'city' => ['tk' => 'Aşgabat',                         'ru' => 'Ашгабад',                                   'en' => 'Ashgabat'],
        'type' => ['tk' => 'Restoran',                        'ru' => 'Ресторан',                                  'en' => 'Restaurant'],
        'area' => '750 m²', 'year' => '2023',
        'desc' => ['tk' => 'Premium restoranyň içki bezeginде altyn aksantly dekoratiw bezeg potolok sistemleri ulanyldy.', 'ru' => 'Декоративные потолки с золотыми акцентами для интерьера премиального ресторана.', 'en' => 'Decorative ceiling systems with gold accents for a premium restaurant interior.'],
    ],
    [
        'img'  => 'g6.webp',
        'name' => ['tk' => 'Türkmenbaşy Deňiz Portunyň Terminaly', 'ru' => 'Терминал Туркменбашинского порта',    'en' => 'Turkmenbashi Sea Port Terminal'],
        'city' => ['tk' => 'Türkmenbaşy',                    'ru' => 'Туркменбаши',                               'en' => 'Turkmenbashi'],
        'type' => ['tk' => 'Port terminaly',                  'ru' => 'Портовый терминал',                         'en' => 'Port Terminal'],
        'area' => '5 400 m²', 'year' => '2021',
        'desc' => ['tk' => 'Türkmenistanyň iň uly deňiz portunyň terminal binasynda uly meýdany örtýän asma potolok.', 'ru' => 'Подвесные потолки большой площади в терминале крупнейшего порта Туркменистана.', 'en' => 'Large-area suspended ceiling throughout the terminal of Turkmenistan\'s largest seaport.'],
    ],
    [
        'img'  => 'g7.webp',
        'name' => ['tk' => 'Ruhy Söwda Merkezi',             'ru' => 'ТЦ «Рухы»',                                 'en' => 'Ruhy Shopping Center'],
        'city' => ['tk' => 'Mary',                            'ru' => 'Мары',                                      'en' => 'Mary'],
        'type' => ['tk' => 'Söwda merkezi',                   'ru' => 'Торговый центр',                            'en' => 'Shopping Center'],
        'area' => '3 800 m²', 'year' => '2022',
        'desc' => ['tk' => 'Mary welaýatyndaky döwrebap söwda merkeziniň ähli gatlarynda asma potolok sistemleri.', 'ru' => 'Подвесные потолки на всех этажах современного ТЦ в Марийском велаяте.', 'en' => 'Suspended ceiling systems across all floors of a shopping center in Mary velayat.'],
    ],
    [
        'img'  => 'g8.webp',
        'name' => ['tk' => 'Gündogar Myhmanhana Toplumy',    'ru' => 'Гостиничный комплекс «Gündogar»',           'en' => 'Gundogar Hotel Complex'],
        'city' => ['tk' => 'Türkmenabat',                    'ru' => 'Туркменабад',                               'en' => 'Turkmenabat'],
        'type' => ['tk' => 'Myhmanhana',                     'ru' => 'Гостиница',                                 'en' => 'Hotel'],
        'area' => '4 100 m²', 'year' => '2022',
        'desc' => ['tk' => 'Türkmenabat şäherindäki 4 ýyldyzly myhmanhana toplumynda winil we dekoratiw potolok sistemleri.', 'ru' => 'Виниловые и декоративные потолки в 4-звёздочном отеле г. Туркменабад.', 'en' => 'Vinyl and decorative ceiling systems in a 4-star hotel complex in Turkmenabat.'],
    ],
    [
        'img'  => 'g9.webp',
        'name' => ['tk' => 'Belent Ýol Işewürlik Merkezi',   'ru' => 'Бизнес-центр «Белент Ёл»',                  'en' => 'Belent Yol Business Center'],
        'city' => ['tk' => 'Aşgabat',                        'ru' => 'Ашгабад',                                   'en' => 'Ashgabat'],
        'type' => ['tk' => 'Ofis merkezi',                   'ru' => 'Офисный центр',                             'en' => 'Office Center'],
        'area' => '2 900 m²', 'year' => '2023',
        'desc' => ['tk' => 'Aşgabadyň döwrebap iş merkezinde gipskarton we Clip-in potolok sistemleri.', 'ru' => 'Гипсокартонные и Clip-in потолки в современном деловом центре Ашхабада.', 'en' => 'Plasterboard and Clip-in ceiling systems in a modern Ashgabat business hub.'],
    ],
    [
        'img'  => 'g10.webp',
        'name' => ['tk' => 'Aşgabat Halkara Howa Menzili',  'ru' => 'Международный аэропорт Ашхабата',           'en' => 'Ashgabat International Airport'],
        'city' => ['tk' => 'Aşgabat',                        'ru' => 'Ашгабад',                                   'en' => 'Ashgabat'],
        'type' => ['tk' => 'Howa menzili',                   'ru' => 'Аэропорт',                                  'en' => 'Airport'],
        'area' => '12 000 m²', 'year' => '2020',
        'desc' => ['tk' => 'Türkmenistanyň baş howa menziliniň terminal binasynda metal potolok sistemleri.', 'ru' => 'Металлические потолки в терминале главного аэропорта Туркменистана.', 'en' => 'Large-span metal ceiling systems throughout the main international airport terminal.'],
    ],
    [
        'img'  => 'g11.webp',
        'name' => ['tk' => 'Galkynyş Medeni Merkezi',        'ru' => 'Культурный центр «Галкыныш»',               'en' => 'Galkynysh Cultural Center'],
        'city' => ['tk' => 'Daşoguz',                        'ru' => 'Дашогуз',                                   'en' => 'Dashoguz'],
        'type' => ['tk' => 'Medeni merkez',                  'ru' => 'Культурный центр',                          'en' => 'Cultural Center'],
        'area' => '2 200 m²', 'year' => '2021',
        'desc' => ['tk' => 'Daşoguz welaýatyndaky medeni merkeziň konsert we sergi zallarynda akustik potolok.', 'ru' => 'Акустические потолки в концертных залах культурного центра Дашогузского велаята.', 'en' => 'Acoustic ceiling systems in concert and exhibition halls of the Dashoguz cultural center.'],
    ],
    [
        'img'  => 'g12.webp',
        'name' => ['tk' => 'Altyn Asyr Söwda Merkezi',       'ru' => 'ТЦ «Алтын Асыр»',                          'en' => 'Altyn Asyr Shopping Mall'],
        'city' => ['tk' => 'Balkanabat',                     'ru' => 'Балканабад',                                'en' => 'Balkanabad'],
        'type' => ['tk' => 'Söwda merkezi',                  'ru' => 'Торговый центр',                            'en' => 'Shopping Mall'],
        'area' => '3 100 m²', 'year' => '2022',
        'desc' => ['tk' => 'Balkanabat şäheriniň iri söwda merkezinde asma potolok we gipskarton bölüji diwarlary.', 'ru' => 'Подвесные потолки и перегородки в крупном ТЦ г. Балканабад.', 'en' => 'Suspended ceiling and plasterboard partitions in Balkanabad\'s major shopping center.'],
    ],
    ['img'=>'g13.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g14.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g15.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g16.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g17.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g18.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g19.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g20.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g21.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g22.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g23.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g24.webp','name'=>['tk'=>'Musetti Kafesi','ru'=>'Кафе Musetti','en'=>'Musetti Cafe'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Restoran / Kafe','ru'=>'Ресторан / Кафе','en'=>'Restaurant / Cafe'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Musetti kafesinde açyk penjireli kafe giňişliginde Clip-in metal potolok sistemleri.','ru'=>'Металлические потолки Clip-in в открытом пространстве кафе Musetti.','en'=>'Clip-in metal ceiling systems in the open-plan Musetti cafe space.']],
    ['img'=>'g25.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g26.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g27.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g28.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g29.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g30.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g31.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g32.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g33.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g34.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g35.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g36.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g37.webp','name'=>['tk'=>'Musetti Kafesi','ru'=>'Кафе Musetti','en'=>'Musetti Cafe'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Restoran / Kafe','ru'=>'Ресторан / Кафе','en'=>'Restaurant / Cafe'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Musetti kafesinde metal potolok sistemleri.','ru'=>'Металлические потолки в кафе Musetti.','en'=>'Metal ceiling systems in Musetti cafe.']],
    ['img'=>'g38.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g39.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g40.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g41.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные sistemы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g42.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g43.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g44.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
    ['img'=>'g45.webp','name'=>['tk'=>'Akbulut','ru'=>'Акбулут','en'=>'Akbulut'],'city'=>['tk'=>'Aşgabat','ru'=>'Ашгабад','en'=>'Ashgabat'],'type'=>['tk'=>'Potolok sistemleri','ru'=>'Потолочные системы','en'=>'Ceiling Systems'],'area'=>'—','year'=>'2024','desc'=>['tk'=>'Akbulut potolok sistemleri.','ru'=>'Потолочные системы Акбулут.','en'=>'Akbulut ceiling systems.']],
];
@endphp

{{-- ══ HERO ══ --}}
<section class="gal-hero">
    <div class="gal-hero-bg"></div>
    <div class="container">
        <div class="gal-hero-inner">
            <span class="gal-hero-badge">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                {{ $locale === 'ru' ? 'Портфолио' : ($locale === 'tk' ? 'Portfolio' : 'Portfolio') }}
            </span>
            <h1 class="gal-hero-title">
                {{ $locale === 'ru' ? 'Наши проекты' : ($locale === 'tk' ? 'Taslamalarymyz' : 'Our Projects') }}
            </h1>
            <p class="gal-hero-sub">{{ count($projects) }} {{ $locale === 'ru' ? 'реализованных объектов' : ($locale === 'tk' ? 'tamamlanan taslama' : 'completed projects') }}</p>
        </div>
    </div>
</section>

{{-- ══ MASONRY GALLERY ══ --}}
<section class="gal-section">
    <div class="gal-masonry" id="galMasonry">
        @foreach($projects as $i => $p)
        <div class="gal-card"
             data-index="{{ $i }}"
             data-name="{{ $p['name'][$locale] ?? $p['name']['en'] }}"
             data-city="{{ $p['city'][$locale] ?? $p['city']['en'] }}"
             data-type="{{ $p['type'][$locale] ?? $p['type']['en'] }}"
             data-area="{{ $p['area'] }}"
             data-year="{{ $p['year'] }}"
             data-desc="{{ $p['desc'][$locale] ?? $p['desc']['en'] }}"
             data-img="{{ asset('images/gallery/' . $p['img']) }}"
             data-num="{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}">
            @if($i < 6)
            <img src="{{ asset('images/gallery/' . $p['img']) }}"
                 alt="{{ $p['name'][$locale] ?? $p['name']['en'] }}"
                 loading="eager"
                 class="gal-card__img">
            @else
            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1 1'%3E%3C/svg%3E"
                 data-src="{{ asset('images/gallery/' . $p['img']) }}"
                 alt="{{ $p['name'][$locale] ?? $p['name']['en'] }}"
                 loading="lazy"
                 class="gal-card__img lazy-img">
            @endif
            <div class="gal-card__hover">
                <div class="gal-card__info">
                    <span class="gal-card__num">{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="gal-card__name">{{ $p['name'][$locale] ?? $p['name']['en'] }}</span>
                    <span class="gal-card__city">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        {{ $p['city'][$locale] ?? $p['city']['en'] }}
                    </span>
                </div>
                <div class="gal-card__zoom">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- ══ LIGHTBOX DIALOG ══ --}}
<div class="lb-backdrop" id="lbBackdrop"></div>
<div class="lb-dialog" id="lbDialog" role="dialog" aria-modal="true" aria-label="Project detail">
    <button class="lb-close" id="lbClose" aria-label="Close">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>

    <button class="lb-nav lb-nav--prev" id="lbPrev" aria-label="Previous">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
    </button>
    <button class="lb-nav lb-nav--next" id="lbNext" aria-label="Next">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
    </button>

    <div class="lb-inner">
        <div class="lb-img-side">
            <div class="lb-img-wrap">
                <div class="lb-spinner" id="lbSpinner">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.6)" stroke-width="2"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
                </div>
                <img src="" alt="" id="lbImg" class="lb-img">
            </div>
        </div>
        <div class="lb-info-side">
            <div class="lb-meta">
                <span class="lb-num" id="lbNum"></span>
                <span class="lb-type" id="lbType"></span>
                <span class="lb-year" id="lbYear"></span>
            </div>
            <h2 class="lb-name" id="lbName"></h2>
            <div class="lb-city" id="lbCity">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span id="lbCityText"></span>
            </div>
            <p class="lb-desc" id="lbDesc"></p>
            <div class="lb-counter">
                <span id="lbCounterCur">1</span> / <span id="lbCounterTotal">{{ count($projects) }}</span>
            </div>
        </div>
    </div>
</div>

@include('inc.contact')
@include('inc.footer')

@endsection

@section('css')
<style>
/* ══ TOKENS ══ */
:root {
    --brand: #0a529e;
    --brand-mid: #1271cc;
}

/* ══ HERO ══ */
.gal-hero {
    position: relative;
    padding: 90px 0 60px;
    background: linear-gradient(150deg, #06102a 0%, #0e1e40 60%, #0a1830 100%);
    overflow: hidden;
}
.gal-hero-bg {
    position: absolute; inset: 0;
    background:
        radial-gradient(circle at 80% 20%, rgba(18,113,204,.2) 0%, transparent 50%),
        radial-gradient(circle at 10% 80%, rgba(10,82,158,.12) 0%, transparent 45%);
    pointer-events: none;
}
.gal-hero-inner { position: relative; max-width: 600px; }
.gal-hero-badge {
    display: inline-flex; align-items: center; gap: 7px;
    background: rgba(18,113,204,.2);
    border: 1px solid rgba(255,255,255,.12);
    color: rgba(255,255,255,.7);
    font-size: .68rem; font-weight: 700; letter-spacing: 2.5px;
    text-transform: uppercase; padding: 7px 18px; border-radius: 50px;
    margin-bottom: 20px;
}
.gal-hero-title {
    font-size: clamp(2rem, 5vw, 3.4rem);
    font-weight: 900; color: #fff;
    line-height: 1.05; margin: 0 0 12px; letter-spacing: -.5px;
}
.gal-hero-sub {
    font-size: 1rem; color: rgba(255,255,255,.45); margin: 0;
}

/* ══ MASONRY GALLERY ══ */
.gal-section {
    background: #0d1828;
    padding: 40px 0 80px;
}
.gal-masonry {
    columns: 4;
    column-gap: 8px;
    padding: 0 24px;
    max-width: 1400px;
    margin: 0 auto;
}
@media (max-width: 1199px) { .gal-masonry { columns: 3; } }
@media (max-width: 767px)  { .gal-masonry { columns: 2; column-gap: 6px; padding: 0 12px; } }
@media (max-width: 480px)  { .gal-masonry { columns: 2; column-gap: 4px; padding: 0 8px; } }

.gal-card__img {
    opacity: 0;
    transition: opacity 0.5s ease;
}
.gal-card__img.is-loaded {
    opacity: 1;
}
.gal-card__img.lazy-img {
    background: linear-gradient(135deg, #1a2a40 25%, #1e3050 50%, #1a2a40 75%);
    background-size: 200% 100%;
    animation: shimmer 1.4s infinite;
}
@keyframes shimmer {
    0%   { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

.gal-card {
    position: relative;
    display: block;
    break-inside: avoid;
    margin-bottom: 8px;
    border-radius: 12px;
    overflow: hidden;
    cursor: pointer;
    background: #111c2e;
}
.gal-card__img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform .55s cubic-bezier(.25,.46,.45,.94);
}
.gal-card:hover .gal-card__img { transform: scale(1.06); }

.gal-card__hover {
    position: absolute; inset: 0;
    background: linear-gradient(0deg, rgba(4,12,35,.9) 0%, rgba(4,12,35,.2) 55%, transparent 100%);
    display: flex; flex-direction: column;
    justify-content: space-between;
    padding: 14px;
    opacity: 0;
    transition: opacity .28s ease;
}
.gal-card:hover .gal-card__hover { opacity: 1; }

.gal-card__info {
    display: flex; flex-direction: column; gap: 3px;
    margin-top: auto;
}
.gal-card__num {
    font-size: .6rem; font-weight: 800;
    color: rgba(255,255,255,.4); letter-spacing: 2px;
}
.gal-card__name {
    font-size: clamp(.78rem, 1.2vw, .95rem);
    font-weight: 700; color: #fff; line-height: 1.25;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.gal-card__city {
    font-size: .72rem; color: rgba(255,255,255,.5);
    display: flex; align-items: center; gap: 3px;
}
.gal-card__zoom {
    position: absolute; top: 12px; right: 12px;
    width: 34px; height: 34px; border-radius: 50%;
    background: rgba(255,255,255,.15);
    backdrop-filter: blur(6px);
    display: flex; align-items: center; justify-content: center;
    color: #fff;
    transform: scale(0.7);
    transition: transform .25s, background .25s;
}
.gal-card:hover .gal-card__zoom {
    transform: scale(1);
    background: rgba(18,113,204,.7);
}

/* ══ BACKDROP ══ */
.lb-backdrop {
    display: none;
    position: fixed; inset: 0; z-index: 1000;
    background: rgba(4,10,28,.88);
    backdrop-filter: blur(8px);
}
.lb-backdrop.is-open { display: block; }

/* ══ DIALOG ══ */
.lb-dialog {
    display: none;
    position: fixed;
    inset: 0; z-index: 1001;
    align-items: center; justify-content: center;
    padding: 16px;
}
.lb-dialog.is-open { display: flex; }

.lb-close {
    position: fixed; top: 20px; right: 24px;
    width: 42px; height: 42px; border-radius: 50%;
    background: rgba(255,255,255,.1);
    backdrop-filter: blur(6px);
    border: none; color: #fff;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; z-index: 10;
    transition: background .2s, transform .2s;
}
.lb-close:hover { background: rgba(255,255,255,.2); transform: scale(1.1); }

.lb-nav {
    position: fixed; top: 50%; transform: translateY(-50%);
    width: 48px; height: 48px; border-radius: 50%;
    background: rgba(255,255,255,.1);
    backdrop-filter: blur(6px);
    border: none; color: #fff;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; z-index: 10;
    transition: background .2s, transform .22s;
}
.lb-nav:hover { background: rgba(18,113,204,.6); }
.lb-nav--prev { left: 16px; }
.lb-nav--next { right: 16px; }
.lb-nav--prev:hover { transform: translateY(-50%) translateX(-2px); }
.lb-nav--next:hover { transform: translateY(-50%) translateX(2px); }

@media (max-width: 767px) {
    .lb-nav--prev { left: 6px; }
    .lb-nav--next { right: 6px; }
}

.lb-inner {
    display: flex;
    width: 100%;
    max-width: 1080px;
    max-height: calc(100vh - 40px);
    background: #0d1828;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 40px 120px rgba(0,0,0,.7);
}
@media (max-width: 767px) {
    .lb-inner { flex-direction: column; border-radius: 16px; max-height: calc(100dvh - 24px); }
}

/* Image side */
.lb-img-side {
    flex: 1.4;
    min-width: 0;
    position: relative;
    background: #060e1e;
    overflow: hidden;
    cursor: zoom-in;
}
.lb-img-side.is-zoomed { cursor: zoom-out; }
.lb-img-wrap {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    min-height: 280px;
    overflow: hidden;
}
.lb-spinner {
    position: absolute;
    display: flex; align-items: center; justify-content: center;
    animation: lb-spin 1s linear infinite;
    z-index: 2;
}
@keyframes lb-spin { to { transform: rotate(360deg); } }
.lb-img {
    width: 100%; height: 100%;
    object-fit: cover; display: block;
    transition: opacity .3s ease, transform .4s cubic-bezier(.25,.46,.45,.94);
    transform-origin: center center;
    will-change: transform;
}
.lb-img.is-loading { opacity: 0; }
.lb-img-side.is-zoomed .lb-img { transform: scale(2); }
@media (max-width: 767px) {
    .lb-img-side { flex: none; height: 260px; }
}

/* Info side */
.lb-info-side {
    flex: 1;
    min-width: 0;
    padding: 36px 32px;
    display: flex; flex-direction: column;
    overflow-y: auto;
}
@media (max-width: 767px) {
    .lb-info-side { padding: 20px 20px 24px; flex: none; }
}

.lb-meta {
    display: flex; align-items: center; gap: 8px;
    margin-bottom: 16px; flex-wrap: wrap;
}
.lb-num {
    font-size: .62rem; font-weight: 800;
    color: rgba(255,255,255,.3); letter-spacing: 2px;
}
.lb-type {
    background: rgba(18,113,204,.25);
    color: rgba(255,255,255,.7);
    font-size: .65rem; font-weight: 700;
    letter-spacing: 1.5px; text-transform: uppercase;
    padding: 3px 10px; border-radius: 50px;
}
.lb-year {
    font-size: .75rem; color: rgba(255,255,255,.4);
    margin-left: auto; font-weight: 600;
}
.lb-name {
    font-size: clamp(1.1rem, 2.5vw, 1.55rem);
    font-weight: 800; color: #fff;
    margin: 0 0 10px; line-height: 1.2; letter-spacing: -.2px;
}
.lb-city {
    display: flex; align-items: center; gap: 5px;
    color: var(--brand-mid); font-size: .82rem; font-weight: 600;
    margin-bottom: 18px;
}
.lb-desc {
    font-size: .9rem; color: rgba(255,255,255,.5);
    line-height: 1.7; margin: 0 0 24px; flex: 1;
}
.lb-stats {
    display: flex; align-items: center; gap: 24px; margin-bottom: 20px;
}
.lb-stat {
    display: flex; flex-direction: column; gap: 3px;
}
.lb-stat-divider {
    width: 1px; height: 36px;
    background: rgba(255,255,255,.15);
    flex-shrink: 0;
}
.lb-stat__val {
    font-size: 1.15rem; font-weight: 800;
    color: #fff; line-height: 1;
}
.lb-stat__label {
    font-size: .65rem; font-weight: 700;
    color: rgba(255,255,255,.35);
    text-transform: uppercase; letter-spacing: 1px;
}
.lb-counter {
    font-size: .78rem; color: rgba(255,255,255,.3);
    font-weight: 600; margin-top: auto;
    padding-top: 16px;
    border-top: 1px solid rgba(255,255,255,.08);
}
</style>
@endsection

@section('js')
<script>
(function () {
    var cards   = Array.from(document.querySelectorAll('.gal-card'));
    var backdrop = document.getElementById('lbBackdrop');
    var dialog   = document.getElementById('lbDialog');
    var lbImg    = document.getElementById('lbImg');
    var lbSpinner = document.getElementById('lbSpinner');
    var lbNum    = document.getElementById('lbNum');
    var lbName   = document.getElementById('lbName');
    var lbType   = document.getElementById('lbType');
    var lbYear   = document.getElementById('lbYear');
    var lbCityText = document.getElementById('lbCityText');
    var lbDesc   = document.getElementById('lbDesc');
    var lbCounterCur = document.getElementById('lbCounterCur');
    var lbClose  = document.getElementById('lbClose');
    var lbPrev   = document.getElementById('lbPrev');
    var lbNext   = document.getElementById('lbNext');
    var lbImgSide = document.querySelector('.lb-img-side');
    var current  = 0;
    var zoomed   = false;

    function open(idx) {
        current = idx;
        var d = cards[idx].dataset;
        lbNum.textContent   = d.num;
        lbName.textContent  = d.name;
        lbType.textContent  = d.type;
        lbYear.textContent  = d.year;
        lbCityText.textContent = d.city + ', {{ $locale === "ru" ? "Туркменистан" : ($locale === "tk" ? "Türkmenistan" : "Turkmenistan") }}';
        lbDesc.textContent  = d.desc;
        lbCounterCur.textContent = idx + 1;

        lbImg.classList.add('is-loading');
        lbSpinner.style.display = 'flex';
        lbImg.onload = function () {
            lbSpinner.style.display = 'none';
            lbImg.classList.remove('is-loading');
        };
        lbImg.onerror = function () {
            lbSpinner.style.display = 'none';
            lbImg.classList.remove('is-loading');
        };
        lbImg.src = d.img;
        lbImg.alt = d.name;

        backdrop.classList.add('is-open');
        dialog.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    function close() {
        backdrop.classList.remove('is-open');
        dialog.classList.remove('is-open');
        document.body.style.overflow = '';
        lbImg.src = '';
        unzoom();
    }

    function unzoom() {
        zoomed = false;
        lbImgSide.classList.remove('is-zoomed');
        lbImg.style.transformOrigin = 'center center';
    }

    function goTo(idx) {
        open((idx + cards.length) % cards.length);
    }

    cards.forEach(function (card, i) {
        card.addEventListener('click', function () { open(i); });
    });

    lbClose.addEventListener('click', close);
    backdrop.addEventListener('click', close);
    dialog.addEventListener('click', function (e) {
        if (!e.target.closest('.lb-inner') && !e.target.closest('.lb-nav') && !e.target.closest('.lb-close')) close();
    });
    lbPrev.addEventListener('click', function () { unzoom(); goTo(current - 1); });
    lbNext.addEventListener('click', function () { unzoom(); goTo(current + 1); });

    // Zoom on image click
    lbImgSide.addEventListener('click', function (e) {
        if (zoomed) {
            unzoom();
        } else {
            zoomed = true;
            lbImgSide.classList.add('is-zoomed');
            var rect = lbImgSide.getBoundingClientRect();
            var ox = ((e.clientX - rect.left) / rect.width * 100).toFixed(1) + '%';
            var oy = ((e.clientY - rect.top)  / rect.height * 100).toFixed(1) + '%';
            lbImg.style.transformOrigin = ox + ' ' + oy;
        }
    });

    // Move zoom origin with mouse while zoomed
    lbImgSide.addEventListener('mousemove', function (e) {
        if (!zoomed) return;
        var rect = lbImgSide.getBoundingClientRect();
        var ox = ((e.clientX - rect.left) / rect.width * 100).toFixed(1) + '%';
        var oy = ((e.clientY - rect.top)  / rect.height * 100).toFixed(1) + '%';
        lbImg.style.transformOrigin = ox + ' ' + oy;
    });

    document.addEventListener('keydown', function (e) {
        if (!dialog.classList.contains('is-open')) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft')  goTo(current - 1);
        if (e.key === 'ArrowRight') goTo(current + 1);
    });

    // Touch swipe
    var touchStartX = 0;
    dialog.addEventListener('touchstart', function (e) { touchStartX = e.touches[0].clientX; }, { passive: true });
    dialog.addEventListener('touchend', function (e) {
        var dx = e.changedTouches[0].clientX - touchStartX;
        if (Math.abs(dx) > 50) goTo(current + (dx < 0 ? 1 : -1));
    });
})();

// ── Fade-in for already-loaded eager images ──────────────────────
(function () {
    document.querySelectorAll('.gal-card__img:not(.lazy-img)').forEach(function (img) {
        if (img.complete && img.naturalWidth > 0) {
            img.classList.add('is-loaded'); // cached — show instantly
        } else {
            img.addEventListener('load', function () { img.classList.add('is-loaded'); });
        }
    });
})();

// ── Intersection Observer lazy loading ──────────────────────────
(function () {
    var lazyImgs = document.querySelectorAll('img.lazy-img[data-src]');
    if (!lazyImgs.length) return;

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                var img = entry.target;
                img.addEventListener('load', function () {
                    img.classList.remove('lazy-img');
                    img.classList.add('is-loaded');
                }, { once: true });
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                // Already in browser cache — complete fires synchronously, no shimmer needed
                if (img.complete && img.naturalWidth > 0) {
                    img.classList.remove('lazy-img');
                    img.classList.add('is-loaded');
                }
                observer.unobserve(img);
            });
        }, { rootMargin: '300px 0px' });

        lazyImgs.forEach(function (img) { observer.observe(img); });
    } else {
        lazyImgs.forEach(function (img) {
            img.src = img.dataset.src;
            img.removeAttribute('data-src');
            img.classList.remove('lazy-img');
            img.classList.add('is-loaded');
        });
    }
})();
</script>
@endsection
