@php
    $dpkList = $dpkList ?? collect();
    $pengaturan = $pengaturan ?? null;
    $siteName = $pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya';
@endphp

<section id="sebaran" class="container max-w-6xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg scroll-mt-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <div class="lg:col-span-5 flex flex-col gap-gutter-sm">
            <p class="font-label text-label-md text-primary">Sebaran GMNI</p>
            <h2 class="font-headline text-headline-md text-on-surface text-balance">Cakupan wilayah Sukabumi Raya</h2>
            <p class="font-body text-body-md text-on-surface-muted text-pretty">
                {{ $siteName }} menghimpun kader melalui Dewan Pengurus Komisariat di berbagai kampus di wilayah Sukabumi dan sekitarnya.
            </p>

            <div class="bg-surface border border-line rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                <p class="font-label text-label-sm text-on-surface-muted">DPK aktif</p>
                <p class="font-headline text-headline-md text-on-surface tabular-nums">{{ number_format($dpkList->count(), 0, ',', '.') }}</p>
                <p class="font-body text-body-sm text-on-surface-muted">komisariat tercatat</p>
            </div>
        </div>

        <div class="lg:col-span-7">
            @if ($dpkList->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
                    @foreach ($dpkList as $dpk)
                        <div class="bg-surface border border-line rounded-md p-gutter-md flex flex-col gap-gutter-xs">
                            <p class="font-title text-title-md text-on-surface">{{ $dpk->nama }}</p>
                            @if ($dpk->alamat)
                                <p class="font-body text-body-sm text-on-surface-muted">{{ $dpk->alamat }}</p>
                            @else
                                <p class="font-body text-body-sm text-on-surface-muted">Alamat belum tersedia.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-lg border border-line bg-surface p-gutter-xl flex flex-col items-center gap-gutter-sm text-center">
                    <p class="font-title text-title-md text-on-surface">Data DPK belum tersedia.</p>
                    <p class="font-body text-body-sm text-on-surface-muted max-w-md">
                        Daftar komisariat akan tampil setelah data DPK aktif dipublikasikan.
                    </p>
                </div>
            @endif
        </div>
    </div>
</section>

<section id="gabung" class="container max-w-6xl mx-auto px-gutter-lg pt-gutter-md pb-gutter-xl scroll-mt-24">
    <div class="bg-surface-dark text-on-surface-dark rounded-lg p-gutter-xl flex flex-col md:flex-row md:items-center md:justify-between gap-gutter-lg">
        <div class="flex flex-col gap-gutter-sm max-w-2xl">
            <p class="font-label text-label-md text-on-surface-dark-muted">Bergabung</p>
            <h2 class="font-headline text-headline-md text-on-surface-dark">Jadilah Bagian Dari Kami</h2>
            <p class="font-body text-body-md text-on-surface-dark-muted text-pretty">
                Belajar, berdebat, dan bekerja bersama kader GMNI Sukabumi Raya. Mulai dari mengenal struktur, agenda, dan karya kader.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-sm">
            <a href="{{ route('anggota.index') }}" class="inline-flex items-center justify-center min-h-11 rounded bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary-hover transition-colors duration-state-change">
                Lihat keanggotaan
            </a>
            <a href="{{ route('kalender.index') }}" class="inline-flex items-center justify-center min-h-11 rounded border border-outline-dark px-gutter-md font-label text-label-md text-on-surface-dark hover:bg-ink-soft transition-colors duration-state-change">
                Lihat agenda
            </a>
        </div>
    </div>
</section>
