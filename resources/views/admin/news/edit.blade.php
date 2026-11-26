@extends('layouts.app')

@section('page_title', 'Habary üýtget')

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="Habary üýtget" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'Habarlar', 'url' => route('news.index')],
            ['label' => 'Üýtget'],
        ]" />

        <div class="form-card-wrap form-card-wide">
            <div class="card">
                <form method="post" action="{{ route('news.update', $news->id) }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('patch')
                    <div class="card-body">
                        <x-admin.partials.lang-tabs :locales="['tk' => 'TM', 'ru' => 'RU', 'en' => 'EN']">
                            @foreach(['tk' => 'türkmençe', 'ru' => 'rusça', 'en' => 'iňlisçe'] as $code => $label)
                                <div class="lang-tab-panel {{ $code === 'tk' ? 'active' : '' }}" data-lang-panel="{{ $code }}">
                                    <div class="form-group">
                                        <label for="name-{{ $code }}">Sözbaşy ({{ $label }})</label>
                                        <input type="text" id="name-{{ $code }}"
                                            class="form-control {{ $errors->has('name_' . $code) ? 'is-invalid' : '' }}"
                                            name="name_{{ $code }}" value="{{ old('name_' . $code, $news->getTitleTranslationAttr($code)) }}"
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
                                    name="body_{{ $code }}" autocomplete="off">{!! $news->getBodyTranslationAttr($code) !!}</textarea>
                                @error('body_' . $code)
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        @endforeach

                        <div class="form-group">
                            <label for="images">Suratlar</label>
                            <div id="image_picker" class="row">
                                @if ($news->getMedia('news')->count() > 0)

                                    @foreach($news->getMedia('news') as  $photo)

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

                        <div class="form-group">
                            <label>Esasy habar</label>
                            <div class="d-flex" style="gap: 20px;">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="main" id="inlineRadio1" value="1" {{ $news->main ? 'checked' : '' }}>
                                    <label class="form-check-label" for="inlineRadio1">Hawa</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="main" id="inlineRadio2" value="0" {{ !$news->main ? 'checked' : '' }}>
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

<script  type="text/javascript"  src="{{asset('js/image_picker.min.js')}}"></script>

<script src="{{asset('js/ckeditor.js')}}"></script>

<script type="text/javascript">

$("#image_picker").spartanMultiImagePicker({
    fieldName     : 'images[]',
    dropFileLabel : "Drop Here",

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
