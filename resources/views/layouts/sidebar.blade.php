<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('home') }}" class="brand-link">
        <span class="brand-image-wrap">
            <img src="{{ asset('images/brand/logo-10-yyl.webp') }}" alt="{{ config('app.name') }}">
        </span>
        <span class="brand-text-group">
            <span class="brand-text">{{ config('app.name') }}</span>
            <span class="brand-subtitle">Admin Panel</span>
        </span>
    </a>

    <div class="sidebar">
        <nav>
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                @include('layouts.menu')
            </ul>
        </nav>
    </div>

    <div class="sidebar-logout">
        <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
        <button type="button" class="btn-logout"
            onclick="document.getElementById('sidebar-logout-form').submit();">
            <i class="fas fa-right-from-bracket"></i>
            <span>Çykyş</span>
        </button>
    </div>
</aside>
