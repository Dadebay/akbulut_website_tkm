@php
    $flashes = [
        'success' => ['type' => 'success', 'icon' => 'fa-circle-check'],
        'error' => ['type' => 'error', 'icon' => 'fa-circle-exclamation'],
        'danger' => ['type' => 'error', 'icon' => 'fa-circle-exclamation'],
        'warning' => ['type' => 'warning', 'icon' => 'fa-triangle-exclamation'],
    ];
@endphp

@if(collect(array_keys($flashes))->contains(fn ($key) => session()->has($key)))
    <div class="toast-stack" id="appToastStack">
        @foreach($flashes as $key => $meta)
            @if(session($key))
                <div class="app-toast toast-{{ $meta['type'] }}">
                    <i class="fas {{ $meta['icon'] }} toast-icon"></i>
                    <span>{{ session($key) }}</span>
                    <button type="button" class="toast-close" onclick="this.closest('.app-toast').remove()">
                        <i class="fas fa-xmark"></i>
                    </button>
                </div>
            @endif
        @endforeach
    </div>

    @once
        @push('page_scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    document.querySelectorAll('#appToastStack .app-toast').forEach(function (toast) {
                        setTimeout(function () {
                            toast.style.transition = 'opacity .3s ease';
                            toast.style.opacity = '0';
                            setTimeout(function () { toast.remove(); }, 300);
                        }, 4000);
                    });
                });
            </script>
        @endpush
    @endonce
@endif
