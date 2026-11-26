@extends('layouts.app')

@section('page_title', 'Anket jogaplary')

@push('page_css')
    <style>
        .timeline-item {
            border: 1px solid #eceff5;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(15, 40, 100, 0.05);
            background: #fff;
            color: #495057;
            margin-left: 0;
            margin-right: 0;
            margin-top: 0;
            padding: 0;
            position: relative;
            overflow: hidden;
        }

        .time {
            color: #9aa3b2;
            float: right;
            font-size: 12.5px;
            padding: 16px 20px 0 0;
        }

        .timeline-header {
            border-bottom: 1px solid #eef0f6;
            color: #1f2635;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.1;
            margin: 0;
            padding: 16px 20px;
        }

        .timeline-body {
            padding: 6px 20px 4px;
        }

        .timeline-footer {
            padding: 10px 20px 18px;
            display: flex;
            justify-content: flex-end;
        }

        .answer-row {
            padding: 10px 0;
            border-bottom: 1px dashed #eef0f6;
        }

        .answer-row:last-child {
            border-bottom: none;
        }

        .answer-q {
            font-weight: 600;
            color: #333c4d;
            display: block;
            margin-bottom: 4px;
        }

        .answer-a {
            color: #4b5568;
        }

        .badge-yes {
            background: #1ea672;
            color: #fff;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .badge-no {
            background: #e0405a;
            color: #fff;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .responses-total-strip {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #fff;
            border: 1px solid #eceff5;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(15, 40, 100, 0.05);
            padding: 16px 20px;
            margin-bottom: 24px;
        }

        .responses-total-strip .total-value {
            font-size: 30px;
            font-weight: 700;
            color: var(--ink-900, #1f2635);
            line-height: 1;
        }

        .responses-total-strip .total-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: rgba(43, 99, 201, .1);
            color: var(--brand-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .responses-total-strip .total-label {
            font-size: 13px;
            font-weight: 600;
            color: #6b7280;
        }

        .stats-title {
            font-size: 15px;
            font-weight: 700;
            color: #333c4d;
            margin-bottom: 14px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #eceff5;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(15, 40, 100, 0.05);
            padding: 18px 20px;
        }

        .stat-q {
            font-weight: 600;
            color: #1f2635;
            margin-bottom: 10px;
            font-size: 14.5px;
        }

        .stat-bar {
            display: flex;
            height: 10px;
            border-radius: 6px;
            overflow: hidden;
            background: #eef0f6;
        }

        .stat-bar .yes {
            background: linear-gradient(135deg, #34c98c 0%, #1ea672 100%);
        }

        .stat-bar .no {
            background: linear-gradient(135deg, #f0667e 0%, #e0405a 100%);
        }

        .stat-legend {
            display: flex;
            justify-content: space-between;
            font-size: 12.5px;
            color: #6b7280;
            margin-top: 8px;
            font-weight: 500;
        }

        .note-block {
            margin-top: 8px;
            padding: 8px 12px;
            background: #f8f9fc;
            border-left: 3px solid var(--brand-blue-light);
            border-radius: 6px;
            font-size: 13.5px;
            color: #4b5568;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="{{ $surveyCampaign->name }} — jogaplar" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Anket kampaniýalary', 'url' => route('survey-campaigns.index')],
            ['label' => $surveyCampaign->name],
        ]">
            <x-slot:actions>
                <a href="{{ route('survey-campaigns.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left"></i> Kampaniýalar
                </a>
                <a href="{{ route('survey-responses.export', $surveyCampaign) }}" class="btn btn-primary">
                    <i class="fas fa-file-excel"></i> Excel-e eksport et
                </a>
            </x-slot:actions>
        </x-admin.partials.page-header>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="responses-total-strip">
            <span class="total-icon"><i class="fas fa-list-check"></i></span>
            <div>
                <div class="total-value">{{ $responses->total() }}</div>
                <div class="total-label">Jemi jogap</div>
            </div>
        </div>

        @if($stats->isNotEmpty())
            <div class="stats-title">Ortalama netijeler</div>
            <div class="stats-grid">
                @foreach($stats as $stat)
                    <div class="stat-card">
                        <div class="stat-q">{{ $stat['question'] }} <span class="text-muted font-weight-normal">({{ $stat['total'] }} jogap)</span></div>
                        @if($stat['total'] > 0)
                            <div class="stat-bar">
                                <div class="yes" style="width: {{ $stat['yes_pct'] }}%"></div>
                                <div class="no" style="width: {{ $stat['no_pct'] }}%"></div>
                            </div>
                            <div class="stat-legend">
                                <span>Gowy: {{ $stat['yes_pct'] }}% ({{ $stat['yes'] }})</span>
                                <span>Erbet: {{ $stat['no_pct'] }}% ({{ $stat['no'] }})</span>
                            </div>
                        @else
                            <span class="text-muted">Heniz jogap ýok</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        @forelse ($responses as $response)
            <div class="timeline-item my-3">
                <span class="time"><i class="fas fa-clock"></i> {{ $response->created_at->diffForHumans() }}</span>
                <h3 class="timeline-header"><b>Jogap #{{ $response->id }}</b> (anonim)</h3>

                <div class="timeline-body">
                    @forelse ($response->answers as $answer)
                        <div class="answer-row">
                            <span class="answer-q">{{ $answer->question->question_tk ?? '(pozulan sorag)' }}</span>
                            @if($answer->question && in_array($answer->question->type, ['yes_no', 'yes_no_text']))
                                @if($answer->choice === 'evet')
                                    <span class="badge badge-yes"><i class="fas fa-thumbs-up"></i> Gowy</span>
                                @elseif($answer->choice === 'hayir')
                                    <span class="badge badge-no"><i class="fas fa-thumbs-down"></i> Erbet</span>
                                @endif
                                @if($answer->note)
                                    <div class="note-block">{{ $answer->note }}</div>
                                @endif
                            @else
                                <span class="answer-a">{{ $answer->answer }}</span>
                            @endif
                        </div>
                    @empty
                        <span class="text-muted">Jogap ýok</span>
                    @endforelse
                </div>

                <div class="timeline-footer">
                    <button type="button" class="btn btn-danger btn-sm" data-confirm-delete
                        data-action-url="{{ route('survey-responses.destroy', $response->id) }}">
                        <i class="fas fa-trash"></i> Poz
                    </button>
                </div>
            </div>
        @empty
            <x-admin.partials.empty-state icon="fa-list-check" title="Heniz jogap ýok"
                hint="Ulanyjylaryň anket jogaplary bu ýerde görkeziler." />
        @endforelse

        <div class="w-100 justify-content-center d-flex py-4">
            {{ $responses->links() }}
        </div>
    </div>
@endsection
