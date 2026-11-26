@props(['icon' => 'fa-inbox', 'title' => 'Maglumat ýok', 'hint' => null, 'actionUrl' => null, 'actionLabel' => null])

<div class="empty-state-box">
    <div class="empty-icon"><i class="fas {{ $icon }}"></i></div>
    <div class="empty-title">{{ $title }}</div>
    @if($hint)
        <div class="empty-hint">{{ $hint }}</div>
    @endif
    @if($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> {{ $actionLabel }}
        </a>
    @endif
</div>
