@extends('layouts.app')

@section('page_title', 'Kategoriýa goş')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Kategoriýa goş" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Kategoriyalar', 'url' => route('categories.index')],
            ['label' => 'Goş'],
        ]" />

        <div class="form-card-wrap">
            <div class="card">
                <form method="post" action="{{ route('categories.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <x-admin.partials.lang-tabs :locales="['tk' => 'TM', 'ru' => 'RU', 'en' => 'EN']">
                            <div class="lang-tab-panel active" data-lang-panel="tk">
                                <div class="form-group">
                                    <label for="name-tk">Ady (türkmençe)</label>
                                    <input type="text" id="name-tk"
                                        class="form-control {{ $errors->has('name_tk') ? 'is-invalid' : '' }}"
                                        name="name_tk" value="{{ old('name_tk') }}" required autocomplete="off">
                                    @error('name_tk')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="lang-tab-panel" data-lang-panel="ru">
                                <div class="form-group">
                                    <label for="name-ru">Ady (rusça) <span class="text-muted font-weight-normal">(hökman däl)</span></label>
                                    <input type="text" id="name-ru" class="form-control" name="name_ru" value="{{ old('name_ru') }}" autocomplete="off">
                                </div>
                            </div>
                            <div class="lang-tab-panel" data-lang-panel="en">
                                <div class="form-group">
                                    <label for="name-en">Ady (iňlisçe) <span class="text-muted font-weight-normal">(hökman däl)</span></label>
                                    <input type="text" id="name-en" class="form-control" name="name_en" value="{{ old('name_en') }}" autocomplete="off">
                                </div>
                            </div>
                        </x-admin.partials.lang-tabs>

                        <div class="form-group">
                            <label for="parent_id">Ene kategoriýa</label>
                            <select name="parent_id" id="parent_id" class="form-control">
                                <option value="" selected>Ene kategoriýa saýlaň (hökman däl)</option>
                                @foreach ($parent_categories as $item)
                                    <option value="{{ $item->id }}">{{ $item->name_tk }}</option>
                                @endforeach
                            </select>
                        </div>

                        <x-admin.partials.image-upload name="category_image" label="Surat" />
                    </div>

                    <div class="form-sticky-footer">
                        <a href="{{ route('categories.index') }}" class="btn btn-ghost">Yza</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-floppy-disk"></i> Ýatda sakla</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
