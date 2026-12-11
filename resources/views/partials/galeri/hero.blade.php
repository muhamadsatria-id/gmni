    @php
        $kategoriList = $kategoriList ?? collect();
        $search = $search ?? '';
        $kategoriSlug = $kategoriSlug ?? '';
        $urutan = $urutan ?? 'terbaru';
        $totalPublished = $totalPublished ?? 0;
        $filteredTotal = $filteredTotal ?? 0;
        $hasFilters = $hasFilters ?? false;
        $resultCount = $hasFilters ? $filteredTotal : $totalPublished;

        $chipBase = 'inline-flex items-center min-h-11 rounded-sm border px-gutter-sm font-label text-label-sm transition-colors duration-state-change';
        $chipActive = 'border-primary bg-primary text-on-primary hover:bg-primary-hover';
        $chipIdle = 'border-line bg-surface text-on-surface hover:border-ink';
    @endphp

    <section class="container max-w-6xl mx-auto px-gutter-lg pt-gutter-xl pb-gutter-md">
        <div class="bg-surface-dark text-on-surface-dark rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:items-end">
                <div class="lg:col-span-8 flex flex-col gap-gutter-sm">
                    <p class="font-label text-label-md text-on-surface-dark-muted">Arsip visual</p>
                    <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface-dark text-balance">
                        Galeri Dokumentasi &amp; Arsip Perjuangan GMNI SUKABUMI RAYA
                    </h1>
                    <p class="font-body text-body-md text-on-surface-dark-muted max-w-2xl text-pretty">
                        Dokumentasi kegiatan, aksi, dan jejak kerja kader DPC GMNI Sukabumi Raya yang tersimpan sebagai arsip organisasi.
                    </p>
                </div>

                <div class="lg:col-span-4 flex lg:justify-end">
                    <div class="bg-surface text-on-surface border border-line rounded-md px-gutter-md py-gutter-sm w-full sm:w-auto sm:min-w-48">
                        <p class="font-headline text-headline-md text-on-surface tabular-nums">{{ number_format($resultCount, 0, ',', '.') }}</p>
                        <p class="font-body text-body-sm text-on-surface-muted">{{ $hasFilters ? 'arsip ditemukan' : 'arsip galeri' }}</p>
                        @if ($hasFilters)
                            <p class="font-body text-body-sm text-on-surface-muted tabular-nums">dari {{ number_format($totalPublished, 0, ',', '.') }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <form method="GET" action="{{ route('galeri.index') }}" class="bg-white text-on-primary-fixed rounded-md px-gutter-md py-gutter-sm flex flex-col gap-gutter-sm sm:flex-row sm:items-center" role="search">
                @if ($kategoriSlug !== '')
                    <input type="hidden" name="kategori" value="{{ $kategoriSlug }}">
                @endif
                @if ($urutan !== 'terbaru')
                    <input type="hidden" name="urutan" value="{{ $urutan }}">
                @endif

                <div class="flex min-w-0 flex-1 items-center gap-gutter-sm">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                    <label for="galeri-search" class="sr-only">Cari arsip galeri</label>
                    <input
                        id="galeri-search"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari berdasarkan judul arsip..."
                        class="min-w-0 flex-1 bg-transparent border-0 p-0 font-body text-body-md text-on-primary-fixed placeholder:text-ink/60 focus:ring-0"
                    >
                </div>

                <div class="flex flex-wrap items-center gap-gutter-xs">
                    <button type="submit" class="inline-flex items-center justify-center min-h-11 rounded bg-surface-dark px-gutter-sm font-label text-label-md text-on-surface-dark hover:bg-ink-soft transition-colors duration-state-change">Cari</button>
                    @if ($search !== '' || $kategoriSlug !== '' || $urutan !== 'terbaru')
                        <a href="{{ route('galeri.index') }}" class="inline-flex items-center justify-center min-h-11 rounded border border-ink/20 px-gutter-sm font-label text-label-md text-on-primary-fixed hover:bg-ink/10 transition-colors duration-state-change">Reset</a>
                    @endif
                </div>
            </form>

            <div class="flex flex-wrap items-center gap-gutter-xs" aria-label="Urutan dan kategori galeri">
                <a
                    href="{{ route('galeri.index', array_filter(['q' => $search, 'kategori' => $kategoriSlug, 'urutan' => 'terbaru'])) }}"
                    @if ($urutan === 'terbaru') aria-current="true" @endif
                    @class([$chipBase, $chipActive => $urutan === 'terbaru', $chipIdle => $urutan !== 'terbaru'])
                >Terbaru</a>

                <a
                    href="{{ route('galeri.index', array_filter(['q' => $search, 'kategori' => $kategoriSlug, 'urutan' => 'terlama'])) }}"
                    @if ($urutan === 'terlama') aria-current="true" @endif
                    @class([$chipBase, $chipActive => $urutan === 'terlama', $chipIdle => $urutan !== 'terlama'])
                >Terlama</a>

                <a
                    href="{{ route('galeri.index', array_filter(['q' => $search, 'urutan' => $urutan !== 'terbaru' ? $urutan : null])) }}"
                    @if ($kategoriSlug === '') aria-current="true" @endif
                    @class([$chipBase, $chipActive => $kategoriSlug === '', $chipIdle => $kategoriSlug !== ''])
                >
                    Semua galeri
                    <span class="ml-gutter-xs tabular-nums">({{ number_format($totalPublished, 0, ',', '.') }})</span>
                </a>

                @foreach ($kategoriList as $kategori)
                    <a
                        href="{{ route('galeri.index', array_filter(['q' => $search, 'kategori' => $kategori->slug, 'urutan' => $urutan !== 'terbaru' ? $urutan : null])) }}"
                        @if ($kategoriSlug === $kategori->slug) aria-current="true" @endif
                        @class([$chipBase, $chipActive => $kategoriSlug === $kategori->slug, $chipIdle => $kategoriSlug !== $kategori->slug])
                    >
                        {{ $kategori->nama }}
                        <span class="ml-gutter-xs tabular-nums">({{ number_format($kategori->galeri_count ?? 0, 0, ',', '.') }})</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
