@extends('layout.app')

@section('title', 'Struktural | ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya'))
@section('description', 'Susunan pimpinan dan bidang DPC GMNI Sukabumi Raya.')

@section('content')
    @include('partials.struktural.struktur')
@endsection
