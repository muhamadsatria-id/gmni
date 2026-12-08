@extends('layout.app')

@section('title', 'Karya Ilmiah | ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya'))
@section('description', 'Repositori karya ilmiah, esai, dan catatan pemikiran kader DPC GMNI Sukabumi Raya.')

@section('content')
    <div id="karya-ilmiah">
        @include('partials.karya.hero')
        @include('partials.karya.grid-karya')
    </div>
@endsection
