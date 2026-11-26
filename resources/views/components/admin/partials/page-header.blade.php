@props(['title', 'breadcrumbs' => []])

<div class="pg-header">
    <div>
        <h4 class="pg-title">{{ $title }}</h4>
        @if(count($breadcrumbs))
            <ol class="breadcrumb">
                @foreach($breadcrumbs as $i => $crumb)
                    @if(!empty($crumb['url']) && $i !== array_key_last($breadcrumbs))
                        <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a></li>
                    @else
                        <li class="breadcrumb-item active">{{ $crumb['label'] }}</li>
                    @endif
                @endforeach
            </ol>
        @endif
    </div>
    @isset($actions)
        <div class="pg-actions">{{ $actions }}</div>
    @endisset
</div>
