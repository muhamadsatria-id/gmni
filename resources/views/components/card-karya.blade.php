@props(['karya', 'href' => null])

@php
    $publishedAt = $karya->published_at?->copy()->locale('id');
    $category = $karya->kategori?->nama ?? 'Karya ilmiah';
    $excerpt = \Illuminate\Support\Str::limit(strip_tags($karya->abstrak ?: $karya->isi ?: ''), 180);
    $penulis = $karya->penulis_nama ?: $karya->user?->name;
@endphp

<article
    id="karya-{{ $karya->id }}"
    {{ $attributes->merge(['class' => 'group relative bg-surface border border-line hover:border-primary/50 rounded-xl p-gutter-md flex flex-col gap-gutter-sm h-full scroll-mt-24 shadow-xs hover:shadow-md transition-all duration-state-change overflow-hidden']) }}
>
    {{-- Aksen garis tipis di atas kartu --}}
    <div class="h-1 w-full rounded-full bg-gradient-to-r from-primary via-primary-hover to-transparent opacity-80 group-hover:opacity-100 transition-opacity duration-state-change" aria-hidden="true"></div>

    {{-- Badge Kategori & Tanggal --}}
    <div class="flex flex-wrap items-center justify-between gap-gutter-xs font-label text-label-sm text-on-surface-muted">
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary/10 text-primary font-medium">
            {{ $category }}
        </span>
        @if ($publishedAt)
            <time datetime="{{ $karya->published_at->toIso8601String() }}" class="tabular-nums text-xs">
                {{ $publishedAt->translatedFormat('j F Y') }}
            </time>
        @endif
    </div>

    {{-- Judul Karya --}}
    <h3 class="font-title text-title-md sm:text-title-lg text-on-surface text-balance leading-snug line-clamp-3">
        @if ($href)
            <a href="{{ $href }}" class="hover:text-primary transition-colors duration-state-change">
                {{ $karya->judul }}
            </a>
        @else
            {{ $karya->judul }}
        @endif
    </h3>

    {{-- Cuplikan Abstrak dengan Aksen Garis Kiri --}}
    <p class="font-body text-body-sm text-on-surface-muted line-clamp-4 border-l-2 border-primary/30 pl-gutter-sm leading-relaxed">
        {{ $excerpt !== '' ? $excerpt : 'Abstrak belum tersedia.' }}
    </p>

    {{-- Info Penulis & Aksi Baca di Bagian Bawah --}}
    <div class="mt-auto pt-gutter-sm border-t border-line/70 flex flex-col gap-gutter-xs">
        @if ($penulis)
            <p class="font-body text-label-sm text-on-surface-muted flex items-center gap-1.5">
                <span class="material-symbols-outlined text-base text-primary/80" aria-hidden="true">person</span>
                <span>Penulis: <strong class="font-medium text-on-surface">{{ $penulis }}</strong></span>
            </p>
        @endif

        @if ($href)
            <div class="pt-1">
                <a
                    href="{{ $href }}"
                    class="inline-flex min-h-10 items-center gap-1.5 font-label text-label-md text-primary hover:text-primary-hover font-medium transition-colors duration-state-change"
                >
                    <span>Baca selengkapnya</span>
                    <span class="material-symbols-outlined text-base transition-transform duration-state-change group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        @endif
    </div>
</article>