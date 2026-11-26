@extends('layouts.app')

@push('page_css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

@section('page_title', 'Kampaniýany üýtget')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Kampaniýany üýtget" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Anket kampaniýalary', 'url' => route('survey-campaigns.index')],
            ['label' => 'Üýtget'],
        ]" />

        <div class="form-card-wrap">
            <div class="card">
                <form method="post" action="{{ route('survey-campaigns.update', $campaign) }}" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Kampaniýanyň ady</label>
                            <input type="text" id="name" name="name"
                                class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                value="{{ old('name', $campaign->name) }}" required>
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="starts_at">Başlangyç wagty <span class="text-muted font-weight-normal">(hökman däl)</span></label>
                            <input type="text" id="starts_at" autocomplete="off" name="starts_at"
                                class="form-control {{ $errors->has('starts_at') ? 'is-invalid' : '' }}"
                                value="{{ old('starts_at', $campaign->starts_at ? $campaign->starts_at->copy()->setTimezone('Asia/Ashgabat')->format('Y-m-d H:i') : '') }}">
                            @error('starts_at')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Boş goýsaňyz, aktiw edilen badyhga başlaýar.</small>
                        </div>

                        <div class="form-group">
                            <label for="ends_at">Gutarnyk wagty <span class="text-muted font-weight-normal">(hökman däl)</span></label>
                            <input type="text" id="ends_at" autocomplete="off" name="ends_at"
                                class="form-control {{ $errors->has('ends_at') ? 'is-invalid' : '' }}"
                                value="{{ old('ends_at', $campaign->ends_at ? $campaign->ends_at->copy()->setTimezone('Asia/Ashgabat')->format('Y-m-d H:i') : '') }}">
                            @error('ends_at')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Boş goýsaňyz, siz özüňiz duruzýançaňyz dowam eder.</small>
                        </div>

                        <div class="form-group">
                            <label for="participant_limit">Gatnaşyjy limiti <span class="text-muted font-weight-normal">(hökman däl)</span></label>
                            <input type="number" id="participant_limit" name="participant_limit" min="1"
                                class="form-control {{ $errors->has('participant_limit') ? 'is-invalid' : '' }}"
                                value="{{ old('participant_limit', $campaign->participant_limit) }}">
                            @error('participant_limit')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Boş goýsaňyz, çäklendirme bolmaz. Häzirki gatnaşyjy sany: {{ $campaign->responses()->count() }}</small>
                        </div>
                    </div>

                    <div class="form-sticky-footer">
                        <a href="{{ route('survey-campaigns.index') }}" class="btn btn-ghost">Yza</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-floppy-disk"></i> Ýatda sakla</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@push('page_scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            flatpickr('#starts_at', { enableTime: true, dateFormat: 'Y-m-d H:i', time_24hr: true, altInput: true, altFormat: 'd.m.Y H:i' });
            flatpickr('#ends_at', { enableTime: true, dateFormat: 'Y-m-d H:i', time_24hr: true, altInput: true, altFormat: 'd.m.Y H:i' });
        });
    </script>
@endpush
@endsection
