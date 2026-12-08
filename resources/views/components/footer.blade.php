@php
    $pengaturan = $pengaturan ?? null;
    $sosialMedia = $sosialMedia ?? collect();
    $dpkList = $dpkList ?? collect();
    $siteName = $pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya';
    $logoUrl = $pengaturan?->getFirstMediaUrl('logo') ?: asset('images/gmni-crest.jpg');
    $nameParts = explode('GMNI', $siteName, 2);
    $brandPrimary = trim(($nameParts[0] ?? 'DPC ') . 'GMNI');
    $brandSecondary = trim($nameParts[1] ?? 'Sukabumi Raya');
    $homeUrl = route('home');
    $footerColumns = [
        [
            'title' => 'Kalender',
            'links' => [
                ['label' => 'Agenda Terdekat', 'href' => route('kalender.index'), 'active' => request()->routeIs('kalender.*')],
                ['label' => 'Kalender Organisasi', 'href' => route('kalender.index'), 'active' => request()->routeIs('kalender.*')],
            ],
        ],
        [
            'title' => 'Berita',
            'links' => [
                ['label' => 'Kabar Terbaru', 'href' => route('berita.index'), 'active' => request()->routeIs('berita.*')],
                ['label' => 'Siaran Pers', 'href' => route('berita.index')],
                ['label' => 'Kajian & Isu Strategis', 'href' => route('berita.index')],
                ['label' => 'Agenda & Pengumuman', 'href' => route('kalender.index'), 'active' => request()->routeIs('kalender.*')],
            ],
        ],
        [
            'title' => 'Galeri',
            'links' => [
                ['label' => 'Arsip Dokumentasi', 'href' => route('galeri.index'), 'active' => request()->routeIs('galeri.*')],
            ],
        ],
        [
            'title' => 'Karya Ilmiah',
            'links' => [
                ['label' => 'Esai & Opini Kritis', 'href' => route('ilmiyah.index'), 'active' => request()->routeIs('ilmiyah.*')],
                ['label' => 'Kajian Strategis & Riset', 'href' => route('ilmiyah.index'), 'active' => request()->routeIs('ilmiyah.*')],
                ['label' => 'Makalah & Jurnal Kaderisasi', 'href' => route('ilmiyah.index'), 'active' => request()->routeIs('ilmiyah.*')],
                ['label' => 'Resensi Buku & Pemikiran', 'href' => route('perpustakaan.index'), 'active' => request()->routeIs('perpustakaan.*')],
            ],
        ],
        [
            'title' => 'Tentang Kami',
            'links' => [
                ['label' => 'Sejarah GMNI & DPC Sukabumi Raya', 'href' => route('tentang.index'), 'active' => request()->routeIs('tentang.*')],
                ['label' => 'Jejak Kepemimpinan', 'href' => route('tentang.index') . '#jejak-kepemimpinan'],
                ['label' => 'Cakupan Wilayah & DPK', 'href' => route('tentang.index') . '#sebaran'],
            ],
        ],
    ];
@endphp

<footer id="tentang-kami" class="bg-surface-dark text-on-surface-dark w-full py-section scroll-mt-24">
    <div class="max-w-6xl mx-auto px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <div class="lg:col-span-4 flex flex-col gap-gutter-md">
            <a href="{{ $homeUrl }}#beranda" class="flex items-center gap-gutter-sm">
                <img src="{{ $logoUrl }}" alt="Logo {{ $siteName }}" class="w-9 h-9 rounded-sm object-contain">
                <span class="flex flex-col">
                    <span class="font-label text-label-lg text-on-surface-dark leading-none">{{ $brandPrimary }}</span>
                    <span class="font-label text-label-sm text-on-surface-dark-muted tracking-wider">{{ $brandSecondary }}</span>
                </span>
            </a>

            <p class="font-label text-label-md text-on-surface-dark">
                {{ $pengaturan?->judul_footer ?: $siteName }}
            </p>

            @if ($pengaturan?->alamat_footer)
                <p class="font-body text-body-sm text-on-surface-dark-muted max-w-xs">
                    {{ $pengaturan->alamat_footer }}
                </p>
            @endif

            @if ($pengaturan?->email_kontak || $pengaturan?->telepon_kontak)
                <div class="flex flex-col gap-gutter-xs font-body text-body-sm text-on-surface-dark-muted">
                    @if ($pengaturan?->email_kontak)
                        <a href="mailto:{{ $pengaturan->email_kontak }}" class="inline-flex items-center min-h-6 hover:text-on-surface-dark transition-colors duration-state-change">{{ $pengaturan->email_kontak }}</a>
                    @endif
                    @if ($pengaturan?->telepon_kontak)
                        <a href="tel:{{ $pengaturan->telepon_kontak }}" class="inline-flex items-center min-h-6 hover:text-on-surface-dark transition-colors duration-state-change">{{ $pengaturan->telepon_kontak }}</a>
                    @endif
                </div>
            @endif

            @if ($sosialMedia->isNotEmpty())
                <div class="flex items-center gap-gutter-sm mt-gutter-xs">
                    @foreach ($sosialMedia as $social)
                        @php
                            $platform = strtolower((string) $social->platform);
                            $label = $social->label ?: ucfirst($platform);
                        @endphp
                        <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }} {{ $siteName }}" title="{{ $label }}" class="w-8 h-8 rounded-full bg-surface text-on-surface flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors duration-state-change">
                            @switch($platform)
                                @case('instagram')
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3Z"></path></svg>
                                    @break
                                @case('facebook')
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.04c-5.5 0-10 4.49-10 10.02 0 5 3.66 9.15 8.44 9.9v-7H7.9v-2.9h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.23.19 2.23.19v2.47h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.9h-2.33v7a10 10 0 0 0 8.44-9.9c0-5.53-4.5-10.02-10-10.02Z"></path></svg>
                                    @break
                                @case('tiktok')
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1Z"></path></svg>
                                    @break
                                @default
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                            @endswitch
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
                <h3 class="font-label text-label-md text-on-surface-dark">Struktural</h3>
                <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-on-surface-dark-muted">
                    @forelse ($dpkList as $dpk)
                        <li>
                            <a href="{{ route('struktural.index') }}" class="inline-flex items-center min-h-6 hover:text-on-surface-dark transition-colors duration-state-change">{{ $dpk->nama }}</a>
                        </li>
                    @empty
                        <li>Data DPK belum tersedia.</li>
                    @endforelse
                </ul>
            </div>

            @foreach ($footerColumns as $column)
                <div class="flex flex-col gap-gutter-sm">
                    <h3 class="font-label text-label-md text-on-surface-dark">{{ $column['title'] }}</h3>
                    <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-on-surface-dark-muted">
                        @foreach ($column['links'] as $link)
                            <li>
                                <a
                                    href="{{ $link['href'] }}"
                                    @if ($link['active'] ?? false) aria-current="page" @endif
                                    @class([
                                        'inline-flex items-center min-h-6 transition-colors duration-state-change',
                                        'text-brand' => $link['active'] ?? false,
                                        'hover:text-on-surface-dark' => ! ($link['active'] ?? false),
                                    ])
                                >{{ $link['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</footer>
