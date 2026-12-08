@php
    $featured = $featured ?? null;
    $secondary = $secondary ?? collect();
    $berita = $berita ?? null;
    $filteredTotal = $filteredTotal ?? 0;
    $totalPublished = $totalPublished ?? 0;
    $hasFilters = $hasFilters ?? false;
    $search = $search ?? '';
    $kategoriSlug = $kategoriSlug ?? '';
    $kategoriAktif = $kategoriAktif ?? null;

    $listHeading = $hasFilters
        ? ($search !== '' ? 'Hasil pencarian' : 'Berita kategori')
        : ($featured ? 'Berita lainnya' : 'Berita terbaru');

    if ($hasFilters) {
        if ($search !== '' && $kategoriAktif) {
            $listDescription = 'Untuk pencarian “'.$search.'” di kategori '.$kategoriAktif->nama.'.';
        } elseif ($search !== '') {
            $listDescription = 'Untuk pencarian “'.$search.'”.';
        } elseif ($kategoriAktif) {
            $listDescription = 'Berita dari kategori '.$kategoriAktif->nama.'.';
        } else {
            $listDescription = 'Hasil filter terpilih.';
        }
    } else {
        $listDescription = $featured
            ? 'Kabar lain dari DPC GMNI Sukabumi Raya.'
            : 'Kabar terbaru dari DPC GMNI Sukabumi Raya.';
    }

    $beritaTotal = $berita?->total() ?? 0;
@endphp

@if ($featured)
    <section id="berita-unggulan" class="max-w-6xl mx-auto px-gutter-lg py-gutter-md scroll-mt-24">
        <div class="mb-gutter-lg flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Sorotan</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
            <article
                id="berita-{{ $featured->id }}"
                @class([
                    'flex flex-col gap-gutter-md scroll-mt-24',
                    'lg:col-span-7' => $secondary->isNotEmpty(),
                    'lg:col-span-12' => $secondary->isEmpty(),
                ])
            >
                <img
                    src="{{ $featured->thumbnailUrl() }}"
                    alt="Foto berita {{ $featured->judul }}"
                    width="1200"
                    height="750"
                    loading="eager"
                    decoding="async"
                    class="w-full aspect-[16/10] object-cover rounded-lg bg-surface-container"
                >

                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex flex-wrap items-center gap-gutter-xs font-label text-label-sm text-on-surface-muted">
                        <span class="text-primary">{{ $featured->kategori?->nama ?? 'Berita' }}</span>
                        @if ($featured->published_at)
                            <span aria-hidden="true">·</span>
                            <time datetime="{{ $featured->published_at->toIso8601String() }}">
                                {{ $featured->published_at->copy()->locale('id')->translatedFormat('j F Y') }}
                            </time>
                        @endif
                    </div>

                    <h3 class="font-headline text-headline-md sm:text-headline-lg text-on-surface text-balance">
                        <a href="{{ route('berita.show', $featured->slug) }}" class="hover:text-primary transition-colors duration-state-change">
                            {{ $featured->judul }}
                        </a>
                    </h3>

                    <p class="font-body text-body-md text-on-surface-muted text-pretty">
                        {{ \Illuminate\Support\Str::limit(strip_tags($featured->isi ?? ''), 280) }}
                    </p>

                    @if ($featured->user?->name)
                        <p class="font-body text-body-sm text-on-surface-muted">{{ $featured->user->name }}</p>
                    @endif
                </div>
            </article>

            @if ($secondary->isNotEmpty())
                <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                    @foreach ($secondary as $item)
                        <article id="berita-{{ $item->id }}" class="bg-surface-container rounded-md p-gutter-md grid grid-cols-12 gap-gutter-md items-center scroll-mt-24">
                            <img
                                src="{{ $item->thumbnailUrl() }}"
                                alt="Foto berita {{ $item->judul }}"
                                width="480"
                                height="320"
                                loading="lazy"
                                decoding="async"
                                class="col-span-5 h-28 w-full object-cover rounded bg-surface"
                            >

                            <div class="col-span-7 flex min-w-0 flex-col gap-gutter-xs">
                                <p class="font-label text-label-sm text-on-surface-muted">
                                    <span class="text-primary">{{ $item->kategori?->nama ?? 'Berita' }}</span>
                                    @if ($item->published_at)
                                        <span aria-hidden="true">·</span>
                                        <time datetime="{{ $item->published_at->toIso8601String() }}">
                                            {{ $item->published_at->copy()->locale('id')->translatedFormat('j M Y') }}
                                        </time>
                                    @endif
                                </p>

                                <h3 class="font-title text-title-md text-on-surface line-clamp-2">
                                    <a href="{{ route('berita.show', $item->slug) }}" class="hover:text-primary transition-colors duration-state-change">{{ $item->judul }}</a>
                                </h3>

                                <p class="font-body text-body-sm text-on-surface-muted line-clamp-2">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->isi ?? ''), 120) }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif

<section id="berita-terbaru" class="max-w-6xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg scroll-mt-24">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-sm">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">{{ $listHeading }}</h2>
            <p class="font-body text-body-sm text-on-surface-muted">{{ $listDescription }}</p>
        </div>

        @if ($beritaTotal > 0)
            <p class="font-body text-body-sm text-on-surface-muted tabular-nums">{{ number_format($beritaTotal, 0, ',', '.') }} berita</p>
        @endif
    </div>

    @if ($berita?->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($berita as $item)
                <x-card-berita :berita="$item" :href="route('berita.show', $item->slug)" />
            @endforeach
        </div>

        @if ($berita->hasPages())
            <nav aria-label="Navigasi halaman berita" class="border-t border-line pt-gutter-md">
                {{ $berita->links() }}
            </nav>
        @endif
    @else
        <div class="rounded-lg border border-line bg-surface p-gutter-xl flex flex-col items-center gap-gutter-sm text-center">
            <img src="{{ asset('images/gmni-crest.jpg') }}" alt="" width="48" height="48" loading="lazy" decoding="async" class="w-12 h-12 object-contain">
            <p class="font-title text-title-md text-on-surface">
                @if ($hasFilters)
                    Tidak ada berita yang cocok.
                @elseif ($totalPublished === 0)
                    Belum ada berita yang dipublikasikan.
                @else
                    Belum ada berita lain.
                @endif
            </p>
            <p class="font-body text-body-sm text-on-surface-muted max-w-md">
                @if ($hasFilters)
                    Coba kata kunci lain atau pilih kategori yang berbeda.
                @elseif ($totalPublished === 0)
                    Berita akan tampil setelah dipublikasikan melalui panel admin.
                @else
                    Berita terbaru sudah tampil di sorotan.
                @endif
            </p>

            @if ($hasFilters)
                <a href="{{ route('berita.index') }}" class="inline-flex items-center justify-center min-h-11 rounded bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary-hover transition-colors duration-state-change">Reset pencarian</a>
            @endif
        </div>
    @endif
</section>
