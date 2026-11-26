@extends('layouts.site')

@php
    $locale = app()->getLocale();
    $isRu = $locale === 'ru';
    $isTk = $locale === 'tk';
@endphp

@section('seo_title')
    {{ $isRu ? 'Поиск: '.e($query) : ($isTk ? 'Gözleg: '.e($query) : 'Search: '.e($query)) }} | Akbulut
@endsection

@section('seo_description')
    {{ $isRu ? 'Результаты поиска «'.e($query).'» — ES Ak Bulut.' : ($isTk ? '«'.e($query).'» gözleg netijeleri — ES Ak Bulut.' : 'Search results for "'.e($query).'" — ES Ak Bulut.') }}
@endsection

@section('css')
<style>
    /* ── Search Results Page ── */
    .sr-hero {
        background: linear-gradient(135deg, #0a529e 0%, #1976d2 100%);
        padding: 48px 0 40px;
        margin-bottom: 48px;
    }
    .sr-hero__label {
        display: inline-block;
        background: rgba(255,255,255,0.15);
        color: #fff;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 5px 14px;
        border-radius: 20px;
        margin-bottom: 14px;
    }
    .sr-hero__title {
        color: #fff;
        font-size: 2rem;
        font-weight: 800;
        margin: 0 0 20px;
    }
    .sr-hero__title em { font-style: normal; color: #ffd740; }
    .sr-form {
        display: flex;
        max-width: 600px;
        gap: 0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(0,0,0,0.18);
    }
    .sr-form__input {
        flex: 1;
        border: none !important;
        padding: 15px 20px;
        font-size: 1rem;
        outline: none !important;
        box-shadow: none !important;
        background: #fff !important;
        color: #1a2340 !important;
        -webkit-text-fill-color: #1a2340 !important;
    }
    .sr-form__input::placeholder { color: #9aa3b2 !important; opacity: 1; }
    .sr-form__input:focus { color: #1a2340 !important; background: #fff !important; }
    .sr-form__btn {
        background: #ffd740;
        border: none;
        padding: 0 24px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 0.92rem;
        font-weight: 700;
        color: #0a529e;
        transition: background 0.2s;
    }
    .sr-form__btn:hover { background: #ffcd2e; }
    .sr-meta {
        font-size: 0.88rem;
        color: #6b7a9a;
        margin-bottom: 28px;
    }
    .sr-meta strong { color: #1a2340; }
    .sr-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        margin-bottom: 60px;
    }
    @media (max-width: 1199px) { .sr-grid { grid-template-columns: repeat(3,1fr); } }
    @media (max-width: 767px)  { .sr-grid { grid-template-columns: repeat(2,1fr); } }
    @media (max-width: 479px)  { .sr-grid { grid-template-columns: 1fr; } }
    .sr-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(10,82,158,0.08);
        display: flex;
        flex-direction: column;
        transition: transform 0.24s ease, box-shadow 0.24s ease;
        text-decoration: none;
        color: inherit;
    }
    .sr-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 40px rgba(10,82,158,0.16);
        color: inherit;
    }
    .sr-card__thumb {
        aspect-ratio: 1/1;
        overflow: hidden;
        background: #f0f5ff;
    }
    .sr-card__thumb img {
        width: 100%; height: 100%;
        object-fit: cover;
        transition: transform 0.36s ease;
    }
    .sr-card:hover .sr-card__thumb img { transform: scale(1.06); }
    .sr-card__body {
        padding: 14px 16px 16px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .sr-card__name {
        font-size: 0.92rem;
        font-weight: 700;
        color: #1a2340;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        flex: 1;
    }
    .sr-card__link {
        margin-top: 10px;
        font-size: 0.78rem;
        font-weight: 700;
        color: #0a529e;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .sr-empty {
        text-align: center;
        padding: 60px 20px;
        color: #9aa3b2;
    }
    .sr-empty svg { margin-bottom: 16px; opacity: 0.4; display: block; margin-left: auto; margin-right: auto; }
    .sr-empty h3 { font-size: 1.2rem; color: #4a5568; margin-bottom: 8px; }
    .sr-empty p  { font-size: 0.92rem; }
    .sr-breadcrumb {
        margin-top: 14px;
        font-size: 0.88rem;
        color: rgba(255,255,255,0.7);
    }
    .sr-breadcrumb a { color: rgba(255,255,255,0.85); text-decoration: none; }
    .sr-breadcrumb a:hover { color: #fff; }
    .sr-breadcrumb .sep { margin: 0 8px; }
</style>
@endsection

@section('content')

<div class="sr-hero">
    <div class="container">
        <div class="sr-hero__label">
            {{ $isRu ? 'Поиск' : ($isTk ? 'Gözleg' : 'Search') }}
        </div>
        <h1 class="sr-hero__title">
            @if($query)
                @if($isRu)«<em>{{ e($query) }}</em>» — результаты поиска
                @elseif($isTk)«<em>{{ e($query) }}</em>» — gözleg netijeleri
                @else«<em>{{ e($query) }}</em>» — search results
                @endif
            @else
                {{ $isRu ? 'Поиск товаров' : ($isTk ? 'Önüm gözlegi' : 'Product Search') }}
            @endif
        </h1>

        <form action="{{ route('web.search') }}" method="GET" class="sr-form" role="search">
            <input
                class="sr-form__input"
                type="search"
                name="q"
                value="{{ e($query) }}"
                placeholder="{{ $isRu ? 'Поиск товаров...' : ($isTk ? 'Önüm gözlegi...' : 'Search products...') }}"
                autocomplete="off"
                aria-label="@lang('main.search')"
            >
            <button type="submit" class="sr-form__btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                {{ $isRu ? 'Найти' : ($isTk ? 'Tap' : 'Search') }}
            </button>
        </form>

        <div class="sr-breadcrumb">
            <a href="{{ url('/') }}">{{ $isRu ? 'Главная' : ($isTk ? 'Baş sahypa' : 'Home') }}</a>
            <span class="sep">›</span>
            <span>{{ $isRu ? 'Поиск' : ($isTk ? 'Gözleg' : 'Search') }}</span>
        </div>
    </div>
</div>

<div class="container" style="min-height:50vh;">

    @if($query)
        <p class="sr-meta">
            @if($isRu)
                Найдено <strong>{{ $results->count() }}</strong> товаров по запросу «<strong>{{ e($query) }}</strong>»
            @elseif($isTk)
                «<strong>{{ e($query) }}</strong>» boýunça <strong>{{ $results->count() }}</strong> önüm tapyldy
            @else
                Found <strong>{{ $results->count() }}</strong> products for «<strong>{{ e($query) }}</strong>»
            @endif
        </p>
    @endif

    @if($results->isNotEmpty())
        <div class="sr-grid">
            @foreach($results as $item)
                @php
                    $item    = is_array($item) ? (object)$item : $item;
                    $pName   = $item->name ?? '';
                    $pPhotos = is_array($item->photos ?? null) ? (object)$item->photos : ($item->photos ?? null);
                    $pImage  = is_object($pPhotos) ? ($pPhotos->thumb ?? $pPhotos->original ?? asset('images/placeholder.webp')) : asset('images/placeholder.webp');
                    $catId   = $item->category_id ?? null;
                @endphp
                <a class="sr-card" href="{{ route('category.products', ['category_id' => $catId]) }}">
                    <div class="sr-card__thumb">
                        <img src="{{ $pImage }}" alt="{{ e($pName) }}" loading="lazy">
                    </div>
                    <div class="sr-card__body">
                        <div class="sr-card__name">{{ $pName }}</div>
                        <span class="sr-card__link">
                            {{ $isRu ? 'Перейти' : ($isTk ? 'Geçmek' : 'View') }}
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>

    @elseif($query)
        <div class="sr-empty">
            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <h3>
                @if($isRu)По запросу «{{ e($query) }}» ничего не найдено
                @elseif($isTk)«{{ e($query) }}» boýunça netije tapylmady
                @else No results found for "{{ e($query) }}"
                @endif
            </h3>
            <p>
                @if($isRu)Попробуйте другой запрос или <a href="{{ route('category.products') }}">просмотрите все товары</a>.
                @elseif($isTk)Başga söz bilen synanşyň ýa-da <a href="{{ route('category.products') }}">ähli önümlere</a> serediň.
                @else Try a different search or <a href="{{ route('category.products') }}">browse all products</a>.
                @endif
            </p>
        </div>
    @endif

</div>

@include('inc.footer')

@endsection
