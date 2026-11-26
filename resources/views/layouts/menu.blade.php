@php
    $anketActive = request()->is('admin/survey-questions*') || request()->is('admin/survey-responses*') || request()->is('admin/survey-campaigns*') || request()->is('admin/survey-settings*');
@endphp

<li class="nav-header">Dolandyryş</li>
<li class="nav-item">
    <a href="{{ route('home') }}" class="nav-link {{ request()->is('admin/home*') ? 'active' : ''}}">
        <i class="fas fa-gauge-high nav-icon"></i>
        <p>Esasy Sahypa</p>
    </a>
</li>

<li class="nav-header">Kontent</li>
<li class="nav-item">
    <a href="{{route('categories.index')}}" class="nav-link {{ request()->is('admin/categories*') ? 'active' : '' }}">
        <i class="fas fa-sitemap nav-icon"></i>
        <p>Kategoriyalar</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{route('news.index')}}" class="nav-link {{ request()->is('admin/news*') ? 'active' : '' }}">
        <i class="fas fa-newspaper nav-icon"></i>
        <p>Habarlar</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{route('products.index')}}" class="nav-link {{ request()->is('admin/products*') ? 'active' : '' }}">
        <i class="fas fa-boxes-stacked nav-icon"></i>
        <p>Harytlar</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{route('galleries.index')}}"
       class="nav-link {{ request()->is('admin/galleries*') ? 'active' : '' }}">
        <i class="fas fa-photo-film nav-icon"></i>
        <p>Gallereya</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{route('sliders.index')}}" class="nav-link {{ request()->is('admin/sliders*') ? 'active' : '' }}">
        <i class="fas fa-images nav-icon"></i>
        <p>Esasy sahypa Sliders</p>
    </a>
</li>

<li class="nav-header">Sahypalar</li>
<li class="nav-item">
    <a href="{{route('abouts.index')}}" class="nav-link {{ request()->is('admin/abouts*') ? 'active' : '' }}">
        <i class="fas fa-circle-info nav-icon"></i>
        <p>Biz Hakda text</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{route('privacies.index')}}" class="nav-link {{ request()->is('admin/privacies*') ? 'active' : '' }}">
        <i class="fas fa-shield-halved nav-icon"></i>
        <p>Privacy Policy text</p>
    </a>
</li>

<li class="nav-header">Aragatnaşyk</li>
<li class="nav-item">
    <a href="{{route('feedbacks.index')}}" class="nav-link {{ request()->is('admin/contacts*') ? 'active' : '' }}">
        <i class="fas fa-comment-dots nav-icon"></i>
        <p>Feedback</p>
    </a>
</li>

<li class="nav-item">
    <a href="{{route('survey-campaigns.index')}}" class="nav-link {{ $anketActive ? 'active' : '' }}">
        <i class="fas fa-clipboard-list nav-icon"></i>
        <p>Anket kampaniýalary</p>
    </a>
</li>
