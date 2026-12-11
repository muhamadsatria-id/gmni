@extends('layout.app')

@section('title', 'Berita | ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya'))
@section('description', 'Kabar terbaru, siaran pers, dan dinamika gerakan DPC GMNI Sukabumi Raya.')

@section('content')
    <div id="berita">
        @include('partials.berita.sorotan')
        @include('partials.berita.grid-berita')
    </div>
@endsection
