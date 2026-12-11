@extends('layout.app')

@section('title', ($karya?->judul ?? 'Detail Karya Ilmiah') . ' | ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya'))
@section('description', \Illuminate\Support\Str::limit(strip_tags($karya?->abstrak ?: $karya?->isi ?: ''), 160, ''))

@section('content')
    <div id="detail-karya">
        @include('partials.detail-karya.hero')

        <section class="container max-w-6xl mx-auto px-gutter-lg pb-section">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                @include('partials.detail-karya.isi')
                @include('partials.detail-karya.bar-kanan')
            </div>
        </section>
    </div>
@endsection
