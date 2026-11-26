@extends('layouts.app')

@section('page_title', 'Slideri üýtget')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Slideri üýtget" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Sliders', 'url' => route('sliders.index')],
            ['label' => 'Üýtget'],
        ]" />

        <div class="form-card-wrap">
            <div class="card">
                <form method="post" action="{{ route('sliders.update', $slider->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('patch')
                    <div class="card-body">
                        <x-admin.partials.lang-tabs :locales="['tk' => 'TM', 'ru' => 'RU', 'en' => 'EN']">
                            @foreach(['tk' => 'türkmençe', 'ru' => 'rusça', 'en' => 'iňlisçe'] as $code => $label)
                                <div class="lang-tab-panel {{ $code === 'tk' ? 'active' : '' }}" data-lang-panel="{{ $code }}">
                                    <div class="form-group">
                                        <label for="caption-{{ $code }}">Sözbaşy ({{ $label }})</label>
                                        <input type="text" name="caption_{{ $code }}" id="caption-{{ $code }}"
                                            class="form-control" value="{{ old('caption_' . $code, $slider->{'caption_' . $code}) }}"
                                            @if($code === 'tk') required @endif autocomplete="off">
                                    </div>
                                    <div class="form-group">
                                        <label for="desc-{{ $code }}">Beýany ({{ $label }})</label>
                                        <input type="text" name="desc_{{ $code }}" id="desc-{{ $code }}"
                                            class="form-control" value="{{ old('desc_' . $code, $slider->{'desc_' . $code}) }}"
                                            @if($code === 'tk') required @endif autocomplete="off">
                                    </div>
                                </div>
                            @endforeach
                        </x-admin.partials.lang-tabs>

                        <x-admin.partials.image-upload name="slider_image" label="Surat"
                            :current="!is_null($slider->getFirstMedia('home_sliders')) ? $slider->getFirstMedia('home_sliders')->getUrl('thumb') : null" />
                    </div>

                    <div class="form-sticky-footer">
                        <a href="{{ route('sliders.index') }}" class="btn btn-ghost">Yza</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-floppy-disk"></i> Ýatda sakla</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
