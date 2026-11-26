@extends('layouts.app')

@section('page_title', 'Biz Hakda text')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Biz Hakda text" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Biz Hakda text'],
        ]">
            @if(!count($abouts))
                <x-slot:actions>
                    <a href="{{ route('abouts.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tekst goş
                    </a>
                </x-slot:actions>
            @endif
        </x-admin.partials.page-header>

        @if($abouts->isEmpty())
            <x-admin.partials.empty-state icon="fa-circle-info" title="Heniz tekst ýok"
                hint="Sahypanyň 'Biz hakda' teksti üçin ilkinji ýazgyny goşuň."
                :actionUrl="route('abouts.create')" actionLabel="Tekst goş" />
        @else
            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-hover w-100 mb-0">
                        <thead>
                            <tr>
                                <th>Tekst</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($abouts as $about)
                                <tr>
                                    <td>{{ \Illuminate\Support\Str::limit(strip_tags($about->getBodyTransArr('tk')), 140) }}</td>
                                    <td>
                                        <x-admin.partials.action-menu
                                            :editUrl="route('abouts.edit', $about->id)"
                                            :deleteUrl="route('abouts.destroy', $about->id)" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection
