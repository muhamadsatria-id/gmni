@php
    $pimpinan = $pimpinan ?? collect();
    $jajaran = $jajaranPage ?? null;
    $jajaranItems = $jajaran?->getCollection() ?? collect();
    $tingkatOptions = $tingkatOptions ?? collect();
    $periodeOptions = $periodeOptions ?? collect();
    $tingkat = $tingkat ?? null;
    $periode = $periode ?? null;
    $tingkatLabels = $tingkatLabels ?? [];
    $isFiltered = $isFiltered ?? false;
    $totalPengurus = $items?->count() ?? 0;
    $hasData = $pimpinan->isNotEmpty() || $jajaranItems->isNotEmpty();
    $tingkatLabel = $tingkat ? ($tingkatLabels[$tingkat] ?? ucfirst($tingkat)) : null;
    $pimpinanGrid = match ($pimpinan->count()) {
        1 => 'max-w-md mx-auto',
        2 => 'max-w-2xl mx-auto sm:grid-cols-2',
        default => 'md:grid-cols-3',
    };
@endphp

<section id="struktural" class="container max-w-6xl mx-auto px-gutter-lg py-gutter-xl">
    <div class="bg-surface-dark text-on-surface-dark rounded-lg p-gutter-xl lg:p-section flex flex-col gap-gutter-xl">
        <div class="flex flex-col gap-gutter-lg lg:flex-row lg:items-start lg:justify-between">
            <div class="flex flex-col gap-gutter-sm max-w-2xl">
                <h1 class="font-headline text-headline-lg text-on-surface-dark uppercase tracking-tight">
                    Struktural Kepengurusan<br class="hidden sm:block"> DPC GMNI Sukabumi Raya
                </h1>
                <p class="font-body text-body-sm text-on-surface-dark-muted max-w-lg">
                    Susunan pimpinan dan bidang DPC GMNI Sukabumi Raya.
                    @if ($tingkatLabel)
                        Tingkat {{ $tingkatLabel }}@if ($periode), periode {{ $periode }}@endif.
                    @endif
                </p>
                @if ($hasData)
                    <p class="font-label text-label-sm text-on-surface-dark-muted tabular-nums">{{ number_format($totalPengurus, 0, ',', '.') }} pengurus</p>
                @endif
            </div>

            @if ($tingkatOptions->count() > 1 || $periodeOptions->count() > 1)
                <form method="GET" action="{{ route('struktural.index') }}" class="flex flex-col sm:flex-row sm:items-end gap-gutter-sm" aria-label="Filter kepengurusan">
                    @if ($tingkatOptions->count() > 1)
                        <label class="flex flex-col gap-gutter-xs min-w-[180px]">
                            <span class="font-label text-label-sm text-on-surface-dark-muted">Tingkat</span>
                            <select name="tingkat" onchange="this.form.requestSubmit()" class="h-11 rounded border border-outline-dark bg-surface-dark px-gutter-sm font-body text-body-sm text-on-surface-dark [color-scheme:dark] focus:border-primary focus:ring-0">
                                @foreach ($tingkatOptions as $option)
                                    <option value="{{ $option }}" @selected($tingkat === $option)>{{ $tingkatLabels[$option] ?? ucfirst($option) }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif

                    @if ($periodeOptions->count() > 1)
                        <label class="flex flex-col gap-gutter-xs min-w-[180px]">
                            <span class="font-label text-label-sm text-on-surface-dark-muted">Periode</span>
                            <select name="periode" onchange="this.form.requestSubmit()" class="h-11 rounded border border-outline-dark bg-surface-dark px-gutter-sm font-body text-body-sm text-on-surface-dark [color-scheme:dark] focus:border-primary focus:ring-0">
                                @foreach ($periodeOptions as $option)
                                    <option value="{{ $option }}" @selected($periode === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif

                    <button type="submit" class="sr-only">Terapkan filter</button>

                    @if ($isFiltered)
                        <a href="{{ route('struktural.index') }}" class="inline-flex items-center justify-center min-h-11 rounded border border-outline-dark px-gutter-md font-label text-label-md text-on-surface-dark hover:bg-ink-soft transition-colors duration-state-change">Reset</a>
                    @endif
                </form>
            @endif
        </div>

        @if ($pimpinan->isNotEmpty())
            <div class="grid grid-cols-1 {{ $pimpinanGrid }} gap-gutter-lg items-stretch">
                @foreach ($pimpinan as $item)
                    @php
                        $anggota = $item->anggota;
                        $nama = $anggota?->nama ?: 'Nama pengurus belum tersedia';
                        $foto = $anggota?->getFirstMediaUrl('avatar', 'webp');
                        $isFotoFallback = blank($foto);
                        $foto = $foto ?: asset('images/struktural-pengurus.jpg');
                        $featured = $pimpinan->count() >= 3 && $loop->index === 1;
                    @endphp
                    <article @class([
                        'bg-surface text-on-surface rounded-md overflow-hidden flex flex-col h-full',
                        'md:-mt-gutter-md' => $featured,
                    ])>
                        <div class="relative">
                            <img
                                src="{{ $foto }}"
                                alt="{{ $isFotoFallback ? 'Ilustrasi foto pengurus' : 'Foto '.$nama }}"
                                width="640"
                                height="800"
                                loading="lazy"
                                decoding="async"
                                class="w-full aspect-[4/5] object-cover object-top {{ $isFotoFallback ? 'grayscale opacity-60' : '' }}"
                            >
                            @if ($isFotoFallback)
                                <span class="absolute inset-x-0 bottom-0 bg-surface-dark/85 px-gutter-sm py-gutter-xs font-label text-label-sm text-on-surface-dark">Foto belum tersedia</span>
                            @endif
                        </div>
                        <div class="p-gutter-md flex flex-col gap-gutter-xs">
                            <h2 class="font-label text-label-lg text-accent">{{ $nama }}</h2>
                            <p class="font-label text-label-md text-on-surface-muted">{{ $item->jabatan }}</p>
                            @if ($item->dpk?->nama)
                                <p class="font-body text-body-sm text-on-surface-muted">{{ $item->dpk->nama }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        @if ($jajaranItems->isNotEmpty())
            <div id="jajaran" class="flex flex-col gap-gutter-md scroll-mt-24">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-sm">
                    <div class="flex flex-col gap-gutter-xs">
                        <h2 class="font-headline text-headline-sm text-on-surface-dark">Jajaran bidang</h2>
                        <p class="font-body text-body-sm text-on-surface-dark-muted">{{ number_format($jajaran->total(), 0, ',', '.') }} pengurus</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-gutter-md items-stretch">
                    @foreach ($jajaranItems as $item)
                        @php
                            $anggota = $item->anggota;
                            $nama = $anggota?->nama ?: 'Nama pengurus belum tersedia';
                            $foto = $anggota?->getFirstMediaUrl('avatar', 'webp');
                            $isFotoFallback = blank($foto);
                            $foto = $foto ?: asset('images/struktural-pengurus.jpg');
                        @endphp
                        <article class="bg-surface text-on-surface rounded-md overflow-hidden flex flex-col h-full">
                            <div class="relative">
                                <img
                                    src="{{ $foto }}"
                                    alt="{{ $isFotoFallback ? 'Ilustrasi foto pengurus' : 'Foto '.$nama }}"
                                    width="480"
                                    height="600"
                                    loading="lazy"
                                    decoding="async"
                                    class="w-full aspect-[4/5] object-cover object-top {{ $isFotoFallback ? 'grayscale opacity-60' : '' }}"
                                >
                                @if ($isFotoFallback)
                                    <span class="absolute inset-x-0 bottom-0 bg-surface-dark/85 px-gutter-sm py-gutter-xs font-label text-label-sm text-on-surface-dark">Foto belum tersedia</span>
                                @endif
                            </div>
                            <div class="p-gutter-sm flex flex-col gap-gutter-xs">
                                <h3 class="font-label text-label-lg text-accent">{{ $nama }}</h3>
                                <p class="font-body text-body-sm text-on-surface-muted">{{ $item->jabatan }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <nav aria-label="Navigasi jajaran bidang" class="flex flex-col gap-gutter-sm border-t border-outline-dark pt-gutter-md">
                    <div class="flex items-center justify-between gap-gutter-md">
                        <p class="font-label text-label-sm text-on-surface-dark-muted tabular-nums">Halaman {{ $jajaran->currentPage() }} dari {{ $jajaran->lastPage() }}</p>

                        @if ($jajaran->hasPages())
                            <div class="flex items-center gap-gutter-sm">
                                @if ($jajaran->onFirstPage())
                                    <span class="inline-flex items-center justify-center min-h-11 rounded border border-outline-dark px-gutter-md font-label text-label-md text-on-surface-dark-muted cursor-not-allowed" aria-disabled="true">Sebelumnya</span>
                                @else
                                    <a href="{{ $jajaran->previousPageUrl() }}#jajaran" class="inline-flex items-center justify-center min-h-11 rounded border border-outline-dark px-gutter-md font-label text-label-md text-on-surface-dark hover:bg-ink-soft transition-colors duration-state-change">Sebelumnya</a>
                                @endif

                                @if ($jajaran->hasMorePages())
                                    <a href="{{ $jajaran->nextPageUrl() }}#jajaran" class="inline-flex items-center justify-center min-h-11 rounded border border-outline-dark px-gutter-md font-label text-label-md text-on-surface-dark hover:bg-ink-soft transition-colors duration-state-change">Berikutnya</a>
                                @else
                                    <span class="inline-flex items-center justify-center min-h-11 rounded border border-outline-dark px-gutter-md font-label text-label-md text-on-surface-dark-muted cursor-not-allowed" aria-disabled="true">Berikutnya</span>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="h-1.5 rounded-full bg-outline-dark overflow-hidden" role="progressbar" aria-label="Kemajuan halaman jajaran bidang" aria-valuemin="1" aria-valuemax="{{ $jajaran->lastPage() }}" aria-valuenow="{{ $jajaran->currentPage() }}">
                        <div class="h-full bg-primary rounded-full" style="width: {{ ($jajaran->currentPage() / $jajaran->lastPage()) * 100 }}%"></div>
                    </div>
                </nav>
            </div>
        @endif

        @if (! $hasData)
            <div class="rounded-lg border border-outline-dark bg-ink-soft p-gutter-xl flex flex-col items-center gap-gutter-sm text-center">
                <img src="{{ asset('images/gmni-crest.jpg') }}" alt="" width="48" height="48" loading="lazy" decoding="async" class="w-12 h-12 object-contain">
                <p class="font-title text-title-md text-on-surface-dark">
                    {{ $isFiltered ? 'Tidak ada pengurus pada filter ini.' : 'Data kepengurusan belum tersedia.' }}
                </p>
                <p class="font-body text-body-sm text-on-surface-dark-muted max-w-md">
                    @if ($isFiltered)
                        Coba pilih tingkat atau periode lain.
                    @else
                        Data akan tampil setelah diisi melalui panel admin.
                    @endif
                </p>
                @if ($isFiltered)
                    <a href="{{ route('struktural.index') }}" class="inline-flex items-center justify-center min-h-11 rounded border border-outline-dark px-gutter-md font-label text-label-md text-on-surface-dark hover:bg-surface-dark transition-colors duration-state-change">Reset filter</a>
                @endif
            </div>
        @endif
    </div>
</section>
