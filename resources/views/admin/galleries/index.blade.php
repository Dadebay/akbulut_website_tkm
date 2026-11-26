@extends('layouts.app')

@section('page_title', 'Gallereya')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Gallereya" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Gallereya'],
        ]">
            <x-slot:actions>
                <a href="{{ route('galleries.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Surat goş
                </a>
            </x-slot:actions>
        </x-admin.partials.page-header>

        @if($galleries->isEmpty())
            <x-admin.partials.empty-state icon="fa-photo-film" title="Heniz surat ýok"
                hint="Ilkinji suraty goşup başlaň." :actionUrl="route('galleries.create')" actionLabel="Surat goş" />
        @else
            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-hover w-100 mb-0">
                        <thead>
                            <tr>
                                <th>Surat</th>
                                <th>Ýazgy</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($galleries as $gallery)
                                <tr>
                                    <td><img src="{{ $gallery->getGalleryThumbImage() }}" class="table-thumb" alt=""></td>
                                    <td>
                                        <span class="cell-title">{{ $gallery->caption_tk ?: '—' }}</span>
                                        @if($gallery->caption_ru)
                                            <span class="cell-subtitle">{{ $gallery->caption_ru }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <x-admin.partials.action-menu
                                            :editUrl="route('galleries.edit', $gallery->id)"
                                            :deleteUrl="route('galleries.destroy', $gallery->id)" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-center">
                {{ $galleries->links() }}
            </div>
        @endif
    </div>
@endsection
