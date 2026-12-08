@extends('layout.app')

@section('title', 'Anggota | ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya'))
@section('description', 'Database kader dan anggota DPC GMNI Sukabumi Raya, lengkap dengan data komisariat, kaderisasi, strata pendidikan, dan jabatan struktural.')

@section('content')
    <div id="anggota">
        @include('partials.anggota.hero')
        @include('partials.anggota.table-data')
        @include('partials.anggota.kta')
    </div>
@endsection
