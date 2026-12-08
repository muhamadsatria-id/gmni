@extends('layout.app')

@section('title', 'Galeri | ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya'))
@section('description', 'Galeri dokumentasi dan arsip perjuangan DPC GMNI Sukabumi Raya.')

@section('content')
    <div id="galeri">
        @include('partials.galeri.hero')
        @include('partials.galeri.grid-galeri')
    </div>
@endsection
