@extends('layouts.app')

@section('page_title', 'Feedback')

@push('page_css')
    <style>

        .timeline-item {
            box-shadow: 0 4px 14px rgba(15, 40, 100, 0.05);
            border: 1px solid #eceff5;
            border-radius: 14px;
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
            padding: 16px 20px;
            font-size: 14.5px;
            color: #4b5568;
        }

        .timeline-footer {
            padding: 12px 20px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .timeline-footer .feedback-phone {
            margin: 0;
            font-size: 13.5px;
            color: #4b5568;
        }

        .timeline-footer .feedback-phone a {
            color: var(--brand-blue);
            text-decoration: none;
        }

    </style>
@endpush

@section('content')

    <div class="container-fluid">
        <x-admin.partials.page-header title="Feedback" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Feedback'],
        ]" />

        @forelse($feedbacks as $feedback)
            <div class="timeline-item my-3">
                <span class="time"><i class="fas fa-clock"></i> {{ $feedback->created_at->diffForHumans() }}</span>
                <h3 class="timeline-header"><b>{{ $feedback->name }}</b> teswir iberdi</h3>

                <div class="timeline-body">
                    {{ $feedback->body }}
                </div>

                <div class="timeline-footer">
                    <span class="feedback-phone">
                        @if($feedback->phone)
                            <i class="fas fa-phone"></i> <a href="tel:{{ $feedback->phone }}">{{ $feedback->phone }}</a>
                        @endif
                    </span>

                    <button type="button" class="btn btn-danger btn-sm" data-confirm-delete
                        data-action-url="{{ route('feedbacks.destroy', $feedback->id) }}">
                        <i class="fas fa-trash"></i> Poz
                    </button>
                </div>
            </div>
        @empty
            <x-admin.partials.empty-state icon="fa-comment-dots" title="Häzirlikçe feedback ýok"
                hint="Ulanyjylardan gelen teswirler bu ýerde görkeziler." />
        @endforelse

        <div class="w-100 justify-content-center d-flex py-4">
            {{ $feedbacks->links() }}
        </div>
    </div>

@endsection
