@extends('layouts.app')

@section('page_title', 'Soragy üýtget')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Anket soragyny üýtget" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Anket kampaniýalary', 'url' => route('survey-campaigns.index')],
            ['label' => $question->campaign->name, 'url' => route('survey-questions.index', $question->campaign)],
            ['label' => 'Üýtget'],
        ]" />

        <div class="form-card-wrap">
            <div class="card">
                <form method="post" action="{{ route('survey-questions.update', $question->id) }}" novalidate>
                    @csrf
                    @method('put')
                    <div class="card-body">
                        <x-admin.partials.lang-tabs :locales="['tk' => 'TM', 'ru' => 'RU', 'en' => 'EN']">
                            <div class="lang-tab-panel active" data-lang-panel="tk">
                                <div class="form-group">
                                    <label for="question_tk">Sorag teksti (türkmençe)</label>
                                    <input type="text" id="question_tk" name="question_tk"
                                        class="form-control {{ $errors->has('question_tk') ? 'is-invalid' : '' }}"
                                        value="{{ old('question_tk', $question->question_tk) }}" required>
                                    @error('question_tk')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="lang-tab-panel" data-lang-panel="ru">
                                <div class="form-group">
                                    <label for="question_ru">Sorag teksti (rusça) <span class="text-muted font-weight-normal">(hökman däl)</span></label>
                                    <input type="text" id="question_ru" name="question_ru" class="form-control" value="{{ old('question_ru', $question->question_ru) }}">
                                </div>
                            </div>
                            <div class="lang-tab-panel" data-lang-panel="en">
                                <div class="form-group">
                                    <label for="question_en">Sorag teksti (iňlisçe) <span class="text-muted font-weight-normal">(hökman däl)</span></label>
                                    <input type="text" id="question_en" name="question_en" class="form-control" value="{{ old('question_en', $question->question_en) }}">
                                </div>
                            </div>
                        </x-admin.partials.lang-tabs>

                        <div class="form-group">
                            <label for="type">Görnüşi</label>
                            <select id="type" name="type" class="form-control" required>
                                <option value="yes_no" {{ old('type', $question->type) === 'yes_no' ? 'selected' : '' }}>Hawa / Ýok</option>
                                <option value="yes_no_text" {{ old('type', $question->type) === 'yes_no_text' ? 'selected' : '' }}>Hawa / Ýok + goşmaça teswir</option>
                                <option value="long_text" {{ old('type', $question->type) === 'long_text' ? 'selected' : '' }}>Uzyn jogap</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="sort_order">Tertip belgisi</label>
                            <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $question->sort_order) }}">
                        </div>

                        <div class="form-group form-check">
                            <input type="checkbox" id="is_active" name="is_active" class="form-check-input" value="1" {{ old('is_active', $question->is_active) ? 'checked' : '' }}>
                            <label for="is_active" class="form-check-label">Anketde görkezilsin (işjeň)</label>
                        </div>
                    </div>

                    <div class="form-sticky-footer">
                        <a href="{{ route('survey-questions.index', $question->campaign) }}" class="btn btn-ghost">Yza</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-floppy-disk"></i> Ýatda sakla</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
