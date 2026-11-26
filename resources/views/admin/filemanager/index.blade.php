@extends('layouts.app')

@section('page_title', 'File Manager')

@section('third_party_stylesheets')
    <link rel="stylesheet" href="{{ asset('vendor/file-manager/css/file-manager.css') }}">
@endsection

@section('content')
    <div class="container-fluid">
        <x-admin.partials.page-header title="File Manager" :breadcrumbs="[
            ['label' => 'Esasy Sahypa', 'url' => route('home')],
            ['label' => 'File Manager'],
        ]" />

        <div class="card">
            <div class="card-body p-0">
                <div id="fm-main-block">
                    <div id="fm"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('third_party_scripts')

 <!-- File manager -->
 <script src="{{ asset('vendor/file-manager/js/file-manager.js') }}"></script>
 <script>
   document.addEventListener('DOMContentLoaded', function() {
     document.getElementById('fm-main-block').setAttribute('style', 'height:' + window.innerHeight + 'px');

     fm.$store.commit('fm/setFileCallBack', function(fileUrl) {
       window.opener.fmSetLink(fileUrl);
       window.close();
     });
   });
 </script>

@endsection
