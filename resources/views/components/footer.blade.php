@php
    $pengaturan = $pengaturan ?? null;
    $sosialMedia = $sosialMedia ?? collect();
    $dpkList = $dpkList ?? collect();
    $siteName = $pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya';
    $logoUrl = $pengaturan?->getFirstMediaUrl('logo') ?: asset('images/gmni-crest.jpg');
    $nameParts = explode('GMNI', $siteName, 2);
    $brandPrimary = trim(($nameParts[0] ?? 'DPC ') . 'DPC GMNI');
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

<footer id="tentang-kami" class="site-footer bg-surface-dark text-on-surface-dark w-full py-section scroll-mt-24">
    <div class="container footer-top max-w-6xl mx-auto px-gutter-lg flex flex-col lg:flex-row lg:items-start gap-gutter-xl">
        <div class="footer-brand lg:w-72 shrink-0 flex flex-col gap-gutter-md">
            <a href="{{ $homeUrl }}#beranda" class="brand-footer flex items-center gap-gutter-sm w-fit">
                <img src="{{ $logoUrl }}" alt="Logo {{ $siteName }}" width="80" height="80" class="brand-mark rounded-sm object-contain">
                <span class="brand-copy flex flex-col">
                    <strong>{{ $brandPrimary }}</strong>
                    <small>{{ $brandSecondary }}</small>
                </span>
            </a>

            <!-- <p class="footer-org font-body text-body-sm text-on-surface-dark-muted max-w-sm">
                {{ $pengaturan?->judul_footer ?: $siteName }}
            </p> -->

            @if ($pengaturan?->alamat_footer)
    <p class="footer-address font-body text-body-sm text-on-surface-dark-muted max-w-sm inline-flex items-start gap-2">
        <svg class="w-4 h-4 mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
            <circle cx="12" cy="10" r="3" />
        </svg>
        <span>{{ $pengaturan->alamat_footer }}</span>
    </p>
@endif

@if ($pengaturan?->email_kontak || $pengaturan?->telepon_kontak)
    <address class="footer-address not-italic flex flex-col gap-gutter-xs font-body text-body-sm text-on-surface-dark-muted">
        @if ($pengaturan?->email_kontak)
            <a href="mailto:{{ $pengaturan->email_kontak }}" class="inline-flex items-center gap-2 min-h-6 hover:text-on-surface-dark transition-colors duration-state-change">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect width="20" height="16" x="2" y="4" rx="2" />
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                </svg>
                <span>{{ $pengaturan->email_kontak }}</span>
            </a>
        @endif

        @if ($pengaturan?->telepon_kontak)
            <a href="tel:{{ $pengaturan->telepon_kontak }}" class="inline-flex items-center gap-2 min-h-6 hover:text-on-surface-dark transition-colors duration-state-change">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                </svg>
                <span>{{ $pengaturan->telepon_kontak }}</span>
            </a>
        @endif
    </address>
@endif
            @if ($sosialMedia->isNotEmpty())
                <div class="footer-social flex items-center gap-gutter-sm pt-gutter-xs">
                    @foreach ($sosialMedia as $social)
                        @php
                            $platform = strtolower((string) $social->platform);
                            $label = $social->label ?: ucfirst($platform);
                        @endphp
                        <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }} {{ $siteName }}" title="{{ $label }}" class="w-9 h-9 rounded-full border border-outline-dark text-on-surface-dark-muted flex items-center justify-center hover:border-primary hover:text-primary transition-colors duration-state-change">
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
                                    <span class="material-symbols-outlined text-base" aria-hidden="true">public</span>
                            @endswitch
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="footer-cols flex-1 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-x-gutter-lg gap-y-gutter-xl">
            <div class="footer-col flex flex-col gap-gutter-sm">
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
                <div class="footer-col flex flex-col gap-gutter-sm">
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

    <div class="max-w-6xl mx-auto px-gutter-lg mt-gutter-xl pt-gutter-lg border-t border-outline-dark">
        <p class="font-body text-body-sm text-on-surface-dark-muted">
            &copy; {{ date('Y') }} {{ $siteName }}.
        </p>
    </div>
</footer>
