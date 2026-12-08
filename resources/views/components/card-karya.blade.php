@props(['karya', 'href' => null])

@php
    $publishedAt = $karya->published_at?->copy()->locale('id');
    $category = $karya->kategori?->nama ?? 'Karya ilmiah';
    $excerpt = \Illuminate\Support\Str::limit(strip_tags($karya->abstrak ?: $karya->isi ?: ''), 180);
    $penulis = $karya->penulis_nama ?: $karya->user?->name;
    $keywords = collect(preg_split('/[,;]+/', (string) $karya->kata_kunci, -1, PREG_SPLIT_NO_EMPTY))
        ->map(fn (string $keyword) => trim($keyword))
        ->filter()
        ->take(3);
@endphp

<article
    id="karya-{{ $karya->id }}"
    {{ $attributes->merge(['class' => 'bg-surface border border-line rounded-lg overflow-hidden grid grid-cols-1 sm:grid-cols-12 h-full scroll-mt-24']) }}
>
    <img
        src="{{ $karya->coverUrl() }}"
        alt="Sampul karya {{ $karya->judul }}"
        width="640"
        height="800"
        loading="lazy"
        decoding="async"
        class="sm:col-span-4 w-full h-56 sm:h-full object-cover bg-surface-container"
    >

    <div class="sm:col-span-8 p-gutter-md flex flex-col gap-gutter-sm min-w-0">
        <div class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-on-surface-muted">
            <span class="text-primary">{{ $category }}</span>
            @if ($publishedAt)
                <span aria-hidden="true">·</span>
                <time datetime="{{ $karya->published_at->toIso8601String() }}">{{ $publishedAt->translatedFormat('j F Y') }}</time>
            @endif
        </div>

        <h3 class="font-title text-title-md sm:text-title-lg text-on-surface text-balance line-clamp-3">
            @if ($href)
                <a href="{{ $href }}" class="hover:text-primary transition-colors duration-state-change">{{ $karya->judul }}</a>
            @else
                {{ $karya->judul }}
            @endif
        </h3>

        @if ($penulis)
            <p class="font-body text-body-sm text-on-surface-muted">
                Penulis: <span class="text-on-surface">{{ $penulis }}</span>
            </p>
        @endif

        <p class="font-body text-body-sm text-on-surface-muted line-clamp-4">
            {{ $excerpt !== '' ? $excerpt : 'Abstrak belum tersedia.' }}
        </p>

        <div class="mt-auto flex flex-col gap-gutter-sm pt-gutter-xs">
            @if ($keywords->isNotEmpty())
                <div class="flex flex-wrap gap-gutter-xs" aria-label="Kata kunci">
                    @foreach ($keywords as $keyword)
                        <span class="inline-flex items-center rounded bg-surface-container px-gutter-xs py-1 font-body text-body-sm text-on-surface-muted">{{ $keyword }}</span>
                    @endforeach
                </div>
            @endif

            @if ($href)
                <a href="{{ $href }}" class="inline-flex min-h-11 items-center gap-gutter-xs font-label text-label-md text-primary hover:text-primary-hover transition-colors duration-state-change">
                    <span>Baca karya</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            @endif
        </div>
    </div>
</article>
