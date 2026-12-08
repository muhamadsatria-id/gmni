@extends('layout.app')

@section('title', 'Kalender | ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya'))
@section('description', 'Kalender agenda dan kegiatan DPC GMNI Sukabumi Raya.')

@section('content')
    <div id="kalender">
        @include('partials.kalender.hero')
        @include('partials.kalender.roadmap')
    </div>
@endsection
