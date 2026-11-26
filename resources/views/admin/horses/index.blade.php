@extends('layouts.app')

@section('page_title', 'Atlar')

@section('content')
<div class="container-fluid">
    <x-admin.partials.page-header title="Atlar" :breadcrumbs="[
        ['label' => 'Esasy Sahypa', 'url' => route('home')],
        ['label' => 'Atlar'],
    ]">
        <x-slot:actions>
            <a href="{{ route('horses.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Täze at goş
            </a>
        </x-slot:actions>
    </x-admin.partials.page-header>

    @if($horses->isEmpty())
        <x-admin.partials.empty-state icon="fa-horse" title="Heniz at goşulmady"
            hint="Ilkinji aty goşup başlaň." :actionUrl="route('horses.create')" actionLabel="Täze at goş" />
    @else
        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Surat</th>
                            <th>Ady</th>
                            <th>Tohumy</th>
                            <th>Ýaşy</th>
                            <th>Reňki</th>
                            <th>Jynsy</th>
                            <th>Wideo</th>
                            <th>Suratlar</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($horses as $horse)
                        <tr>
                            <td>
                                @if($horse->getFirstMedia('horse_images'))
                                    <img src="{{ $horse->getFirstMedia('horse_images')->hasGeneratedConversion('thumb') ? $horse->getFirstMedia('horse_images')->getUrl('thumb') : $horse->getFirstMedia('horse_images')->getUrl() }}"
                                         class="table-thumb">
                                @else
                                    <div class="table-thumb d-flex align-items-center justify-content-center bg-light">
                                        <i class="fas fa-horse text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="cell-title">{{ $horse->name }}</td>
                            <td>{{ $horse->breed }}</td>
                            <td>{{ $horse->age ? $horse->age . ' ýaş' : '—' }}</td>
                            <td>{{ $horse->color ?? '—' }}</td>
                            <td>{{ $horse->gender ?? '—' }}</td>
                            <td>
                                @if($horse->getFirstMedia('horse_video'))
                                    <span class="badge-soft badge-soft-green"><i class="fas fa-video"></i> Bar</span>
                                @else
                                    <span class="badge-soft badge-soft-gray">Ýok</span>
                                @endif
                            </td>
                            <td><span class="badge-soft badge-soft-blue">{{ $horse->getMedia('horse_images')->count() }} / 5</span></td>
                            <td>
                                <x-admin.partials.action-menu
                                    :editUrl="route('horses.edit', $horse->id)"
                                    :deleteUrl="route('horses.destroy', $horse->id)" />
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $horses->links() }}
        </div>
    @endif
</div>
@endsection
