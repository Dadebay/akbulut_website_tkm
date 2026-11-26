@extends('layouts.app')

@section('page_title', 'Kategoriyalar')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Kategoriyalar" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Kategoriyalar'],
        ]">
            <x-slot:actions>
                <a href="{{ route('categories.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Täze kategoriýa
                </a>
            </x-slot:actions>
        </x-admin.partials.page-header>

        @if($categories->isEmpty())
            <x-admin.partials.empty-state icon="fa-sitemap" title="Heniz kategoriýa ýok"
                hint="Ilkinji kategoriýany goşup başlaň." :actionUrl="route('categories.create')"
                actionLabel="Täze kategoriýa" />
        @else
            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-hover w-100 mb-0">
                        <thead>
                            <tr>
                                <th>Surat</th>
                                <th>Ady</th>
                                <th>Ene kategoriýa</th>
                                <th>Haryt sany</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td>
                                        <img src="{{ $category->getCategoryCardImage() }}" class="table-thumb" alt="">
                                    </td>
                                    <td>
                                        <a href="{{ route('categories.edit', $category->id) }}" class="cell-title">{{ $category->name_tk }}</a>
                                        @if($category->name_ru)
                                            <span class="cell-subtitle">{{ $category->name_ru }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $category->parent ? $category->parent->name : '—' }}</td>
                                    <td>{{ $category->products->count() }}</td>
                                    <td>
                                        <x-admin.partials.action-menu
                                            :editUrl="route('categories.edit', $category->id)"
                                            :deleteUrl="route('categories.destroy', $category->id)" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-center">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
