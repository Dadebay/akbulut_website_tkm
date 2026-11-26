<x-laravel-ui-adminlte::adminlte-layout>
    <head>
        <meta charset="UTF-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('page_title', 'Esasy Sahypa') | {{ config('app.name') }}</title>
        <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>

        <link href="{{ asset('css/app.css') }}" rel="stylesheet">
        {{-- FontAwesome is loaded once, self-hosted, from the adminlte-layout vendor view override
             (resources/views/vendor/laravel-ui-adminlte/components/adminlte-layout.blade.php) --}}
        <link href="{{ asset('css/admin-theme.css') }}" rel="stylesheet">

        @yield('third_party_stylesheets')

        @stack('page_css')
    </head>
    <body class="hold-transition sidebar-mini layout-fixed">
        <div class="wrapper">
            <!-- Main Header -->
            <nav class="main-header navbar navbar-expand navbar-white navbar-light">
                <!-- Left navbar links -->
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                                class="fas fa-bars"></i></a>
                    </li>
                    <li class="nav-item d-none d-sm-block">
                        <span class="page-title-bar">@yield('page_title', 'Esasy Sahypa')</span>
                    </li>
                </ul>

                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                            <span class="user-avatar-initials">{{ Str::substr(Auth::user()->name ?? 'A', 0, 1) }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                            <!-- User info -->
                            <li class="user-header bg-primary">
                                <span class="user-avatar-initials lg">{{ Str::substr(Auth::user()->name ?? 'A', 0, 1) }}</span>
                                <div class="user-info">
                                    <p>{{ Auth::user()->name ?? 'Admin' }}</p>
                                    <small>{{ Auth::user()->email ?? '' }}</small>
                                </div>
                            </li>
                            <!-- Menu Footer-->
                            <li class="user-footer">
                                <a href="#" class="btn btn-default btn-flat btn-block"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-right-from-bracket"></i> Çykyş
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </nav>

            <!-- Left side column. contains the logo and sidebar -->
            @include('layouts.sidebar')

            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
                @include('admin.partials.flash')

                @yield('content')
            </div>

            <!-- Main Footer -->
            <footer class="main-footer">
                <span>&copy; {{ date('Y') }} {{ config('app.name') }}</span>
                <span>Admin Panel v1</span>
            </footer>
        </div>

        @include('admin.partials.confirm-delete')
    </body>
    <script type="text/javascript" src="{{ asset('js/jquery.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/bootstrap.bundle.js') }}"></script>
    @yield('third_party_scripts')
    @stack('page_scripts')
</x-laravel-ui-adminlte::adminlte-layout>
