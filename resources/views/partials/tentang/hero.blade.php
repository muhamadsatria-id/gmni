@php
    $pengaturan = $pengaturan ?? null;
    $siteName = $pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya';
    $logoUrl = $pengaturan?->getFirstMediaUrl('logo') ?: asset('images/gmni-crest.jpg');
    $tagline = $pengaturan?->tagline ?: 'Organisasi perjuangan kader Marhaenis di Sukabumi Raya.';
@endphp

<section class="max-w-6xl mx-auto px-gutter-lg pt-gutter-xl pb-gutter-md">
    <div class="bg-surface-dark text-on-surface-dark rounded-lg p-gutter-xl lg:p-section grid grid-cols-1 lg:grid-cols-12 items-center gap-gutter-xl overflow-hidden">
        <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-label text-label-md text-on-surface-dark-muted">Tentang organisasi</p>
                <p class="font-headline text-headline-md text-on-surface-dark-muted">{{ $siteName }}</p>
                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-on-surface-dark text-balance">
                    Pejuang Pemikir, Pemikir Pejuang.
                </h1>
            </div>

            <p class="font-body text-body-md text-on-surface-dark-muted max-w-xl text-pretty">
                {{ $tagline }}
            </p>

            <div class="flex flex-wrap items-center gap-gutter-sm">
                <a href="{{ route('anggota.index') }}" class="inline-flex items-center justify-center min-h-11 rounded bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary-hover transition-colors duration-state-change">
                    Lihat data anggota
                </a>
                <a href="{{ route('struktural.index') }}" class="inline-flex items-center justify-center min-h-11 rounded border border-outline-dark px-gutter-md font-label text-label-md text-on-surface-dark hover:bg-ink-soft transition-colors duration-state-change">
                    Lihat struktural
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 flex justify-center lg:justify-end">
            <div class="relative w-full max-w-sm aspect-[4/5] rounded-lg bg-ink-soft border border-outline-dark p-gutter-xl flex items-center justify-center">
                <img
                    src="{{ $logoUrl }}"
                    alt="Lambang {{ $siteName }}"
                    width="640"
                    height="640"
                    loading="eager"
                    decoding="async"
                    class="w-full h-full object-contain"
                >
            </div>
        </div>
    </div>
</section>
