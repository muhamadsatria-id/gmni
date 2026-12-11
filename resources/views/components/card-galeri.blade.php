@props(['galeri'])

@php
    $tanggal = $galeri->tanggal_kegiatan?->copy()->locale('id');
    $category = $galeri->kategori?->nama;
@endphp

<article {{ $attributes->merge(['class' => 'group overflow-hidden rounded-xl bg-surface-container']) }}>
    <button
        type="button"
        class="relative block w-full overflow-hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-primary"
        data-galeri-open
        data-galeri-src="{{ $galeri->coverUrl() }}"
        data-galeri-title="{{ $galeri->nama }}"
        data-galeri-alt="Foto arsip {{ $galeri->nama }}"
        data-galeri-meta="{{ collect([$category, $tanggal?->translatedFormat('j F Y')])->filter()->implode(' · ') }}"
        aria-label="Buka foto {{ $galeri->nama }}"
    >
        <img
            src="{{ $galeri->coverUrl() }}"
            alt="Foto arsip {{ $galeri->nama }}"
            width="960"
            height="720"
            loading="lazy"
            decoding="async"
            class="w-full aspect-[4/3] object-cover transition-transform duration-300 ease-out group-hover:scale-[1.03]"
        >
    </button>
</article>
