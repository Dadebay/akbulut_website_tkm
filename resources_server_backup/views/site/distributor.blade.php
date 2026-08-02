@extends('layouts.site')

@section('seo_title'){{ app()->getLocale() === 'ru' ? 'Дистрибьютор' : (app()->getLocale() === 'tk' ? 'Distribýutor' : 'Distributor') }}@endsection
@section('seo_description'){{ app()->getLocale() === 'ru' ? 'Официальное предложение дистрибьюторства Акбулут для рынка Казахстана. Потолочные плитки, гипсовые изделия, строительные материалы.' : (app()->getLocale() === 'tk' ? 'Gazagystan bazary üçin Akbulut distribýutorlygy teklibi.' : 'Official Akbulut distributorship offer for the Kazakhstan market.') }}@endsection

@section('content')

{{-- ══════════════════════════════════════════════
     DISTRIBUTOR LANDING PAGE
     TODO: Replace this section with the content
     from 4-landing-page-distributor.html
══════════════════════════════════════════════ --}}
<section style="min-height:60vh; display:flex; align-items:center; justify-content:center;">
    <div class="container text-center py-5">
        <h1 class="mb-4">
            {{ app()->getLocale() === 'ru' ? 'Стать дистрибьютором' : (app()->getLocale() === 'tk' ? 'Distribýutor boluň' : 'Become a Distributor') }}
        </h1>
        <p class="lead mb-5">
            {{ app()->getLocale() === 'ru'
                ? 'Присоединяйтесь к сети дистрибьюторов Акбулут в Казахстане.'
                : (app()->getLocale() === 'tk'
                    ? 'Gazagystanda Akbulut distribýutor toruна goşulyň.'
                    : 'Join the Akbulut distributor network in Kazakhstan.') }}
        </p>
        <a href="mailto:export@akbulut.info" class="btn btn-primary btn-lg">
            {{ app()->getLocale() === 'ru' ? 'Написать нам' : (app()->getLocale() === 'tk' ? 'Bize ýazyň' : 'Contact Us') }}
        </a>
    </div>
</section>

@endsection
