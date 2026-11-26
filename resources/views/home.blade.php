@extends('layouts.app')

@section('page_title', 'Esasy Sahypa')

@push('page_css')
    <style>
        .welcome-banner {
            position: relative;
            overflow: hidden;
            border-radius: 16px;
            padding: 32px 34px;
            margin-bottom: 26px;
            background: linear-gradient(135deg, #1e4fb8 0%, var(--brand-navy) 100%);
            color: #fff;
            box-shadow: 0 16px 34px rgba(15, 40, 100, 0.25);
        }

        .welcome-banner::after {
            content: '';
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            top: -110px;
            right: -60px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, transparent 70%);
        }

        .welcome-banner h1 {
            font-size: 26px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .welcome-banner p {
            margin: 0;
            font-size: 14.5px;
            color: rgba(255, 255, 255, 0.75);
        }

        .quick-links-title {
            font-size: 15px;
            font-weight: 700;
            color: #333c4d;
            margin-bottom: 14px;
        }

        .quick-links-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
            gap: 16px;
        }

        .quick-link-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px;
            background: #fff;
            border-radius: 14px;
            border: 1px solid #eceff5;
            box-shadow: 0 4px 14px rgba(15, 40, 100, 0.05);
            text-decoration: none;
            color: #333c4d;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }

        .quick-link-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 26px rgba(15, 40, 100, 0.12);
            border-color: #dbe4f7;
            color: #333c4d;
        }

        .quick-link-card .icon-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--brand-blue-light) 0%, var(--brand-blue) 100%);
            color: #fff;
            font-size: 16px;
            flex-shrink: 0;
        }

        .quick-link-card .label {
            font-size: 14px;
            font-weight: 600;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid pt-4 pb-5">
        <div class="welcome-banner">
            <h1>Hoş geldiňiz, {{ Auth::user()->name ?? config('app.name') }}!</h1>
            <p>{{ \Illuminate\Support\Carbon::now()->translatedFormat('d F Y, l') }} &middot; Dolandyryş paneline hoş geldiňiz.</p>
        </div>

        <div class="stat-strip">
            <div class="stat-tile">
                <div class="stat-value">{{ $stats['products'] }}</div>
                <div class="stat-label">Harytlar</div>
                <span class="stat-icon"><i class="fas fa-boxes-stacked"></i></span>
            </div>
            <div class="stat-tile">
                <div class="stat-value">{{ $stats['news'] }}</div>
                <div class="stat-label">Habarlar</div>
                <span class="stat-icon"><i class="fas fa-newspaper"></i></span>
            </div>
            <div class="stat-tile">
                <div class="stat-value">{{ $stats['categories'] }}</div>
                <div class="stat-label">Kategoriyalar</div>
                <span class="stat-icon"><i class="fas fa-sitemap"></i></span>
            </div>
            <div class="stat-tile">
                <div class="stat-value">{{ $stats['survey_responses'] }}</div>
                <div class="stat-label">Anket jogaplary</div>
                <span class="stat-icon"><i class="fas fa-list-check"></i></span>
            </div>
        </div>

        <div class="quick-links-title">Çalt geçiş</div>
        <div class="quick-links-grid">
            <a href="{{ route('categories.index') }}" class="quick-link-card">
                <span class="icon-wrap"><i class="fas fa-sitemap"></i></span>
                <span class="label">Kategoriyalar</span>
            </a>
            <a href="{{ route('news.index') }}" class="quick-link-card">
                <span class="icon-wrap"><i class="fas fa-newspaper"></i></span>
                <span class="label">Habarlar</span>
            </a>
            <a href="{{ route('products.index') }}" class="quick-link-card">
                <span class="icon-wrap"><i class="fas fa-boxes-stacked"></i></span>
                <span class="label">Harytlar</span>
            </a>
            <a href="{{ route('galleries.index') }}" class="quick-link-card">
                <span class="icon-wrap"><i class="fas fa-photo-film"></i></span>
                <span class="label">Gallereya</span>
            </a>
            <a href="{{ route('feedbacks.index') }}" class="quick-link-card">
                <span class="icon-wrap"><i class="fas fa-comment-dots"></i></span>
                <span class="label">Feedback</span>
            </a>
            <a href="{{ route('sliders.index') }}" class="quick-link-card">
                <span class="icon-wrap"><i class="fas fa-images"></i></span>
                <span class="label">Esasy sahypa Sliders</span>
            </a>
            <a href="{{ route('abouts.index') }}" class="quick-link-card">
                <span class="icon-wrap"><i class="fas fa-circle-info"></i></span>
                <span class="label">Biz Hakda text</span>
            </a>
            <a href="{{ route('privacies.index') }}" class="quick-link-card">
                <span class="icon-wrap"><i class="fas fa-shield-halved"></i></span>
                <span class="label">Privacy Policy text</span>
            </a>
            <a href="{{ route('survey-campaigns.index') }}" class="quick-link-card">
                <span class="icon-wrap"><i class="fas fa-clipboard-list"></i></span>
                <span class="label">Anket</span>
            </a>
        </div>
    </div>
@endsection
