@extends('layout.app')

@section('title', 'Tentang Kami | ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya'))
@section('description', 'Profil, sejarah, nilai, dan cakupan organisasi DPC GMNI Sukabumi Raya.')

@section('content')
    <div id="tentang-kami">
        @include('partials.tentang.hero')
        @include('partials.tentang.sejarah')
        @include('partials.tentang.trisila')
        @include('partials.tentang.jejak')
        @include('partials.tentang.maps-sebaran')
    </div>
@endsection
