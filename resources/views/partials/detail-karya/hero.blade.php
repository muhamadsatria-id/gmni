@php
    $karya = $karya ?? null;
    $pengaturan = $pengaturan ?? null;
    $publishedAt = $karya?->published_at?->copy()->locale('id');
    $penulis = $karya?->penulis_nama ?: $karya?->user?->name;
    $category = $karya?->kategori?->nama ?? 'Karya ilmiah';
    $keywords = collect(preg_split('/[,;]+/', (string) ($karya?->kata_kunci ?? ''), -1, PREG_SPLIT_NO_EMPTY))
        ->map(fn (string $keyword) => trim($keyword))
        ->filter()
        ->values();
    $shareUrl = $karya ? route('ilmiyah.show', $karya->slug) : route('ilmiyah.index');
@endphp

@if ($karya)
    <section class="container max-w-6xl mx-auto px-gutter-lg pt-gutter-xl pb-gutter-lg">
        <div class="flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-gutter-xs font-body text-body-sm text-on-surface-muted">
                <a href="{{ route('home') }}" class="hover:text-on-surface transition-colors duration-state-change">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('ilmiyah.index') }}" class="hover:text-on-surface transition-colors duration-state-change">Karya Ilmiah</a>
                <span aria-hidden="true">/</span>
                <span class="text-on-surface line-clamp-1">{{ $karya->judul }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-on-surface-muted">
                        <span class="text-primary">{{ $category }}</span>
                        @if ($publishedAt)
                            <span aria-hidden="true">·</span>
                            <time datetime="{{ $karya->published_at->toIso8601String() }}">{{ $publishedAt->translatedFormat('j F Y') }}</time>
                        @endif
                    </div>

                    <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface text-balance">
                        {{ $karya->judul }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-gutter-md font-body text-body-sm text-on-surface-muted">
                        @if ($penulis)
                            <p>Penulis: <span class="text-on-surface">{{ $penulis }}</span></p>
                        @endif
                        <p class="tabular-nums">{{ $karya->jumlahHalamanLabel() }}</p>
                        <p>{{ $karya->formatBerkasLabel() }}</p>
                    </div>

                    @if ($keywords->isNotEmpty())
                        <div class="flex flex-wrap gap-gutter-xs" aria-label="Kata kunci">
                            @foreach ($keywords as $keyword)
                                <span class="inline-flex items-center rounded bg-surface-container px-gutter-xs py-1 font-body text-body-sm text-on-surface-muted">{{ $keyword }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-4">
                    <div class="bg-surface border border-line rounded-lg overflow-hidden">
                        <img
                            src="{{ $karya->coverUrl() }}"
                            alt="Sampul karya {{ $karya->judul }}"
                            width="960"
                            height="1200"
                            loading="eager"
                            decoding="async"
                            class="w-full aspect-[4/5] object-cover bg-surface-container"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
