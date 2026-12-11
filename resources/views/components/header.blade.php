@php
    $pengaturan = $pengaturan ?? null;
    $sosialMedia = $sosialMedia ?? collect();
    $siteName = $pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya';
    $logoUrl = $pengaturan?->getFirstMediaUrl('logo') ?: asset('images/logo-gmni.png');
    $nameParts = explode('GMNI', $siteName, 2);
    $brandPrimary = trim(($nameParts[0] ?? 'DPC ') . 'DPC GMNI');
    $brandSecondary = trim($nameParts[1] ?? 'Sukabumi Raya');
    $homeUrl = route('home');
    $navItems = [
        ['label' => 'Beranda', 'href' => $homeUrl.'#beranda', 'active' => request()->routeIs('home')],
        ['label' => 'Anggota', 'href' => route('anggota.index'), 'active' => request()->routeIs('anggota.*')],
        ['label' => 'Struktural', 'href' => route('struktural.index'), 'active' => request()->routeIs('struktural.*')],
        ['label' => 'Perpustakaan', 'href' => route('perpustakaan.index'), 'active' => request()->routeIs('perpustakaan.*')],
        ['label' => 'Kalender', 'href' => route('kalender.index'), 'active' => request()->routeIs('kalender.*')],
        ['label' => 'Berita', 'href' => route('berita.index'), 'active' => request()->routeIs('berita.*')],
        ['label' => 'Karya Ilmiah', 'href' => route('ilmiyah.index'), 'active' => request()->routeIs('ilmiyah.*')],
        ['label' => 'Galeri', 'href' => route('galeri.index'), 'active' => request()->routeIs('galeri.*')],
        ['label' => 'Tentang Kami', 'href' => route('tentang.index'), 'active' => request()->routeIs('tentang.*')],
    ];
    $loginUrl = url('/admin/login');
@endphp

<header class="site-header bg-surface-dark text-on-surface-dark w-full sticky top-0 z-50">
    <div class="container header-inner max-w-6xl mx-auto px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">
        <a href="{{ $homeUrl }}#beranda" class="brand flex items-center gap-gutter-sm min-h-11 shrink-0">
            <img src="{{ $logoUrl }}" alt="Logo {{ $siteName }}" width="80" height="80" class="brand-mark rounded-sm object-contain" loading="eager" decoding="async">
            <span class="brand-copy flex flex-col">
                <strong>{{ $brandPrimary }}</strong>
                <small>{{ $brandSecondary }}</small>
            </span>
        </a>

        <nav aria-label="Navigasi Utama" class="navigation nav">
            @foreach ($navItems as $item)
                <a
                    href="{{ $item['href'] }}"
                    @if ($item['active'] ?? false) aria-current="page" @endif
                    @class([
                        'nav-link inline-flex items-center min-h-11 font-body text-body-sm transition-colors duration-state-change',
                        'active' => $item['active'] ?? false,
                        'text-on-surface-dark hover:text-brand' => $item['active'] ?? false,
                        'text-on-surface-dark-muted hover:text-on-surface-dark' => ! ($item['active'] ?? false),
                    ])
                >{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <a href="{{ $loginUrl }}" class="hidden sm:inline-flex items-center justify-center min-h-8 bg-primary text-on-primary hover:bg-primary-hover px-gutter-md py-gutter-xs rounded rounded-full transition-colors duration-state-change ease-state-change shrink-0">
            <span class="font-label text-label-md">Login</span>
        </a>

        <details class="relative lg:hidden">
            <summary class="menu-toggle list-none inline-flex items-center justify-center w-11 h-11 rounded text-on-surface-dark hover:bg-outline-dark transition-colors duration-state-change cursor-pointer [&::-webkit-details-marker]:hidden" aria-label="Buka navigasi">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
            </summary>

            <nav aria-label="Navigasi Mobile" class="mobile-navigation absolute right-0 top-full mt-gutter-sm w-64 bg-surface-dark border border-outline-dark rounded-lg p-gutter-md flex flex-col gap-gutter-sm">
                @foreach ($navItems as $item)
                    <a href="{{ $item['href'] }}" @if ($item['active'] ?? false) aria-current="page" @endif @class([
                        'inline-flex items-center min-h-11 font-body text-body-sm transition-colors duration-state-change',
                        'text-on-surface-dark' => $item['active'] ?? false,
                        'text-on-surface-dark-muted hover:text-on-surface-dark' => ! ($item['active'] ?? false),
                    ])>{{ $item['label'] }}</a>
                @endforeach
                <a href="{{ $loginUrl }}" class="inline-flex items-center justify-center min-h-8 bg-primary text-on-primary hover:bg-primary-hover px-gutter-md py-gutter-xs rounded rounded-full transition-colors duration-state-change">
                    <span class="font-label text-label-md">Login</span>
                </a>
            </nav>
        </details>
    </div>
</header>
