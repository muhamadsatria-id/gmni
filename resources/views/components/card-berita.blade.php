@props(['berita', 'href' => null])

@php
    $publishedAt = $berita->published_at?->copy()->locale('id');
    $category = $berita->kategori?->nama ?? 'Berita';
    $excerpt = \Illuminate\Support\Str::limit(strip_tags($berita->isi ?? ''), 140);
@endphp

<article
    id="berita-{{ $berita->id }}"
    {{ $attributes->merge(['class' => 'bg-surface border border-line rounded-lg overflow-hidden flex flex-col h-full scroll-mt-24']) }}
>
    <img
        src="{{ $berita->thumbnailUrl() }}"
        alt="Foto berita {{ $berita->judul }}"
        width="640"
        height="360"
        loading="lazy"
        decoding="async"
        class="w-full h-48 object-cover bg-surface-container"
    >

    <div class="p-gutter-md flex flex-col gap-gutter-sm flex-1">
        <div class="flex flex-col gap-gutter-xs">
            <p class="font-label text-label-sm text-on-surface-muted">
                <span class="text-primary">{{ $category }}</span>
                @if ($publishedAt)
                    <span aria-hidden="true">·</span>
                    <time datetime="{{ $berita->published_at->toIso8601String() }}">{{ $publishedAt->translatedFormat('j M Y') }}</time>
                @endif
            </p>

            <h3 class="font-title text-title-md text-on-surface line-clamp-2">
                @if ($href)
                    <a href="{{ $href }}" class="hover:text-primary transition-colors duration-state-change">{{ $berita->judul }}</a>
                @else
                    {{ $berita->judul }}
                @endif
            </h3>

            <p class="font-body text-body-sm text-on-surface-muted line-clamp-3">
                {{ $excerpt !== '' ? $excerpt : 'Ringkasan berita belum tersedia.' }}
            </p>
        </div>

        @if ($berita->user?->name || $href)
            <div class="mt-auto flex items-center justify-between gap-gutter-sm">
                @if ($berita->user?->name)
                    <p class="font-body text-body-sm text-on-surface-muted">{{ $berita->user->name }}</p>
                @endif

                @if ($href)
                    <a href="{{ $href }}" class="inline-flex min-h-11 items-center font-label text-label-md text-primary hover:text-primary-hover transition-colors duration-state-change">Baca selengkapnya</a>
                @endif
            </div>
        @endif
    </div>
</article>
