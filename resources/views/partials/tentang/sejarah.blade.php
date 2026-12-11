@php
    $pengaturan = $pengaturan ?? null;
    $siteName = $pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya';
@endphp

<section id="sejarah" class="container max-w-6xl mx-auto px-gutter-lg py-gutter-md scroll-mt-24">
    <div class="bg-surface-dark text-on-surface-dark rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs max-w-3xl">
            <p class="font-label text-label-md text-on-surface-dark-muted">Sejarah</p>
            <h2 class="font-headline text-headline-md text-on-surface-dark">Sejarah DPC GMNI Sukabumi Raya</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-5">
                <img
                    src="{{ asset('images/struktural-pengurus.jpg') }}"
                    alt="Kader GMNI Sukabumi Raya dalam kegiatan organisasi"
                    width="1200"
                    height="800"
                    loading="lazy"
                    decoding="async"
                    class="w-full aspect-[4/3] object-cover rounded-md bg-surface-container"
                >
            </div>

            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <p class="font-body text-body-md text-on-surface-dark-muted text-pretty">
                    Gerakan Mahasiswa Nasional Indonesia (GMNI) adalah organisasi kader yang berasaskan Marhaenisme, ajaran yang digali dan diajarkan oleh Bung Karno. Di Sukabumi Raya, {{ $siteName }} hadir sebagai wadah pendidikan kader, perjuangan nilai, dan pengabdian sosial di lingkungan kampus maupun masyarakat.
                </p>
                <p class="font-body text-body-md text-on-surface-dark-muted text-pretty">
                    Melalui kerja-kerja kaderisasi, kajian, dan aksi yang terorganisir, DPC GMNI Sukabumi Raya menghimpun kader dari berbagai Dewan Pengurus Komisariat untuk belajar, bergerak, dan mengabdi dengan cara yang berpikir sekaligus berjuang.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-sm pt-gutter-sm border-t border-outline-dark">
                    <div class="flex flex-col gap-gutter-xs">
                        <p class="font-label text-label-sm text-on-surface-dark-muted">Asas</p>
                        <p class="font-title text-title-md text-on-surface-dark">Marhaenisme</p>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <p class="font-label text-label-sm text-on-surface-dark-muted">Karakter</p>
                        <p class="font-title text-title-md text-on-surface-dark">Independen</p>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <p class="font-label text-label-sm text-on-surface-dark-muted">Kerja</p>
                        <p class="font-title text-title-md text-on-surface-dark">Kaderisasi &amp; pengabdian</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
