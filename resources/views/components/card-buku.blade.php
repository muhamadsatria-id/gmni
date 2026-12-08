@props(['karya'])

@php
    $dokumenUrl = $karya->dokumenUrl();
@endphp

<article class="bg-surface border border-line rounded-md overflow-hidden flex flex-col h-full">
    <img
        src="{{ $karya->coverUrl() }}"
        alt="Sampul {{ $karya->judul }}"
        width="640"
        height="800"
        loading="lazy"
        decoding="async"
        class="w-full h-48 object-cover"
    >

    <div class="p-gutter-md flex flex-col gap-gutter-sm flex-1">
        <div class="flex flex-col gap-gutter-xs">
            <p class="font-body text-body-sm text-accent">{{ $karya->kategori?->nama ?: 'Tanpa kategori' }}</p>
            <h3 class="font-title text-title-md text-on-surface">{{ $karya->judul }}</h3>
            <p class="font-body text-body-sm text-on-surface-muted">{{ \Illuminate\Support\Str::limit($karya->abstrak ?: 'Ringkasan belum tersedia.', 110) }}</p>
            <p class="font-body text-body-sm text-on-surface-muted">{{ $karya->penulis_nama ?: 'Redaksi GMNI' }}</p>
        </div>

        <div class="mt-auto flex flex-wrap items-center gap-gutter-xs">
            @if ($dokumenUrl)
                <a href="{{ $dokumenUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Baca {{ $karya->judul }}" class="inline-flex items-center justify-center min-h-11 rounded bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary-hover transition-colors duration-state-change">Baca</a>
                <a href="{{ $dokumenUrl }}" download aria-label="Unduh {{ $karya->judul }}" class="inline-flex items-center justify-center min-h-11 rounded border border-line px-gutter-md font-label text-label-md text-on-surface hover:border-ink transition-colors duration-state-change">Unduh</a>
            @else
                <p class="font-body text-body-sm text-on-surface-muted">Dokumen belum tersedia.</p>
            @endif
        </div>
    </div>
</article>
