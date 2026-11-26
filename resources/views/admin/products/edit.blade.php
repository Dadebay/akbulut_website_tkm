@extends('layouts.app')

@section('page_title', 'Önümi üýtget')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Önümi üýtget" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Harytlar', 'url' => route('products.index')],
            ['label' => 'Üýtget'],
        ]" />

        <div class="form-card-wrap form-card-wide">
            <div class="card">
                <form method="post" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('patch')
                    <div class="card-body">
                        <x-admin.partials.lang-tabs :locales="['tk' => 'TM', 'ru' => 'RU', 'en' => 'EN']">
                            @foreach(['tk' => 'türkmençe', 'ru' => 'rusça', 'en' => 'iňlisçe'] as $code => $label)
                                <div class="lang-tab-panel {{ $code === 'tk' ? 'active' : '' }}" data-lang-panel="{{ $code }}">
                                    <div class="form-group">
                                        <label for="name-{{ $code }}">Ady ({{ $label }})</label>
                                        <input type="text" id="name-{{ $code }}"
                                            class="form-control {{ $errors->has('name_' . $code) ? 'is-invalid' : '' }}"
                                            name="name_{{ $code }}" value="{{ old('name_' . $code, $product->getNameTranslationAttr($code)) }}"
                                            @if($code === 'tk') required @endif autocomplete="off">
                                        @error('name_' . $code)
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            @endforeach
                        </x-admin.partials.lang-tabs>

                        <div class="form-group">
                            <label for="category_id">Kategoriýa</label>
                            <select class="form-control" name="category_id" id="category_id">
                                <option value="">Kategoriýa saýlaň...</option>
                                @foreach ($children_categories as $item)
                                    <option value="{{ $item->id }}"
                                        {{ $product->category->id == $item->id ? 'selected' : '' }}>{{ $item->name_tk }}</option>
                                @endforeach
                            </select>
                        </div>

                        @foreach(['tk' => 'Türkmençe', 'ru' => 'Rusça', 'en' => 'Iňlisçe'] as $code => $label)
                            <div class="form-group">
                                <label for="generalinfo-{{ $code }}">Umumy maglumat ({{ $label }})</label>
                                <textarea id="generalinfo-{{ $code }}"
                                    class="form-control {{ $errors->has('general_info_' . $code) ? 'is-invalid' : '' }}"
                                    name="general_info_{{ $code }}" autocomplete="off">{{ $product->getGeneralInfoTranslationAttr($code) }}</textarea>
                            </div>
                        @endforeach

                        <hr class="my-2">
                        <h6 class="text-muted">Haryt jikme-jiklikleri</h6>

                        @foreach(['tk' => 'Türkmençe', 'ru' => 'Rusça', 'en' => 'Iňlisçe'] as $code => $label)
                            <div class="form-group mt-3">
                                <label for="bodypart-{{ $code }}">Jikme-jiklikler ({{ $label }})</label>
                                <textarea id="bodypart-{{ $code }}"
                                    class="form-control {{ $errors->has('description_' . $code) ? 'is-invalid' : '' }}"
                                    name="description_{{ $code }}" autocomplete="off">{{ $product->getDescTranslationAttr($code) }}</textarea>
                            </div>
                        @endforeach

                        <!-- Product Images -->
                        <div class="form-group">
                            <label for="images">Haryt suratlary</label>
                            <div  id="image_picker" class="row">
                                @if ($product->getMedia('products')->count() > 0)

                                    @foreach($product->getMedia('products') as  $photo)

                                        <div class="col-md-4 col-sm-4 col-xs-6 spartan_item_wrapper" data-spartanindexrow="{{-$loop->iteration}}" style="margin-bottom : 20px; ">
                                            <div style="position: relative;">
                                                <div class="spartan_item_loader" data-spartanindexloader="{{-$loop->iteration}}" style=" position: absolute; width: 100%; height: 200px; background: rgba(255,255,255, 0.7); z-index: 22; text-align: center; align-items: center; margin: auto; justify-content: center; flex-direction: column; display : none; font-size : 1.7em; color: #CECECE">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                                    </svg>
                                                </div>
                                                <input type="hidden" name="old_photos[]" value={{ $photo->id }}>

                                                <label class="file_upload" style="width: 100%; height: 200px; border: 2px dashed #ddd; border-radius: 3px; cursor: pointer; text-align: center; overflow: hidden; padding: 5px; margin-top: 5px; margin-bottom : 5px; position : relative; display: flex; align-items: center; margin: auto; justify-content: center; flex-direction: column;">

                                                    <a href="javascript:void(0)"
                                                    data-spartanindexremove="{{-$loop->iteration}}"
                                                    style="position: absolute !important; right : 3px; top: 3px; display : block; background : #ED3C20; border-radius: 3px; width: 30px; height: 30px; line-height : 30px; text-align: center; text-decoration : none; color : #FFF;" class="spartan_remove_row">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </a>

                                                    <img style="width: 100%; margin: 0 auto; vertical-align: middle;" data-spartanindexi="{{-$loop->iteration}}" src="{{$photo->getUrl()}}" class="spartan_image_placeholder">
                                                    <p data-spartanlbldropfile="{{-$loop->iteration}}" style="color : #5FAAE1; display: none; width : auto; ">Drop Here</p>
                                                    <img style="width: 100%; vertical-align: middle; display:block;" class="img_" data-spartanindeximage="{{-$loop->iteration}}">
                                                    <input class="form-control spartan_image_input" accept="image/*"
                                                    data-spartanindexinput="{{-$loop->iteration}}" style="display : block" name="old_photoss[]" type="file">
                                                </label>
                                            </div>
                                        </div>

                                    @endforeach
                                @endif

                            </div>
                        </div>

                        <!-- Product Sliders -->
                        <div class="form-group">
                            <label for="images">Slaýd suratlary</label>
                            <div  id="image_picker_sliders" class="row">
                                @if ($product->getMedia('product_sliders')->count() > 0)

                                    @foreach($product->getMedia('product_sliders') as  $photo)

                                        <div class="col-md-4 col-sm-4 col-xs-6 spartan_item_wrapper" data-spartanindexrow="{{-$loop->iteration}}" style="margin-bottom : 20px; ">
                                            <div style="position: relative;">
                                                <div class="spartan_item_loader" data-spartanindexloader="{{-$loop->iteration}}" style=" position: absolute; width: 100%; height: 200px; background: rgba(255,255,255, 0.7); z-index: 22; text-align: center; align-items: center; margin: auto; justify-content: center; flex-direction: column; display : none; font-size : 1.7em; color: #CECECE">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                                    </svg>
                                                </div>
                                                <input type="hidden" name="old_photos_slider[]" value={{ $photo->id }}>

                                                <label class="file_upload" style="width: 100%; height: 200px; border: 2px dashed #ddd; border-radius: 3px; cursor: pointer; text-align: center; overflow: hidden; padding: 5px; margin-top: 5px; margin-bottom : 5px; position : relative; display: flex; align-items: center; margin: auto; justify-content: center; flex-direction: column;">

                                                    <a href="javascript:void(0)"
                                                    data-spartanindexremove="{{-$loop->iteration}}"
                                                    style="position: absolute !important; right : 3px; top: 3px; display : block; background : #ED3C20; border-radius: 3px; width: 30px; height: 30px; line-height : 30px; text-align: center; text-decoration : none; color : #FFF;" class="spartan_remove_row">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </a>

                                                    <img style="width: 100%; margin: 0 auto; vertical-align: middle;" data-spartanindexi="{{-$loop->iteration}}" src="{{$photo->getUrl()}}" class="spartan_image_placeholder">
                                                    <p data-spartanlbldropfile="{{-$loop->iteration}}" style="color : #5FAAE1; display: none; width : auto; ">Drop Here</p>
                                                    <img style="width: 100%; vertical-align: middle; display:block;" class="img_" data-spartanindeximage="{{-$loop->iteration}}">
                                                    <input class="form-control spartan_image_input" accept="image/*"
                                                    data-spartanindexinput="{{-$loop->iteration}}" style="display : block" name="old_photoss[]" type="file">
                                                </label>
                                            </div>
                                        </div>

                                    @endforeach
                                @endif

                            </div>
                        </div>
                    </div>

                    <div class="form-sticky-footer">
                        <a href="{{ route('products.index') }}" class="btn btn-ghost">Yza</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-floppy-disk"></i> Ýatda sakla</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('third_party_scripts')

