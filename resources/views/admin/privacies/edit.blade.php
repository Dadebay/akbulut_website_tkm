@extends('layouts.app')

@section('page_title', 'Privacy Policy teksti üýtget')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Privacy Policy teksti üýtget" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Privacy Policy text', 'url' => route('privacies.index')],
            ['label' => 'Üýtget'],
        ]" />

        <div class="form-card-wrap form-card-wide">
            <div class="card">
                <form method="post" action="{{ route('privacies.update', $privacy->id) }}" novalidate>
                    @csrf
                    @method('patch')
                    <div class="card-body">
                        @foreach(['tk' => 'Türkmençe', 'ru' => 'Rusça', 'en' => 'Iňlisçe'] as $code => $label)
                            <div class="form-group">
                                <label for="body-{{ $code }}">Tekst ({{ $label }})</label>
                                <textarea id="body-{{ $code }}"
                                    class="form-control {{ $errors->has('body_' . $code) ? 'is-invalid' : '' }}"
                                    name="body_{{ $code }}" autocomplete="off">{{ $privacy->getBodyTransArr($code) }}</textarea>
                                @error('body_' . $code)
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        @endforeach
                    </div>

                    <div class="form-sticky-footer">
                        <a href="{{ route('privacies.index') }}" class="btn btn-ghost">Yza</a>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-floppy-disk"></i> Ýatda sakla</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('third_party_scripts')

<script src="{{ asset('js/ckeditor.js') }}"></script>

<script type="text/javascript">

class MyUploadAdapter {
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


ClassicEditor
        .create( document.querySelector( '#body-tk' ), {
        extraPlugins: [ MyCustomUploadAdapterPlugin ],
    }  )
        .catch( error => {
            console.error( error );
        } );

        ClassicEditor
        .create( document.querySelector( '#body-ru' ), {
        extraPlugins: [ MyCustomUploadAdapterPlugin ],
    }  )
        .catch( error => {
            console.error( error );
        } );

        ClassicEditor
        .create( document.querySelector( '#body-en' ), {
        extraPlugins: [ MyCustomUploadAdapterPlugin ],
    }  )
        .catch( error => {
            console.error( error );
        } );

</script>

@endsection
