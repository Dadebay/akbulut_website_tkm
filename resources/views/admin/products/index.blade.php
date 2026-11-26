@extends('layouts.app')

@section('page_title', 'Harytlar')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Harytlar" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Harytlar'],
        ]">
            <x-slot:actions>
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Täze önüm goş
                </a>
            </x-slot:actions>
        </x-admin.partials.page-header>

        <div class="list-toolbar">
            <form method="get" class="toolbar-filters">
                <select name="category_id" class="form-control" onchange="this.form.submit()">
                    <option value="">Ähli kategoriýalar</option>
                    @foreach (App\Models\Category::whereHas('products')->get() as $cat)
                        <option value="{{ $cat->id }}" {{ $category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->getNameTranslationAttr(app()->getLocale()) }}
                        </option>
                    @endforeach
                </select>

                <div class="search-field">
                    <i class="fas fa-magnifying-glass"></i>
                    <input name="item_query" id="item_query" type="text" value="{{ $item_query }}"
                        placeholder="Haryt gözle..." class="form-control" autocomplete="off">
                </div>

                <button type="submit" class="btn btn-outline-primary">Gözle</button>
                @if($category_id || $item_query)
                    <a href="{{ route('products.index') }}" class="btn btn-ghost">Arassala</a>
                @endif
            </form>
        </div>

        @if($products->isEmpty())
            <x-admin.partials.empty-state icon="fa-boxes-stacked" title="Haryt tapylmady"
                hint="Filtri arassalap görüň ýa-da täze haryt goşuň." :actionUrl="route('products.create')"
                actionLabel="Täze önüm goş" />
        @else
            <div class="card">
                <div class="card-body p-0">
                    <table class="table table-hover w-100 mb-0">
                        <thead>
                            <tr>
                                <th>Surat</th>
                                <th>Ady</th>
                                <th>Kategoriýa</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                <tr>
                                    <td><img src="{{ $product->getProductThumbImage() }}" class="table-thumb" alt=""></td>
                                    <td>
                                        <a href="{{ route('products.edit', $product->id) }}" class="cell-title">{{ $product->name_tk }}</a>
                                        @if($product->name_ru)
                                            <span class="cell-subtitle">{{ $product->name_ru }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->category->name_tk ?? '—' }}</td>
                                    <td>
                                        <x-admin.partials.action-menu
                                            :editUrl="route('products.edit', $product->id)"
                                            :deleteUrl="route('products.destroy', $product->id)" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex justify-content-center">
                {{ $products->appends(['category_id' => $category_id, 'item_query' => $item_query])->links() }}
            </div>
        @endif
    </div>
@endsection
