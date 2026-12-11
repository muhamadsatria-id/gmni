@php
    $berita = $berita ?? null;
    $publishedAt = $berita?->published_at?->copy()->locale('id');
    $penulis = $berita?->user?->name;
    $category = $berita?->kategori?->nama ?? 'Berita';
    $keywords = collect(preg_split('/[,;]+/', (string) ($berita?->kata_kunci ?? ''), -1, PREG_SPLIT_NO_EMPTY))
        ->map(fn (string $keyword) => trim($keyword))
        ->filter()
        ->values();
    $views = $berita?->views;
@endphp

@if ($berita)
    <section class="container max-w-6xl mx-auto px-gutter-lg pt-gutter-xl pb-gutter-lg">
        <div class="flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-on-surface-muted">
                <a href="{{ route('home') }}" class="hover:text-on-surface transition-colors duration-state-change">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('berita.index') }}" class="hover:text-on-surface transition-colors duration-state-change">Berita</a>
                <span aria-hidden="true">/</span>
                <span class="text-on-surface line-clamp-1">{{ $berita->judul }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-on-surface-muted">
                        <span class="text-primary">{{ $category }}</span>
                        @if ($publishedAt)
                            <span aria-hidden="true">·</span>
                            <time datetime="{{ $berita->published_at->toIso8601String() }}">{{ $publishedAt->translatedFormat('j F Y') }}</time>
                        @endif
                    </div>

                    <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface text-balance">
                        {{ $berita->judul }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-on-surface-muted">
                        @if ($penulis)
                            <p>Penulis: <span class="text-on-surface">{{ $penulis }}</span></p>
                        @endif
                        @if (is_numeric($views) && (int) $views > 0)
                            <p class="tabular-nums">{{ number_format((int) $views, 0, ',', '.') }} kali dibaca</p>
                        @endif
                    </div>

                    @if ($keywords->isNotEmpty())
                        <div class="flex flex-wrap gap-gutter-xs" aria-label="Kata kunci">
                            @foreach ($keywords as $keyword)
                                <span class="inline-flex items-center rounded bg-surface-container px-gutter-xs py-1 font-body text-body-sm text-on-surface-muted">{{ $keyword }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-surface border border-line rounded-lg overflow-hidden">
                        <img
                            src="{{ $berita->thumbnailUrl() }}"
                            alt="Foto berita {{ $berita->judul }}"
                            width="1200"
                            height="750"
                            loading="eager"
                            decoding="async"
                            class="w-full aspect-[16/10] object-cover bg-surface-container"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
