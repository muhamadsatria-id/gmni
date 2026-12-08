@extends('layout.app')

@section('title', $pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya')
@section('description', $pengaturan?->tagline ?? 'Dewan Pimpinan Cabang Gerakan Mahasiswa Nasional Indonesia Sukabumi Raya.')

@section('content')
    @include('partials.home.hero')
    @include('partials.home.berita')
    @include('partials.home.karya')
    @include('partials.home.struktural')
    @include('partials.home.kalender')
    @include('partials.home.galeri')
@endsection
