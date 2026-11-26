@extends('layouts.app')

@section('page_title', 'Anket kampaniýalary')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Anket kampaniýalary" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Anket kampaniýalary'],
        ]">
            <x-slot:actions>
                <a href="{{ route('survey-settings.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-gear"></i> Sazlamalar
                </a>
                <a href="{{ route('survey-campaigns.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Täze kampaniýa
                </a>
            </x-slot:actions>
        </x-admin.partials.page-header>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($campaigns->isEmpty())
            <x-admin.partials.empty-state icon="fa-bullhorn" title="Heniz kampaniýa ýok"
                hint="Anketa üçin ilkinji kampaniýany dörediň." :actionUrl="route('survey-campaigns.create')"
                actionLabel="Täze kampaniýa" />
        @else
            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-hover w-100 mb-0">
                        <thead>
                            <tr>
                                <th>Ady</th>
                                <th>Ýagdaýy</th>
                                <th>Başlangyç</th>
                                <th>Gutarnyk</th>
                                <th>Gatnaşyjy</th>
                                <th>Sorag sany</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($campaigns as $campaign)
                                <tr>
                                    <td class="cell-title">{{ $campaign->name }}</td>
                                    <td>
                                        @if($campaign->is_active)
                                            <span class="badge-soft badge-soft-green">Aktiw</span>
                                        @else
                                            <span class="badge-soft badge-soft-gray">Passiw</span>
                                        @endif
                                    </td>
                                    <td>{{ $campaign->starts_at ? $campaign->starts_at->copy()->setTimezone('Asia/Ashgabat')->format('d.m.Y H:i') : '—' }}</td>
                                    <td>{{ $campaign->ends_at ? $campaign->ends_at->copy()->setTimezone('Asia/Ashgabat')->format('d.m.Y H:i') : '—' }}</td>
                                    <td>
                                        {{ $campaign->responses_count }}{{ $campaign->participant_limit ? ' / ' . $campaign->participant_limit : '' }}
                                    </td>
                                    <td>{{ $campaign->questions_count }}</td>
                                    <td class="d-flex" style="gap: 6px; justify-content: flex-end;">
                                        <a href="{{ route('survey-questions.index', $campaign) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-circle-question"></i> Soraglar
                                        </a>
                                        <a href="{{ route('survey-responses.index', $campaign) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-list-check"></i> Jogaplar
                                        </a>
                                        @if($campaign->is_active)
                                            <form method="post" action="{{ route('survey-campaigns.deactivate', $campaign) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">Duruzmak</button>
                                            </form>
                                        @else
                                            <form method="post" action="{{ route('survey-campaigns.activate', $campaign) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success">Aktiw et</button>
                                            </form>
                                        @endif
                                        <x-admin.partials.action-menu
                                            :editUrl="route('survey-campaigns.edit', $campaign)"
                                            :deleteUrl="route('survey-campaigns.destroy', $campaign)" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection
