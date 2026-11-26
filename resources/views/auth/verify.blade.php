@extends('layouts.app')

@section('page_title', 'E-poçtany tassykla')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="E-poçtany tassykla" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Tassyklama'],
        ]" />

        <div class="form-card-wrap">
            <div class="card">
                <div class="card-body">
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            Tassyklama salgysy e-poçtaňyza täzeden iberildi.
                        </div>
                    @endif

                    <p>Dowam etmezden ozal, iberilen tassyklama salgysyny e-poçtaňyzdan barlaň. Eger hat gelmedik bolsa,</p>

                    <a href="#" onclick="event.preventDefault(); document.getElementById('resend-form').submit();">
                        täzeden ibermek üçin şu ýere basyň.
                    </a>
                    <form id="resend-form" action="{{ route('verification.resend') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
