@extends('layouts.app')

@section('page_title', 'Esasy sahypa Sliders')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Esasy sahypa Sliders" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Sliders'],
        ]">
            <x-slot:actions>
                <a href="{{ route('sliders.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Slider goş
                </a>
            </x-slot:actions>
        </x-admin.partials.page-header>

        @if($home_sliders->isEmpty())
            <x-admin.partials.empty-state icon="fa-images" title="Heniz slider ýok"
                hint="Ilkinji slideri goşup başlaň." :actionUrl="route('sliders.create')" actionLabel="Slider goş" />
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
                            @foreach ($home_sliders as $slider)
                                <tr>
                                    <td><img src="{{ $slider->getSliderCardImage() }}" class="table-thumb" alt=""></td>
                                    <td>
                                        <span class="cell-title">{{ $slider->caption_tk ?: '—' }}</span>
                                        @if($slider->caption_ru)
                                            <span class="cell-subtitle">{{ $slider->caption_ru }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <x-admin.partials.action-menu
                                            :editUrl="route('sliders.edit', $slider->id)"
                                            :deleteUrl="route('sliders.destroy', $slider->id)" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-center">
                {{ $home_sliders->links() }}
            </div>
        @endif
    </div>
@endsection
