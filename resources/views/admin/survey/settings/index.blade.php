@extends('layouts.app')

@section('page_title', 'Anket sazlamalary')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Anket sazlamalary" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Anket kampaniýalary', 'url' => route('survey-campaigns.index')],
            ['label' => 'Sazlamalar'],
        ]" />

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0"><i class="fas fa-shield-halved"></i> Kim girip bilýär?</h6>
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('survey-settings.update') }}" class="d-flex align-items-end" style="gap: 12px; flex-wrap: wrap;">
                    @csrf
                    <div class="form-group mb-0" style="flex: 1; min-width: 280px;">
                        <label for="allowed_subnets">Rugsat berilen IP / tor (otur bilen aýyryň)</label>
                        <input type="text" id="allowed_subnets" name="allowed_subnets"
                            class="form-control {{ $errors->has('allowed_subnets') ? 'is-invalid' : '' }}"
                            value="{{ old('allowed_subnets', $allowedSubnets) }}"
                            placeholder="172.16.14.0/24,95.85.115.82">
                        @error('allowed_subnets')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <small class="text-muted d-block mt-1">
                            Mysal: <code>172.16.14.0/24</code> (tutuş tor), ýa-da tek IP: <code>95.85.115.82</code>.
                            Birden köp bolsa otur bilen aýyryň. Şu sanawyň daşyndaky IP'ler <code>/anketa</code>
                            sahypasyny asla göremez (404). Bu sazlama ähli kampaniýalar üçin umumydyr.
                        </small>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-floppy-disk"></i> Ýatda sakla
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
