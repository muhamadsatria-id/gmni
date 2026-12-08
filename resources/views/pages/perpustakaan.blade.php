@extends('layout.app')

@section('title', 'Perpustakaan | ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya'))
@section('description', 'Katalog bacaan, kajian, dan dokumen publik DPC GMNI Sukabumi Raya.')

@section('content')
    <div id="perpustakaan">
        @include('partials.perpustakaan.hero')
        @include('partials.perpustakaan.grid-buku')
    </div>
@endsection
