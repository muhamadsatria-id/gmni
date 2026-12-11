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
    $fallbackImage = asset('images/home-berita.jpg');
@endphp

@if ($featured)
    <section id="berita-unggulan" class="container max-w-6xl mx-auto px-gutter-lg py-12 lg:py-16 flex flex-col gap-8 scroll-mt-24">
        <!-- {{-- Header Section --}}
        <div class="flex flex-col gap-2">
            <h2 class="section-title font-headline text-headline-md text-on-surface">
                Sorotan
            </h2>
            <p class="text-sm sm:text-base text-neutral-600 max-w-2xl">
                Kabar terkini kegiatan organisasi, siaran pers resmi, dan dinamika gerakan kader GMNI se-Sukabumi Raya.
            </p>
        </div> -->

        {{-- Grid 3 Kolom: 1 Card Besar di Kiri (col-span-2) & 2 Card Sejajar di Kanan --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-stretch">
            {{-- Kolom Kiri: 1 Card Utama Besar --}}
            <article id="berita-{{ $featured->id }}" class="lg:col-span-2 scroll-mt-24">
                <a
                    href="{{ route('berita.show', $featured->slug) }}"
                    class="group relative block w-full h-full min-h-[320px] sm:min-h-[400px] lg:min-h-[540px] rounded-2xl overflow-hidden bg-neutral-900 shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600"
                >
                    <img
                        src="{{ $featured->getFirstMediaUrl('thumbnail') ?: $featured->getFirstMediaUrl('gambar') ?: $fallbackImage }}"
                        alt="{{ $featured->judul }}"
                        width="1200"
                        height="675"
                        class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                        loading="eager"
                        decoding="async"
                    >

                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/55 to-black/15 opacity-0 group-hover:opacity-100 group-focus-visible:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6 sm:p-8">
                        <div class="translate-y-3 group-hover:translate-y-0 group-focus-visible:translate-y-0 transition-transform duration-300 flex flex-col gap-2.5 text-white">
                            <div class="flex flex-wrap items-center gap-2 text-xs font-medium text-neutral-300">
                                <span class="px-2.5 py-0.5 rounded-full bg-red-600 text-white font-semibold">
                                    {{ $featured->kategori?->nama ?? 'Berita' }}
                                </span>
                                @if ($featured->published_at)
                                    <span aria-hidden="true">•</span>
                                    <span>{{ $featured->published_at->locale('id')->translatedFormat('j F Y') }}</span>
                                @endif
                            </div>

                            <h3 class="text-xl sm:text-2xl font-bold leading-snug text-white line-clamp-2">
                                {{ \Illuminate\Support\Str::limit(strip_tags($featured->judul ?? ''), 50) }}
                            </h3>

                            <p class="text-sm text-neutral-200 leading-relaxed line-clamp-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($featured->isi ?? ''), 100) }}
                            </p>

                            <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary mt-1">
                                <span>Lihat Selengkapnya</span>
                                <span class="material-symbols-outlined text-base transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                            </span>
                        </div>
                    </div>
                </a>
            </article>

            {{-- Kolom Kanan: 3 Card Sekunder Sejajar Vertikal --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 lg:grid-rows-3 gap-6">
                @forelse ($secondary->take(3) as $item)
                    <article id="berita-{{ $item->id }}" class="scroll-mt-24">
                        <a
                            href="{{ route('berita.show', $item->slug) }}"
                            class="group relative block w-full h-full min-h-[220px] lg:min-h-0 rounded-2xl overflow-hidden bg-neutral-900 shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600"
                        >
                            <img
                                src="{{ $item->getFirstMediaUrl('thumbnail') ?: $item->getFirstMediaUrl('gambar') ?: $fallbackImage }}"
                                alt="{{ $item->judul }}"
                                width="600"
                                height="400"
                                class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                                loading="lazy"
                                decoding="async"
                            >

                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/60 to-black/15 opacity-0 group-hover:opacity-100 group-focus-visible:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-5">
                                <div class="translate-y-2.5 group-hover:translate-y-0 group-focus-visible:translate-y-0 transition-transform duration-300 flex flex-col gap-1.5 text-white">
                                    <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-medium text-neutral-300">
                                        <span class="px-2 py-0.5 rounded-full bg-red-600 text-white font-semibold">
                                            {{ $item->kategori?->nama ?? 'Berita' }}
                                        </span>
                                        @if ($item->published_at)
                                            <span aria-hidden="true">•</span>
                                            <span>{{ $item->published_at->locale('id')->translatedFormat('j F Y') }}</span>
                                        @endif
                                    </div>

                                    <h3 class="text-base font-bold leading-snug text-white line-clamp-2">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->judul ?? ''), 35) }}
                                    </h3>

                                    <p class="text-xs text-neutral-200 leading-relaxed line-clamp-2">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->isi ?? ''), 50) }}
                                    </p>

                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-primary mt-0.5">
                                        <span>Lihat Selengkapnya</span>
                                        <span class="material-symbols-outlined text-sm transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </article>
                @empty
                    <div class="lg:row-span-3 rounded-2xl border border-dashed border-neutral-300 bg-neutral-50 p-6 flex items-center justify-center text-center">
                        <p class="text-sm text-neutral-500">Belum ada berita lain yang dipublikasikan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endif
