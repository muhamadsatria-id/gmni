@php
    $pengaturan = $pengaturan ?? null;
    $siteName = $pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya';
    $heroImage = $pengaturan?->getFirstMediaUrl('logo') ?: asset('images/gmni-crest.jpg');
    $heroDescription = $pengaturan?->tagline
        ?: 'Ruang kader GMNI Sukabumi Raya untuk merawat gagasan, advokasi rakyat, dan gerakan sosial yang berpijak pada kepentingan Marhaen.';
@endphp

<section id="beranda" class="max-w-6xl mx-auto px-gutter-lg pt-gutter-xl pb-gutter-lg scroll-mt-24">
    <div class="bg-surface-dark text-on-surface-dark rounded-lg p-gutter-xl lg:p-section grid grid-cols-1 lg:grid-cols-12 items-center gap-gutter-xl">
        <div class="lg:col-span-7 flex flex-col items-start gap-gutter-lg">
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface-dark text-balance">
                Dewan Pimpinan Cabang<br>Gerakan Mahasiswa Nasional Indonesia<br>Sukabumi Raya
            </h1>

            <p class="font-body text-body-md text-on-surface-dark-muted max-w-prose text-pretty">
                {{ $heroDescription }}
            </p>

            <a href="{{ route('tentang.index') }}" class="inline-flex items-center justify-center bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-gutter-sm rounded transition-colors duration-state-change ease-state-change">
                <span class="font-label text-label-md">Tentang Kami</span>
            </a>
        </div>

        <div class="lg:col-span-5 flex items-center justify-center w-full h-full min-h-[420px] sm:min-h-[500px] lg:min-h-[600px] overflow-hidden rounded-lg">
    <video
        src="{{ asset('assets/videos/logo-hero.webm') }}"
        aria-label="Lambang {{ $siteName }}"
        autoplay
        loop
        muted
        playsinline
        preload="auto"
        class="w-full h-full object-cover scale-110"
    ></video>
</div>
    </div>
</section>
