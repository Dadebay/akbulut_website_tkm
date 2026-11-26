@extends('layouts.app')

@section('page_title', 'Suraty üýtget')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Suraty üýtget" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Gallereya', 'url' => route('galleries.index')],
            ['label' => 'Üýtget'],
        ]" />

        <div class="form-card-wrap">
            <div class="card">
                <form method="post" action="{{ route('galleries.update', $gallery->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('patch')
                    <div class="card-body">
                        <x-admin.partials.lang-tabs :locales="['tk' => 'TM', 'ru' => 'RU', 'en' => 'EN']">
                            <div class="lang-tab-panel active" data-lang-panel="tk">
                                <div class="form-group">
                                    <label for="caption-tk">Ýazgy (türkmençe)</label>
                                    <input type="text" id="caption-tk"
                                        class="form-control {{ $errors->has('caption_tk') ? 'is-invalid' : '' }}"
                                        name="caption_tk" value="{{ old('caption_tk', $gallery->getCaptionTranslationAttr('tk')) }}" autocomplete="off">
                                    @error('caption_tk')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="lang-tab-panel" data-lang-panel="ru">
                                <div class="form-group">
                                    <label for="caption-ru">Ýazgy (rusça)</label>
                                    <input type="text" id="caption-ru" class="form-control" name="caption_ru"
                                        value="{{ old('caption_ru', $gallery->getCaptionTranslationAttr('ru')) }}" autocomplete="off">
                                </div>
                            </div>
                            <div class="lang-tab-panel" data-lang-panel="en">
                                <div class="form-group">
                                    <label for="caption-en">Ýazgy (iňlisçe)</label>
                                    <input type="text" id="caption-en" class="form-control" name="caption_en"
                                        value="{{ old('caption_en', $gallery->getCaptionTranslationAttr('en')) }}" autocomplete="off">
                                </div>
                            </div>
                        </x-admin.partials.lang-tabs>

                        <x-admin.partials.image-upload name="gallery_image" label="Surat"
                            :current="!is_null($gallery->getFirstMedia('galleries')) ? $gallery->getFirstMedia('galleries')->getUrl('thumb') : null" />
                    </div>

                    <div class="form-sticky-footer">
                        <a href="{{ route('galleries.index') }}" class="btn btn-ghost">Yza</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-floppy-disk"></i> Ýatda sakla</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
