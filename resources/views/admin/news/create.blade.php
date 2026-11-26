@extends('layouts.app')

@section('page_title', 'Habar goş')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Habar goş" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Habarlar', 'url' => route('news.index')],
            ['label' => 'Goş'],
        ]" />

        <div class="form-card-wrap form-card-wide">
            <div class="card">
                <form method="post" action="{{ route('news.store') }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    <div class="card-body">
                        <x-admin.partials.lang-tabs :locales="['tk' => 'TM', 'ru' => 'RU', 'en' => 'EN']">
                            @foreach(['tk' => 'türkmençe', 'ru' => 'rusça', 'en' => 'iňlisçe'] as $code => $label)
                                <div class="lang-tab-panel {{ $code === 'tk' ? 'active' : '' }}" data-lang-panel="{{ $code }}">
                                    <div class="form-group">
                                        <label for="name-{{ $code }}">Sözbaşy ({{ $label }})</label>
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

                        @foreach(['tk' => 'Türkmençe', 'ru' => 'Rusça', 'en' => 'Iňlisçe'] as $code => $label)
                            <div class="form-group">
                                <label for="bodypart-{{ $code }}">Mazmun ({{ $label }})</label>
                                <textarea id="bodypart-{{ $code }}"
                                    class="form-control {{ $errors->has('body_' . $code) ? 'is-invalid' : '' }}"
                                    name="body_{{ $code }}" autocomplete="off">{{ old('body_' . $code) }}</textarea>
                                @error('body_' . $code)
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        @endforeach

                        <div class="form-group">
                            <label for="images">Suratlar</label>
                            <div id="image_picker" class="row"></div>
                        </div>

                        <div class="form-group">
                            <label>Esasy habar</label>
                            <div class="d-flex" style="gap: 20px;">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="main" id="inlineRadio1" value="1" required>
                                    <label class="form-check-label" for="inlineRadio1">Hawa</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="main" id="inlineRadio2" value="0" checked>
                                    <label class="form-check-label" for="inlineRadio2">Ýok</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-sticky-footer">
                        <a href="{{ route('news.index') }}" class="btn btn-ghost">Yza</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-floppy-disk"></i> Ýatda sakla</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('third_party_scripts')

<script type="text/javascript" src="{{ asset('js/image_picker.min.js') }}"></script>

<script src="{{ asset('js/ckeditor.js') }}"></script>

<script type="text/javascript">

$(document).ready(function (params) {

$("#image_picker").spartanMultiImagePicker({
    fieldName     : 'images[]',
    dropFileLabel : "Drop Here",

});

});


class MyUploadAdapter {
    // ...

    constructor( loader ) {
        // The file loader instance to use during the upload. It sounds scary but do not
        // worry — the loader will be passed into the adapter later on in this guide.
        this.loader = loader;
    }

    // Starts the upload process.
    upload() {
        return this.loader.file
            .then( file => new Promise( ( resolve, reject ) => {
                this._initRequest();
                this._initListeners( resolve, reject, file );
                this._sendRequest( file );
            } ) );
    }

    // Aborts the upload process.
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

    // Initializes XMLHttpRequest listeners.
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


ClassicEditor
        .create( document.querySelector( '#bodypart-tk' ), {
        extraPlugins: [ MyCustomUploadAdapterPlugin ],
    }  )
        .catch( error => {
            console.error( error );
        } );

        ClassicEditor
        .create( document.querySelector( '#bodypart-ru' ), {
        extraPlugins: [ MyCustomUploadAdapterPlugin ],
    }  )
        .catch( error => {
            console.error( error );
        } );

        ClassicEditor
        .create( document.querySelector( '#bodypart-en' ), {
        extraPlugins: [ MyCustomUploadAdapterPlugin ],
    }  )
        .catch( error => {
            console.error( error );
        } );

</script>

@endsection
