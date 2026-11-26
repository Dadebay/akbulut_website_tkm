@extends('layouts.app')

@section('page_title', 'Habarlar')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Habarlar" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Habarlar'],
        ]">
            <x-slot:actions>
                <a href="{{ route('news.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Habar goş
                </a>
            </x-slot:actions>
        </x-admin.partials.page-header>

        @if($news->isEmpty())
            <x-admin.partials.empty-state icon="fa-newspaper" title="Heniz habar ýok"
                hint="Ilkinji habary goşup başlaň." :actionUrl="route('news.create')" actionLabel="Habar goş" />
        @else
            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-hover w-100 mb-0">
                        <thead>
                            <tr>
                                <th>Surat</th>
                                <th>Sözbaşy</th>
                                <th>Esasy sahypada</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($news as $new)
                                <tr>
                                    <td><img src="{{ $new->getNewsThumbImage() }}" class="table-thumb" alt=""></td>
                                    <td>
                                        <a href="{{ route('news.edit', $new->id) }}" class="cell-title">{{ $new->title_tk }}</a>
                                        @if($new->title_ru)
                                            <span class="cell-subtitle">{{ $new->title_ru }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($new->main)
                                            <span class="badge-soft badge-soft-green"><i class="fas fa-check"></i> Hawa</span>
                                        @else
                                            <span class="badge-soft badge-soft-gray">Ýok</span>
                                        @endif
                                    </td>
                                    <td>
                                        <x-admin.partials.action-menu
                                            :editUrl="route('news.edit', $new->id)"
                                            :deleteUrl="route('news.destroy', $new->id)" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-center">
                {{ $news->links() }}
            </div>
        @endif
    </div>
@endsection
