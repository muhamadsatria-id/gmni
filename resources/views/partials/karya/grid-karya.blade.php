@php
    $featured = $featured ?? null;
    $karya = $karya ?? null;
    $filteredTotal = $filteredTotal ?? 0;
    $totalPublished = $totalPublished ?? 0;
    $hasFilters = $hasFilters ?? false;
    $search = $search ?? '';
    $kategoriSlug = $kategoriSlug ?? '';
    $kategoriAktif = $kategoriAktif ?? null;

    $listHeading = $hasFilters
        ? ($search !== '' ? 'Hasil pencarian' : 'Karya berdasarkan kategori')
        : ($featured ? 'Karya lainnya' : 'Karya terbaru');

    if ($hasFilters) {
        if ($search !== '' && $kategoriAktif) {
            $listDescription = 'Untuk pencarian “'.$search.'” di kategori '.$kategoriAktif->nama.'.';
        } elseif ($search !== '') {
            $listDescription = 'Untuk pencarian “'.$search.'”.';
        } elseif ($kategoriAktif) {
            $listDescription = 'Karya dari kategori '.$kategoriAktif->nama.'.';
        } else {
            $listDescription = 'Hasil filter terpilih.';
        }
    } else {
        $listDescription = $featured
            ? 'Tulisan lain yang telah dipublikasikan.'
            : 'Tulisan kader yang telah dipublikasikan.';
    }

    $karyaTotal = $karya?->total() ?? 0;
    $featuredPenulis = $featured?->penulis_nama ?: $featured?->user?->name;
    $featuredDate = $featured?->published_at?->copy()->locale('id');
    $featuredExcerpt = $featured ? \Illuminate\Support\Str::limit(strip_tags($featured->abstrak ?: $featured->isi ?: ''), 320) : '';
    $featuredKeywords = $featured
        ? collect(preg_split('/[,;]+/', (string) $featured->kata_kunci, -1, PREG_SPLIT_NO_EMPTY))
            ->map(fn (string $keyword) => trim($keyword))
            ->filter()
            ->take(5)
        : collect();
@endphp

@if ($featured)
    <section id="karya-unggulan" class="container max-w-6xl mx-auto px-gutter-lg py-gutter-md scroll-mt-24">
        <div class="mb-gutter-lg flex flex-col gap-gutter-xs">
            <p class="font-label text-label-md text-primary">Sorotan</p>
            <h2 class="font-headline text-headline-md text-on-surface">Karya pilihan</h2>
        </div>

        <article id="karya-{{ $featured->id }}" class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch bg-surface border border-line rounded-lg overflow-hidden scroll-mt-24">
            <img
                src="{{ $featured->coverUrl() }}"
                alt="Sampul karya {{ $featured->judul }}"
                width="1200"
                height="800"
                loading="eager"
                decoding="async"
                class="lg:col-span-5 w-full h-72 lg:h-full object-cover bg-surface-container"
            >

            <div class="lg:col-span-7 p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-on-surface-muted">
                    <span class="text-primary">{{ $featured->kategori?->nama ?? 'Karya ilmiah' }}</span>
                    @if ($featuredDate)
                        <span aria-hidden="true">·</span>
                        <time datetime="{{ $featured->published_at->toIso8601String() }}">{{ $featuredDate->translatedFormat('j F Y') }}</time>
                    @endif
                </div>

                <h3 class="font-headline text-headline-md sm:text-headline-lg text-on-surface text-balance">
                    <a href="{{ route('ilmiyah.show', $featured->slug) }}" class="hover:text-primary transition-colors duration-state-change">
                        {{ $featured->judul }}
                    </a>
                </h3>

                @if ($featuredPenulis)
                    <p class="font-body text-body-sm text-on-surface-muted">
                        Penulis: <span class="text-on-surface">{{ $featuredPenulis }}</span>
                    </p>
                @endif

                <div class="flex flex-col gap-gutter-xs">
                    <p class="font-label text-label-sm text-on-surface-muted">Abstrak</p>
                    <p class="font-body text-body-md text-on-surface-muted text-pretty">
                        {{ $featuredExcerpt !== '' ? $featuredExcerpt : 'Abstrak belum tersedia.' }}
                    </p>
                </div>

                @if ($featuredKeywords->isNotEmpty())
                    <div class="mt-auto flex flex-col gap-gutter-xs pt-gutter-sm border-t border-line">
                        <p class="font-label text-label-sm text-on-surface-muted">Kata kunci</p>
                        <div class="flex flex-wrap gap-gutter-xs">
                            @foreach ($featuredKeywords as $keyword)
                                <span class="inline-flex items-center rounded bg-surface-container px-gutter-xs py-1 font-body text-body-sm text-on-surface-muted">{{ $keyword }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </article>
    </section>
@endif

<section id="daftar-karya" class="container max-w-6xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg scroll-mt-24">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-sm">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">{{ $listHeading }}</h2>
            <p class="font-body text-body-sm text-on-surface-muted">{{ $listDescription }}</p>
        </div>

        @if ($karyaTotal > 0)
            <p class="font-body text-body-sm text-on-surface-muted tabular-nums">{{ number_format($karyaTotal, 0, ',', '.') }} karya</p>
        @endif
    </div>

    @if ($karya?->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
            @foreach ($karya as $item)
                <x-card-karya :karya="$item" :href="route('ilmiyah.show', $item->slug)" />
            @endforeach
        </div>

        @if ($karya->hasPages())
            <nav aria-label="Navigasi halaman karya ilmiah" class="border-t border-line pt-gutter-md">
                {{ $karya->links() }}
            </nav>
        @endif
    @else
        <div class="rounded-lg border border-line bg-surface p-gutter-xl flex flex-col items-center gap-gutter-sm text-center">
            <img src="{{ asset('images/gmni-crest.jpg') }}" alt="" width="48" height="48" loading="lazy" decoding="async" class="w-12 h-12 object-contain">
            <p class="font-title text-title-md text-on-surface">
                @if ($hasFilters)
                    Tidak ada karya yang cocok.
                @elseif ($totalPublished === 0)
                    Belum ada karya yang dipublikasikan.
                @else
                    Belum ada karya lain.
                @endif
            </p>
            <p class="font-body text-body-sm text-on-surface-muted max-w-md">
                @if ($hasFilters)
                    Coba kata kunci lain atau pilih kategori yang berbeda.
                @elseif ($totalPublished === 0)
                    Karya ilmiah akan tampil setelah dipublikasikan melalui panel admin.
                @else
                    Karya terbaru sudah ditampilkan pada sorotan.
                @endif
            </p>

            @if ($hasFilters)
                <a href="{{ route('ilmiyah.index') }}" class="inline-flex items-center justify-center min-h-11 rounded bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary-hover transition-colors duration-state-change">Reset pencarian</a>
            @endif
        </div>
    @endif
</section>
