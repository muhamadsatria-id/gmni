@extends('layout.app')

@section('title', ($berita?->judul ?? 'Detail Berita') . ' | ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya'))
@section('description', \Illuminate\Support\Str::limit(strip_tags($berita?->isi ?? ''), 160, ''))

@section('content')
    <div id="detail-berita">
        @include('partials.detail-berita.hero')

        <section class="container max-w-6xl mx-auto px-gutter-lg pb-section">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                @include('partials.detail-berita.isi')
                @include('partials.detail-berita.bar-kanan')
            </div>
        </section>
    </div>
@endsection
