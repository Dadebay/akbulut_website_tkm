@extends('layouts.app')

@section('page_title', 'Anket soraglary')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="{{ $surveyCampaign->name }} — soraglar" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Anket kampaniýalary', 'url' => route('survey-campaigns.index')],
            ['label' => $surveyCampaign->name],
        ]">
            <x-slot:actions>
                <a href="{{ route('survey-campaigns.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left"></i> Kampaniýalar
                </a>
                <a href="{{ route('survey-questions.create', $surveyCampaign) }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Täze sorag
                </a>
            </x-slot:actions>
        </x-admin.partials.page-header>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($questions->isEmpty())
            <x-admin.partials.empty-state icon="fa-circle-question" title="Heniz sorag ýok"
                hint="Bu kampaniýa üçin ilkinji soragy goşuň." :actionUrl="route('survey-questions.create', $surveyCampaign)"
                actionLabel="Täze sorag" />
        @else
            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-hover w-100 mb-0">
                        <thead>
                            <tr>
                                <th>Sorag</th>
                                <th>Görnüşi</th>
                                <th>Tertip</th>
                                <th>Işjeň</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($questions as $question)
                                <tr>
                                    <td class="cell-title">{{ $question->question_tk }}</td>
                                    <td>
                                        @if($question->type === 'yes_no')
                                            <span class="badge-soft badge-soft-blue">Hawa / Ýok</span>
                                        @elseif($question->type === 'yes_no_text')
                                            <span class="badge-soft badge-soft-purple">Hawa / Ýok + teswir</span>
                                        @else
                                            <span class="badge-soft badge-soft-gray">Uzyn jogap</span>
                                        @endif
                                    </td>
                                    <td>{{ $question->sort_order }}</td>
                                    <td>
                                        @if($question->is_active)
                                            <span class="badge-soft badge-soft-green">Işjeň</span>
                                        @else
                                            <span class="badge-soft badge-soft-red">Öçük</span>
                                        @endif
                                    </td>
                                    <td>
                                        <x-admin.partials.action-menu
                                            :editUrl="route('survey-questions.edit', $question->id)"
                                            :deleteUrl="route('survey-questions.destroy', $question->id)" />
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
