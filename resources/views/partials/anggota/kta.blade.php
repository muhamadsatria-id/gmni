@php
    $ktaAnggota = $ktaAnggota ?? null;
    $pengaturan = $pengaturan ?? null;
@endphp

<section id="kta" class="container max-w-6xl mx-auto px-gutter-lg py-gutter-xl scroll-mt-24">
    <div class="bg-surface-dark text-on-surface-dark rounded-lg p-gutter-xl lg:p-section flex flex-col gap-gutter-xl">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-sm">
                <h2 class="section-title font-headline text-headline-md text-on-surface-dark">
                    Kartu Tanda Anggota<br>
                </h2>
                <p class="section-desc font-body text-on-primary max-w-3xl">
                    Kartu identitas resmi anggota DPC GMNI Sukabumi Raya. Data di bawah mengikuti anggota yang dipilih, atau anggota pertama pada halaman ini.
                </p>
            </div>

            <button type="button" onclick="window.print()" title="Gunakan dialog cetak untuk menyimpan sebagai PDF" class="inline-flex items-center gap-gutter-xs min-h-11 bg-primary text-primary border border-primary hover:bg-primary-hover hover:text-on-primary px-gutter-md py-gutter-xs rounded transition-colors duration-state-change shrink-0 self-start">
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">print</span>
                <span class="font-label text-label-md">Cetak KTA</span>
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-xl items-stretch">
            <x-depan-card-kta :anggota="$ktaAnggota" :pengaturan="$pengaturan" />
            <x-belakang-card-kta :pengaturan="$pengaturan" />
        </div>

        @if (! $ktaAnggota)
            <p class="font-body text-body-sm text-on-surface-dark-muted">
                Belum ada anggota yang bisa ditampilkan. Tambahkan data anggota melalui panel admin untuk melihat KTA secara lengkap.
            </p>
        @endif
    </div>
</section>
