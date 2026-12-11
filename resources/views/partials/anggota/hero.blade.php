@php
    $summary = $summary ?? ['total' => 0, 'aktif' => 0, 'kader' => 0];
    $stats = [
        ['label' => 'Jumlah Kader', 'value' => $summary['kader'] ?? 0],
        ['label' => 'Anggota Aktif', 'value' => $summary['aktif'] ?? 0],
        ['label' => 'Total Terdata', 'value' => $summary['total'] ?? 0],
    ];
@endphp

<section class="container max-w-6xl mx-auto px-gutter-lg pt-gutter-xl pb-gutter-lg">
    <div class="bg-surface-dark text-on-surface-dark rounded-lg p-gutter-xl lg:p-section flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-sm">
            <h1 class="section-title font-headline text-headline-md text-on-surface-dark">
                Database Kader &amp; Anggota<br>GMNI Sukabumi Raya
            </h1>

            <p class="section-desc font-body text-body-sm text-on-surface-dark-muted max-w-md">
                Basis data resmi kader dan anggota DPC GMNI Sukabumi Raya, mencakup komisariat, riwayat kaderisasi, strata pendidikan, dan jabatan struktural.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($stats as $stat)
                <div class="bg-surface text-on-surface rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-sm text-on-surface-muted">{{ $stat['label'] }}</span>
                    <span class="font-display text-display-lg text-on-surface tabular-nums">{{ number_format((int) $stat['value'], 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>
