@php
    $pengaturan = $pengaturan ?? null;
    $siteName = $pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya';
    $heroImage = $pengaturan?->getFirstMediaUrl('logo') ?: asset('images/gmni-crest.jpg');
    $heroDescription = $pengaturan?->tagline
        ?: 'Ruang kader GMNI Sukabumi Raya untuk merawat gagasan, advokasi rakyat, dan gerakan sosial yang berpijak pada kepentingan Marhaen.';
@endphp

<section id="beranda" class="container max-w-6xl mx-auto px-gutter-lg pt-gutter-xl pb-gutter-lg scroll-mt-24">
    <div class="hero on-dark bg-surface-dark text-on-surface-dark rounded-lg p-gutter-xl lg:p-section grid grid-cols-1 lg:grid-cols-12 items-center gap-gutter-xl">
        <div class="hero-copy lg:col-span-7 flex flex-col items-start gap-gutter-lg">
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-on-surface-dark text-balance">
                Dewan Pimpinan Cabang<br>Gerakan Mahasiswa Nasional Indonesia<br>Sukabumi Raya
            </h1>

            <p class="hero-lead font-body text-body-md text-on-surface-dark-muted max-w-prose text-pretty">
                {{ $heroDescription }}
            </p>

            <a href="{{ route('tentang.index') }}" class="btn btn-red inline-flex items-center justify-center bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-gutter-sm rounded transition-colors duration-state-change ease-state-change">
                <span class="font-label text-label-md">Tentang Kami</span>
            </a>
        </div>

        <div class="hero-visual lg:col-span-5">
    <video
        src="{{ asset('assets/videos/logo-hero.webm') }}"
        aria-label="Lambang {{ $siteName }}"
        autoplay
        loop
        muted
        playsinline
        preload="auto"
        class="hero-logo-video"
    ></video>
</div>
    </div>
</section>
