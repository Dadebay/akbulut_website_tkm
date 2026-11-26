@extends('layouts.app')

@section('page_title', 'Täze önüm goş')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Täze önüm goş" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Harytlar', 'url' => route('products.index')],
            ['label' => 'Goş'],
        ]" />

        <div class="form-card-wrap form-card-wide">
            <div class="card">
                <form method="post" action="{{ route('products.store') }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="card-body">
                        <x-admin.partials.lang-tabs :locales="['tk' => 'TM', 'ru' => 'RU', 'en' => 'EN']">
                            @foreach(['tk' => 'türkmençe', 'ru' => 'rusça', 'en' => 'iňlisçe'] as $code => $label)
                                <div class="lang-tab-panel {{ $code === 'tk' ? 'active' : '' }}" data-lang-panel="{{ $code }}">
                                    <div class="form-group">
                                        <label for="name-{{ $code }}">Ady ({{ $label }})</label>
                                        <input type="text" id="name-{{ $code }}"
                                            class="form-control {{ $errors->has('name_' . $code) ? 'is-invalid' : '' }}"
                                            name="name_{{ $code }}" value="{{ old('name_' . $code) }}"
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
                                    <option value="{{ $item->id }}">{{ $item->name_tk }}</option>
                                @endforeach
                            </select>
                        </div>

                        @foreach(['tk' => 'Türkmençe', 'ru' => 'Rusça', 'en' => 'Iňlisçe'] as $code => $label)
                            <div class="form-group">
                                <label for="generalinfo-{{ $code }}">Umumy maglumat ({{ $label }})</label>
                                <textarea id="generalinfo-{{ $code }}"
                                    class="form-control {{ $errors->has('general_info_' . $code) ? 'is-invalid' : '' }}"
                                    name="general_info_{{ $code }}" autocomplete="off">{{ old('general_info_' . $code) }}</textarea>
                            </div>
                        @endforeach

                        <hr class="my-2">
                        <h6 class="text-muted">Haryt jikme-jiklikleri</h6>

                        @foreach(['tk' => 'Türkmençe', 'ru' => 'Rusça', 'en' => 'Iňlisçe'] as $code => $label)
                            <div class="form-group mt-3">
                                <label for="bodypart-{{ $code }}">Jikme-jiklikler ({{ $label }})</label>
                                <textarea id="bodypart-{{ $code }}"
                                    class="form-control {{ $errors->has('body_' . $code) ? 'is-invalid' : '' }}"
                                    name="body_{{ $code }}" autocomplete="off">{{ old('body_' . $code) }}</textarea>
                            </div>
                        @endforeach

                        <div class="form-group">
                            <label for="images">Haryt suratlary</label>
                            <div id="image_picker" class="row"></div>
                        </div>

                        <hr class="my-2">
                        <h6 class="text-muted">Haryt slaýdlary</h6>

                        <div class="form-group">
                            <label for="images">Slaýd suratlary</label>
                            <div id="image_picker_sliders" class="row"></div>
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

        xhr.open( 'POST', '{{ route('ckeditor.upload') }}', true );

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