<script  type="text/javascript"  src="{{asset('js/image_picker.min.js')}}"></script>

<script src="{{asset('js/ckeditor.js')}}"></script>

<script type="text/javascript">


$(document).ready(function (params) {

$("#image_picker").spartanMultiImagePicker({
    fieldName     : 'images[]',
    dropFileLabel : "Drop Here",
});

$("#image_picker_sliders").spartanMultiImagePicker({
    fieldName     : 'product_sliders[]',
    dropFileLabel : "Drop Here",

});

});


class MyUploadAdapter {
    // ...

    constructor( loader ) {
        this.loader = loader;
    }

    upload() {
        return this.loader.file
            .then( file => new Promise( ( resolve, reject ) => {
                this._initRequest();
                this._initListeners( resolve, reject, file );
                this._sendRequest( file );
            } ) );
    }

    abort() {
        if ( this.xhr ) {
            this.xhr.abort();
        }
    }

    _initRequest() {
        const xhr = this.xhr = new XMLHttpRequest();

        xhr.open( 'POST', '{{ route('products.upload') }}', true );

        xhr.setRequestHeader('x-csrf-token',  '{{ csrf_token() }}');

        xhr.responseType = 'json';
    }

    _initListeners( resolve, reject, file ) {
        const xhr = this.xhr;
        const loader = this.loader;
        const genericErrorText = `Couldn't upload file: ${ file.name }.`;

        xhr.addEventListener( 'error', () => reject( genericErrorText ) );
        xhr.addEventListener( 'abort', () => reject() );
        xhr.addEventListener( 'load', () => {
            const response = xhr.response;

            if ( !response || response.error ) {
                return reject( response && response.error ? response.error.message : genericErrorText );
            }

            resolve( {
                default: response.url
            } );
        } );

        if ( xhr.upload ) {
            xhr.upload.addEventListener( 'progress', evt => {
                if ( evt.lengthComputable ) {
                    loader.uploadTotal = evt.total;
                    loader.uploaded = evt.loaded;
                }
            } );
        }
    }

