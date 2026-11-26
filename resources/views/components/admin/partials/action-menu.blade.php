@props(['editUrl' => null, 'deleteUrl' => null, 'editLabel' => 'Üýtget', 'deleteLabel' => 'Poz'])

<div class="row-actions">
    @if($editUrl)
        <a href="{{ $editUrl }}" class="btn btn-primary btn-sm">
            <i class="fas fa-pen"></i> {{ $editLabel }}
        </a>
    @endif
    @if($deleteUrl)
        <button type="button" class="btn btn-danger btn-sm" data-confirm-delete data-action-url="{{ $deleteUrl }}">
            <i class="fas fa-trash"></i> {{ $deleteLabel }}
        </button>
    @endif
    {{ $slot ?? '' }}
</div>
