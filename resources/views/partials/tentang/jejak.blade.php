@php
    $struktural = $struktural ?? collect();
@endphp

<section id="jejak-kepemimpinan" class="container max-w-6xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg scroll-mt-24">
    <div class="flex flex-col items-center text-center gap-gutter-xs">
        <p class="font-label text-label-md text-primary">Jejak kepemimpinan</p>
        <h2 class="font-headline text-headline-md text-on-surface">Pengurus DPC GMNI Sukabumi Raya</h2>
        <p class="font-body text-body-md text-on-surface-muted max-w-2xl text-pretty">
            Catatan kader yang mengemban amanah kepengurusan di tingkat cabang dan komisariat.
        </p>
    </div>

    @if ($struktural->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            @foreach ($struktural->take(6) as $item)
                <article class="bg-surface border border-line rounded-lg p-gutter-md flex flex-col gap-gutter-xs">
                    <p class="font-label text-label-sm text-primary">{{ $item->jabatan ?: 'Pengurus' }}</p>
                    <h3 class="font-title text-title-md text-on-surface">{{ $item->anggota?->nama ?: 'Nama belum tersedia' }}</h3>
                    <p class="font-body text-body-sm text-on-surface-muted">
                        {{ $item->dpk?->nama ?: 'DPC GMNI Sukabumi Raya' }}
                    </p>
                    @if ($item->periode)
                        <p class="font-body text-body-sm text-on-surface-muted tabular-nums">Periode {{ $item->periode }}</p>
                    @endif
                </article>
            @endforeach
        </div>

        <div class="flex justify-center">
            <a href="{{ route('struktural.index') }}" class="inline-flex items-center justify-center min-h-11 rounded border border-line px-gutter-md font-label text-label-md text-on-surface hover:border-ink transition-colors duration-state-change">
                Lihat seluruh struktural
            </a>
        </div>
    @else
        <div class="rounded-lg border border-line bg-surface p-gutter-xl flex flex-col items-center gap-gutter-sm text-center">
            <img src="{{ asset('images/gmni-crest.jpg') }}" alt="" width="48" height="48" loading="lazy" decoding="async" class="w-12 h-12 object-contain">
            <p class="font-title text-title-md text-on-surface">Data struktural belum tersedia.</p>
            <p class="font-body text-body-sm text-on-surface-muted max-w-md">
                Susunan pengurus akan tampil di sini setelah data dipublikasikan.
            </p>
        </div>
    @endif
</section>
