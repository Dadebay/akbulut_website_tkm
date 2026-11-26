@props(['title' => null, 'wide' => false])

@push('page_css')
    <link href="{{ asset('css/admin-theme.css') }}" rel="stylesheet">
@endpush

<body class="hold-transition login-page">
    <div class="login-box {{ $wide ? 'login-box-wide' : '' }}">
        <div class="login-logo">
            <div class="logo-badge">
                <img src="{{ asset('images/brand/logo-10-yyl.webp') }}" alt="{{ config('app.name') }}">
            </div>
            <a href="{{ url('/home') }}" class="brand-name">{{ config('app.name') }}</a>
            <span class="brand-tagline">Admin Panel</span>
        </div>
        <!-- /.login-logo -->

        @if(session('status'))
            <div class="login-status">{{ session('status') }}</div>
        @endif

        <div class="login-card-wrapper">
            <div class="card-accent"></div>
            <div class="login-card-body">
                @if($title)
                    <p class="login-box-msg">{{ $title }}</p>
                @endif

                {{ $slot }}
            </div>
            <!-- /.login-card-body -->
        </div>

        @isset($links)
            <div class="login-help-links">{{ $links }}</div>
        @endisset
    </div>
    <!-- /.login-box -->
</body>