    _sendRequest( file ) {
        const data = new FormData();

        data.append( 'upload', file );

        this.xhr.send( data );
    }
}


function MyCustomUploadAdapterPlugin( editor ) {
    editor.plugins.get( 'FileRepository' ).createUploadAdapter = ( loader ) => {
        return new MyUploadAdapter( loader );
    };
}

ClassicEditor.create( document.querySelector( '#bodypart-tk' ),{
        extraPlugins: [ MyCustomUploadAdapterPlugin ],
    }).catch( error => {
            console.error( error );
});

        ClassicEditor
        .create( document.querySelector( '#bodypart-ru' ), {
        extraPlugins: [ MyCustomUploadAdapterPlugin ],
    }  )
        .catch( error => {
            console.error( error );
        } );

        ClassicEditor.create( document.querySelector( '#bodypart-en' ), {
            extraPlugins: [ MyCustomUploadAdapterPlugin ],
        }).catch( error => { console.error( error ); });


ClassicEditor
        .create( document.querySelector( '#generalinfo-tk' ), {
        extraPlugins: [ MyCustomUploadAdapterPlugin ],
    }  )
        .catch( error => {
            console.error( error );
        } );

        ClassicEditor
        .create( document.querySelector( '#generalinfo-ru' ), {
        extraPlugins: [ MyCustomUploadAdapterPlugin ],
    }  )
        .catch( error => {
            console.error( error );
        } );

        ClassicEditor
        .create( document.querySelector( '#generalinfo-en' ), {
        extraPlugins: [ MyCustomUploadAdapterPlugin ],
    }  )
        .catch( error => {
            console.error( error );
        } );

</script>

@endsection
