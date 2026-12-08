@php
    $galeri = $galeri ?? null;
    $totalPublished = $totalPublished ?? 0;
    $filteredTotal = $filteredTotal ?? 0;
    $hasFilters = $hasFilters ?? false;
    $search = $search ?? '';
    $kategoriAktif = $kategoriAktif ?? null;
    $urutan = $urutan ?? 'terbaru';

    $listHeading = $hasFilters ? 'Arsip galeri' : 'Semua arsip';
    if ($search !== '' && $kategoriAktif) {
        $listDescription = 'Hasil pencarian “'.$search.'” pada kategori '.$kategoriAktif->nama.'.';
    } elseif ($search !== '') {
        $listDescription = 'Hasil pencarian “'.$search.'”.';
    } elseif ($kategoriAktif) {
        $listDescription = 'Arsip pada kategori '.$kategoriAktif->nama.'.';
    } elseif ($urutan === 'terlama') {
        $listDescription = 'Menampilkan arsip dari yang paling lama.';
    } else {
        $listDescription = 'Dokumentasi kegiatan dan arsip perjuangan yang telah dipublikasikan.';
    }

    $galeriTotal = $galeri?->total() ?? 0;
@endphp

<section id="arsip-galeri" class="max-w-6xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg scroll-mt-24">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-sm">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">{{ $listHeading }}</h2>
            <p class="font-body text-body-sm text-on-surface-muted">{{ $listDescription }}</p>
        </div>

        @if ($galeriTotal > 0)
            <p class="font-body text-body-sm text-on-surface-muted tabular-nums">{{ number_format($galeriTotal, 0, ',', '.') }} arsip</p>
        @endif
    </div>

    @if ($galeri?->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($galeri as $item)
                <x-card-galeri :galeri="$item" />
            @endforeach
        </div>

        @if ($galeri->hasPages())
            <nav aria-label="Navigasi halaman galeri" class="border-t border-line pt-gutter-md">
                {{ $galeri->links() }}
            </nav>
        @endif
    @else
        <div class="rounded-lg border border-line bg-surface p-gutter-xl flex flex-col items-center gap-gutter-sm text-center">
            <img src="{{ asset('images/gmni-crest.jpg') }}" alt="" width="48" height="48" loading="lazy" decoding="async" class="w-12 h-12 object-contain">
            <p class="font-title text-title-md text-on-surface">
                @if ($hasFilters)
                    Tidak ada arsip yang cocok.
                @elseif ($totalPublished === 0)
                    Belum ada arsip galeri.
                @else
                    Belum ada arsip untuk ditampilkan.
                @endif
            </p>
            <p class="font-body text-body-sm text-on-surface-muted max-w-md">
                @if ($hasFilters)
                    Coba kata kunci lain, ubah urutan, atau pilih kategori yang berbeda.
                @elseif ($totalPublished === 0)
                    Arsip galeri akan tampil setelah dipublikasikan melalui panel admin.
                @else
                    Coba muat ulang halaman beberapa saat lagi.
                @endif
            </p>

            @if ($hasFilters)
                <a href="{{ route('galeri.index') }}" class="inline-flex items-center justify-center min-h-11 rounded bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary-hover transition-colors duration-state-change">Reset filter</a>
            @endif
        </div>
    @endif
</section>
