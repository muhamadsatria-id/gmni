@php
    $featured = $featured ?? collect();
    $karya = $karya ?? null;
    $filteredTotal = $filteredTotal ?? 0;
    $hasFilters = $hasFilters ?? false;
    $featuredMain = $featured->first();
    $featuredRest = $featured->slice(1)->values();
    $featuredDokumen = $featuredMain?->dokumenUrl();
    $catalogHeading = $featured->isNotEmpty() ? 'Koleksi lainnya' : 'Katalog koleksi';
@endphp

@if ($featuredMain)
    <section id="koleksi-unggulan" class="max-w-6xl mx-auto px-gutter-lg py-gutter-md scroll-mt-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
            <article class="lg:col-span-7 bg-surface-dark text-on-surface-dark rounded-lg p-gutter-lg sm:p-gutter-xl grid grid-cols-1 sm:grid-cols-12 gap-gutter-lg">
                <div class="sm:col-span-5 flex flex-col gap-gutter-md">
                    <img
                        src="{{ $featuredMain->coverUrl() }}"
                        alt="Sampul {{ $featuredMain->judul }}"
                        width="640"
                        height="800"
                        loading="eager"
                        decoding="async"
                        class="w-full h-64 sm:h-80 lg:h-full object-cover rounded-md"
                    >

                    <div class="grid grid-cols-2 gap-gutter-sm">
                        @if ($featuredDokumen)
                            <a href="{{ $featuredDokumen }}" target="_blank" rel="noopener noreferrer" aria-label="Baca online {{ $featuredMain->judul }}" class="inline-flex items-center justify-center min-h-11 rounded bg-brand px-gutter-sm font-label text-label-md text-on-primary-fixed hover:bg-brand-dark transition-colors duration-state-change">Baca online</a>
                            <a href="{{ $featuredDokumen }}" download aria-label="Unduh {{ $featuredMain->judul }}" class="inline-flex items-center justify-center min-h-11 rounded border border-outline-dark px-gutter-sm font-label text-label-md text-on-surface-dark hover:bg-ink-soft transition-colors duration-state-change">Unduh</a>
                        @else
                            <p class="col-span-2 font-body text-body-sm text-on-surface-dark-muted">Dokumen belum tersedia.</p>
                        @endif
                    </div>
                </div>

                <div class="sm:col-span-7 flex flex-col justify-between gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-sm">
                        <p class="font-body text-body-sm text-on-surface-dark-muted">{{ $featuredMain->kategori?->nama ?: 'Tanpa kategori' }}</p>
                        <h2 class="font-headline text-headline-md sm:text-headline-lg text-on-surface-dark uppercase tracking-tight">{{ $featuredMain->judul }}</h2>
                        <p class="font-body text-body-md text-on-surface-dark-muted">{{ \Illuminate\Support\Str::limit($featuredMain->abstrak ?: 'Ringkasan belum tersedia.', 300) }}</p>
                        <p class="font-body text-body-sm text-on-surface-dark-muted">{{ $featuredMain->penulis_nama ?: 'Redaksi GMNI' }}</p>
                    </div>

                    <dl class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-sm rounded-md bg-brand p-gutter-sm text-on-primary-fixed">
                        <div class="flex flex-col gap-gutter-xs">
                            <dt class="font-body text-body-sm">Halaman</dt>
                            <dd class="font-label text-label-md tabular-nums">{{ $featuredMain->jumlahHalamanLabel() }}</dd>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <dt class="font-body text-body-sm">Format</dt>
                            <dd class="font-label text-label-md">{{ $featuredMain->formatBerkasLabel() }}</dd>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <dt class="font-body text-body-sm">Ukuran</dt>
                            <dd class="font-label text-label-md tabular-nums">{{ $featuredMain->ukuranFileLabel() }}</dd>
                        </div>
                        <div class="flex flex-col gap-gutter-xs">
                            <dt class="font-body text-body-sm">Terbit</dt>
                            <dd class="font-label text-label-md tabular-nums">{{ $featuredMain->published_at?->format('M Y') ?: '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </article>

            @if ($featuredRest->isNotEmpty())
                <div class="lg:col-span-5 bg-surface-dark text-on-surface-dark rounded-lg p-gutter-lg sm:p-gutter-xl flex flex-col justify-between gap-gutter-lg">
                    @foreach ($featuredRest as $item)
                        @php
                            $dokumenUrl = $item->dokumenUrl();
                        @endphp

                        <article class="flex flex-col gap-gutter-sm">
                            <div class="grid grid-cols-12 gap-gutter-md items-start">
                                <img
                                    src="{{ $item->coverUrl() }}"
                                    alt="Sampul {{ $item->judul }}"
                                    width="480"
                                    height="600"
                                    loading="lazy"
                                    decoding="async"
                                    class="col-span-5 sm:col-span-4 h-28 w-full object-cover rounded"
                                >
                                <div class="col-span-7 sm:col-span-8 flex flex-col gap-gutter-xs">
                                    <p class="font-body text-body-sm text-on-surface-dark-muted">{{ $item->kategori?->nama ?: 'Tanpa kategori' }}</p>
                                    <h3 class="font-label text-label-lg text-on-surface-dark">{{ $item->judul }}</h3>
                                    <p class="font-body text-body-sm text-on-surface-dark-muted">{{ \Illuminate\Support\Str::limit($item->abstrak ?: 'Ringkasan belum tersedia.', 100) }}</p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                <p class="font-body text-body-sm text-on-surface-dark-muted tabular-nums">
                                    {{ $item->jumlahHalamanLabel() }}
                                    <span aria-hidden="true">|</span>
                                    {{ $item->ukuranFileLabel() }}
                                </p>

                                @if ($dokumenUrl)
                                    <div class="flex items-center gap-gutter-xs">
                                        <a href="{{ $dokumenUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Baca {{ $item->judul }}" class="inline-flex items-center justify-center min-h-11 rounded bg-brand px-gutter-sm font-label text-label-md text-on-primary-fixed hover:bg-brand-dark transition-colors duration-state-change">Baca</a>
                                        <a href="{{ $dokumenUrl }}" download aria-label="Unduh {{ $item->judul }}" class="inline-flex items-center justify-center min-h-11 rounded border border-outline-dark px-gutter-sm font-label text-label-md text-on-surface-dark hover:bg-ink-soft transition-colors duration-state-change">Unduh</a>
                                    </div>
                                @else
                                    <p class="font-body text-body-sm text-on-surface-dark-muted">Dokumen belum tersedia.</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif

<section id="katalog" class="max-w-6xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg scroll-mt-24">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-sm">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">{{ $catalogHeading }}</h2>
            <p class="font-body text-body-sm text-on-surface-muted">
                {{ $hasFilters ? 'Hasil pencarian dan filter aktif.' : 'Koleksi yang sudah dipublikasikan.' }}
            </p>
        </div>

        @if ($karya->total() > 0)
            <p class="font-body text-body-sm text-on-surface-muted tabular-nums">{{ number_format($karya->total(), 0, ',', '.') }} koleksi</p>
        @endif
    </div>

    @if ($karya->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
            @foreach ($karya as $item)
                <x-card-buku :karya="$item" />
            @endforeach
        </div>

        @if ($karya->hasPages())
            <nav aria-label="Navigasi halaman katalog" class="flex flex-col gap-gutter-sm border-t border-line pt-gutter-md">
                <div class="flex items-center justify-between gap-gutter-md">
                    <p class="font-body text-body-sm text-on-surface-muted tabular-nums">Halaman {{ $karya->currentPage() }} dari {{ $karya->lastPage() }}</p>

                    <div class="flex items-center gap-gutter-sm">
                        @if ($karya->onFirstPage())
                            <span class="inline-flex items-center justify-center min-h-11 rounded border border-line px-gutter-md font-label text-label-md text-on-surface-muted cursor-not-allowed" aria-disabled="true">Sebelumnya</span>
                        @else
                            <a href="{{ $karya->previousPageUrl() }}#katalog" class="inline-flex items-center justify-center min-h-11 rounded border border-line px-gutter-md font-label text-label-md text-on-surface hover:border-ink transition-colors duration-state-change">Sebelumnya</a>
                        @endif

                        @if ($karya->hasMorePages())
                            <a href="{{ $karya->nextPageUrl() }}#katalog" class="inline-flex items-center justify-center min-h-11 rounded border border-line px-gutter-md font-label text-label-md text-on-surface hover:border-ink transition-colors duration-state-change">Berikutnya</a>
                        @else
                            <span class="inline-flex items-center justify-center min-h-11 rounded border border-line px-gutter-md font-label text-label-md text-on-surface-muted cursor-not-allowed" aria-disabled="true">Berikutnya</span>
                        @endif
                    </div>
                </div>

                <div class="h-1.5 rounded-full bg-line overflow-hidden" role="progressbar" aria-label="Kemajuan halaman katalog" aria-valuemin="1" aria-valuemax="{{ $karya->lastPage() }}" aria-valuenow="{{ $karya->currentPage() }}">
                    <div class="h-full bg-primary rounded-full" style="width: {{ ($karya->currentPage() / $karya->lastPage()) * 100 }}%"></div>
                </div>
            </nav>
        @endif
    @else
        <div class="rounded-lg border border-line bg-surface p-gutter-xl flex flex-col items-center gap-gutter-sm text-center">
            <img src="{{ asset('images/gmni-crest.jpg') }}" alt="" width="48" height="48" loading="lazy" decoding="async" class="w-12 h-12 object-contain">
            <p class="font-title text-title-md text-on-surface">
                @if ($filteredTotal === 0)
                    {{ $hasFilters ? 'Tidak ada koleksi yang cocok.' : 'Koleksi belum tersedia.' }}
                @else
                    Halaman ini belum memiliki koleksi.
                @endif
            </p>
            <p class="font-body text-body-sm text-on-surface-muted max-w-md">
                @if ($filteredTotal === 0)
                    @if ($hasFilters)
                        Coba ubah kata kunci atau pilih kategori lain.
                    @else
                        Koleksi akan tampil setelah dipublikasikan melalui panel admin.
                    @endif
                @else
                    Kembali ke halaman pertama untuk melihat koleksi yang tersedia.
                @endif
            </p>

            @if ($hasFilters)
                <a href="{{ route('perpustakaan.index') }}" class="inline-flex items-center justify-center min-h-11 rounded bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary-hover transition-colors duration-state-change">Reset pencarian</a>
            @elseif ($filteredTotal > 0)
                <a href="{{ $karya->url(1) }}" class="inline-flex items-center justify-center min-h-11 rounded bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary-hover transition-colors duration-state-change">Halaman pertama</a>
            @endif
        </div>
    @endif
</section>
