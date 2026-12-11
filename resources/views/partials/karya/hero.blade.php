@php
    $kategoriList = $kategoriList ?? collect();
    $search = $search ?? '';
    $kategoriSlug = $kategoriSlug ?? '';
    $totalPublished = $totalPublished ?? 0;
    $filteredTotal = $filteredTotal ?? 0;
    $hasFilters = $hasFilters ?? false;
    $resultCount = $hasFilters ? $filteredTotal : $totalPublished;
@endphp

<section class="container max-w-6xl mx-auto px-gutter-lg pt-gutter-xl pb-gutter-md">
    <div class="bg-surface-dark text-on-surface-dark rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:items-end">
            <div class="lg:col-span-8 flex flex-col gap-gutter-sm">
                <p class="font-label text-label-md text-on-surface-dark-muted">Karya kader</p>
                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface-dark text-balance">
                    Repositori Karya Ilmiah &amp; Catatan Pemikiran Marhaenis
                </h1>
                <p class="font-body text-body-md text-on-surface-dark-muted max-w-2xl text-pretty">
                    Kumpulan esai, kajian, dan tulisan kader DPC GMNI Sukabumi Raya yang mendokumentasikan gagasan, riset, dan sikap intelektual organisasi.
                </p>
            </div>

            <div class="lg:col-span-4 flex lg:justify-end">
                <div class="bg-surface text-on-surface border border-line rounded-md px-gutter-md py-gutter-sm w-full sm:w-auto sm:min-w-48">
                    <p class="font-headline text-headline-md text-on-surface tabular-nums">{{ number_format($resultCount, 0, ',', '.') }}</p>
                    <p class="font-body text-body-sm text-on-surface-muted">{{ $hasFilters ? 'karya ditemukan' : 'karya dipublikasikan' }}</p>
                    @if ($hasFilters)
                        <p class="font-body text-body-sm text-on-surface-muted tabular-nums">dari {{ number_format($totalPublished, 0, ',', '.') }}</p>
                    @endif
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('ilmiyah.index') }}" class="bg-white text-on-primary-fixed rounded-md px-gutter-md py-gutter-sm flex flex-col gap-gutter-sm sm:flex-row sm:items-center" role="search">
            @if ($kategoriSlug !== '')
                <input type="hidden" name="kategori" value="{{ $kategoriSlug }}">
            @endif

            <div class="flex min-w-0 flex-1 items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                <label for="karya-search" class="sr-only">Cari karya ilmiah</label>
                <input
                    id="karya-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Cari judul, penulis, kata kunci, atau isi karya..."
                    class="min-w-0 flex-1 bg-transparent border-0 p-0 font-body text-body-md text-on-primary-fixed placeholder:text-ink/60 focus:ring-0"
                >
            </div>

            <div class="flex flex-wrap items-center gap-gutter-xs">
                <button type="submit" class="inline-flex items-center justify-center min-h-11 rounded bg-surface-dark px-gutter-sm font-label text-label-md text-on-surface-dark hover:bg-ink-soft transition-colors duration-state-change">Cari</button>
                @if ($hasFilters)
                    <a href="{{ route('ilmiyah.index') }}" class="inline-flex items-center justify-center min-h-11 rounded border border-ink/20 px-gutter-sm font-label text-label-md text-on-primary-fixed hover:bg-ink/10 transition-colors duration-state-change">Reset</a>
                @endif
            </div>
        </form>

        @if ($kategoriList->isNotEmpty())
            <div class="flex flex-wrap items-center gap-gutter-xs" aria-label="Filter kategori karya ilmiah">
                <a
                    href="{{ route('ilmiyah.index', array_filter(['q' => $search])) }}"
                    @if ($kategoriSlug === '') aria-current="true" @endif
                    @class([
                        'inline-flex items-center min-h-11 rounded-full border px-gutter-sm font-body text-body-sm transition-colors duration-state-change',
                        'border-primary bg-primary text-on-primary' => $kategoriSlug === '',
                        'border-outline-dark bg-transparent text-on-surface-dark-muted hover:border-on-surface-dark-muted hover:text-on-surface-dark' => $kategoriSlug !== '',
                    ])
                >
                    Semua karya
                    <span class="ml-gutter-xs tabular-nums">({{ number_format($totalPublished, 0, ',', '.') }})</span>
                </a>

                @foreach ($kategoriList as $kategori)
                    <a
                        href="{{ route('ilmiyah.index', array_filter(['q' => $search, 'kategori' => $kategori->slug])) }}"
                        @if ($kategoriSlug === $kategori->slug) aria-current="true" @endif
                        @class([
                            'inline-flex items-center min-h-11 rounded-full border px-gutter-sm font-body text-body-sm transition-colors duration-state-change',
                            'border-primary bg-primary text-on-primary' => $kategoriSlug === $kategori->slug,
                            'border-outline-dark bg-transparent text-on-surface-dark-muted hover:border-on-surface-dark-muted hover:text-on-surface-dark' => $kategoriSlug !== $kategori->slug,
                        ])
                    >
                        {{ $kategori->nama }}
                        <span class="ml-gutter-xs tabular-nums">({{ number_format($kategori->karya_count, 0, ',', '.') }})</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
