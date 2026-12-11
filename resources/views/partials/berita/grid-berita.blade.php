@php
    $featured = $featured ?? null;
    $secondary = $secondary ?? collect();
    $berita = $berita ?? null;
    $filteredTotal = $filteredTotal ?? 0;
    $totalPublished = $totalPublished ?? 0;
    $hasFilters = $hasFilters ?? false;
    $search = $search ?? '';
    $kategoriSlug = $kategoriSlug ?? '';
    $kategoriAktif = $kategoriAktif ?? null;
    $kategoriList = $kategoriList ?? collect();

    $listHeading = $hasFilters
        ? ($search !== '' ? 'Hasil pencarian' : 'Berita kategori')
        : ($featured ? 'Berita lainnya' : 'Berita terbaru');

    if ($hasFilters) {
        if ($search !== '' && $kategoriAktif) {
            $listDescription = 'Untuk pencarian “'.$search.'” di kategori '.$kategoriAktif->nama.'.';
        } elseif ($search !== '') {
            $listDescription = 'Untuk pencarian “'.$search.'”.';
        } elseif ($kategoriAktif) {
            $listDescription = 'Berita dari kategori '.$kategoriAktif->nama.'.';
        } else {
            $listDescription = 'Hasil filter terpilih.';
        }
    } else {
        $listDescription = $featured
            ? 'Kabar lain dari DPC GMNI Sukabumi Raya.'
            : 'Kabar terbaru dari DPC GMNI Sukabumi Raya.';
    }

    $beritaTotal = $berita?->total() ?? 0;
    $recentPosts = $berita?->take(5) ?? collect();
@endphp

<section id="berita-terbaru" class="container max-w-6xl mx-auto px-gutter-lg py-gutter-xl scroll-mt-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        {{-- Main Content --}}
        <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
            <!-- <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-sm">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-md text-on-surface">{{ $listHeading }}</h2>
                    <p class="font-body text-body-sm text-on-surface-muted">{{ $listDescription }}</p>
                </div>

                @if ($beritaTotal > 0)
                    <p class="font-body text-body-sm text-on-surface-muted tabular-nums">{{ number_format($beritaTotal, 0, ',', '.') }} berita</p>
                @endif
            </div> -->

            @if ($berita?->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-lg items-stretch">
                    @foreach ($berita as $item)
                        <x-card-berita :berita="$item" :href="route('berita.show', $item->slug)" />
                    @endforeach
                </div>

                @if ($berita->hasPages())
                    <nav aria-label="Navigasi halaman berita" class="border-t border-line pt-gutter-md">
                        {{ $berita->links() }}
                    </nav>
                @endif
            @else
                <div class="rounded-lg border border-line bg-surface p-gutter-xl flex flex-col items-center gap-gutter-sm text-center">
                    <img src="{{ asset('images/gmni-crest.jpg') }}" alt="" width="48" height="48" loading="lazy" decoding="async" class="w-12 h-12 object-contain">
                    <p class="font-title text-title-md text-on-surface">
                        @if ($hasFilters)
                            Tidak ada berita yang cocok.
                        @elseif ($totalPublished === 0)
                            Belum ada berita yang dipublikasikan.
                        @else
                            Belum ada berita lain.
                        @endif
                    </p>
                    <p class="font-body text-body-sm text-on-surface-muted max-w-md">
                        @if ($hasFilters)
                            Coba kata kunci lain atau pilih kategori yang berbeda.
                        @elseif ($totalPublished === 0)
                            Berita akan tampil setelah dipublikasikan melalui panel admin.
                        @else
                            Berita terbaru sudah tampil di sorotan.
                        @endif
                    </p>

                    @if ($hasFilters)
                        <a href="{{ route('berita.index') }}" class="inline-flex items-center justify-center min-h-11 rounded bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary-hover transition-colors duration-state-change">Reset pencarian</a>
                    @endif
                </div>
            @endif
        </div>

        {{-- Sidebar Kanan (CSS Unik Terisolasi .gmni-news-sb) --}}
        <aside class="lg:col-span-4 gmni-news-sb">
            {{-- 1. Kotak Pencarian --}}
            <div class="gmni-news-sb__box">
                <h3 class="gmni-news-sb__search-title">Cari Berita &amp; Isu Terkini</h3>
                <form method="GET" action="{{ route('berita.index') }}" class="gmni-news-sb__search-form" role="search">
                    @if ($kategoriSlug !== '')
                        <input type="hidden" name="kategori" value="{{ $kategoriSlug }}">
                    @endif
                    <label for="berita-search" class="sr-only">Cari berita</label>
                    <div class="gmni-news-sb__search-row">
                        <div class="gmni-news-sb__input-wrap">
                            <span class="material-symbols-outlined gmni-news-sb__search-icon" aria-hidden="true">search</span>
                            <input
                                id="berita-search"
                                type="search"
                                name="q"
                                value="{{ $search }}"
                                placeholder="Cari artikel, topik, atau isu..."
                                class="gmni-news-sb__input"
                            >
                        </div>
                        <button type="submit" class="gmni-news-sb__btn-cari">Cari</button>
                    </div>
                    @if ($hasFilters)
                        <div class="gmni-news-sb__reset-wrap">
                            <a href="{{ route('berita.index') }}" class="gmni-news-sb__reset-link">Reset filter</a>
                        </div>
                    @endif
                </form>
            </div>

            {{-- 2. Postingan Terbaru (Desain Card Sama Seperti Kategori) --}}
            <div class="gmni-news-sb__box">
                <div class="gmni-news-sb__cat-head">
                    <div class="gmni-news-sb__cat-heading">
                        <span class="material-symbols-outlined gmni-news-sb__cat-icon" aria-hidden="true">article</span>
                        <h3 class="gmni-news-sb__cat-title">Postingan Terbaru</h3>
                    </div>
                    <span class="gmni-news-sb__cat-tag">Terbaru</span>
                </div>

                <div class="gmni-news-sb__cat-list">
                    @forelse ($recentPosts as $item)
                        <a href="{{ route('berita.show', $item->slug) }}" class="gmni-news-sb__recent-row">
                            <span class="gmni-news-sb__recent-main">
                                <span class="gmni-news-sb__cat-dot" aria-hidden="true"></span>
                                <span class="gmni-news-sb__recent-text">{{ $item->judul }}</span>
                            </span>
                            @if ($item->published_at)
                                <span class="gmni-news-sb__cat-count">
                                    {{ $item->published_at->locale('id')->translatedFormat('j M Y') }}
                                </span>
                            @endif
                        </a>
                    @empty
                        <p class="gmni-news-sb__empty">Belum ada postingan.</p>
                    @endforelse
                </div>
            </div>

            {{-- 3. Kategori --}}
            <div class="gmni-news-sb__box">
                <div class="gmni-news-sb__cat-head">
                    <div class="gmni-news-sb__cat-heading">
                        <span class="material-symbols-outlined gmni-news-sb__cat-icon" aria-hidden="true">folder_open</span>
                        <h3 class="gmni-news-sb__cat-title">Kategori</h3>
                    </div>
                    <span class="gmni-news-sb__cat-tag">Topik</span>
                </div>

                <div class="gmni-news-sb__cat-list">
                    <a
                        href="{{ route('berita.index', array_filter(['q' => $search])) }}"
                        class="gmni-news-sb__cat-item {{ $kategoriSlug === '' ? 'is-active' : '' }}"
                    >
                        <span class="gmni-news-sb__cat-name">
                            <span class="gmni-news-sb__cat-dot" aria-hidden="true"></span>
                            <span>Semua kategori</span>
                        </span>
                        <span class="gmni-news-sb__cat-count">{{ number_format($totalPublished, 0, ',', '.') }}</span>
                    </a>

                    @foreach ($kategoriList as $kategori)
                        <a
                            href="{{ route('berita.index', array_filter(['q' => $search, 'kategori' => $kategori->slug])) }}"
                            class="gmni-news-sb__cat-item {{ $kategoriSlug === $kategori->slug ? 'is-active' : '' }}"
                        >
                            <span class="gmni-news-sb__cat-name">
                                <span class="gmni-news-sb__cat-dot" aria-hidden="true"></span>
                                <span>{{ $kategori->nama }}</span>
                            </span>
                            <span class="gmni-news-sb__cat-count">{{ number_format($kategori->berita_count ?? 0, 0, ',', '.') }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</section>

<style>
    /* CSS unik khusus sidebar berita di dalam file ini saja */
    .gmni-news-sb {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .gmni-news-sb__box {
        background-color: var(--color-surface, #ffffff);
        border: 1px solid var(--color-line, rgba(0, 0, 0, 0.12));
        border-radius: 10px;
        padding: 16px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }

    .gmni-news-sb__search-title {
        margin: 0 0 12px;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.35;
        color: var(--color-on-surface, #111827);
    }

    .gmni-news-sb__search-form {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .gmni-news-sb__search-row {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .gmni-news-sb__input-wrap {
        flex: 1;
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        height: 38px;
        padding: 0 10px;
        border-radius: 7px;
        border: 1px solid var(--color-line, rgba(0, 0, 0, 0.16));
        background-color: var(--color-surface-container, #f8fafc);
    }

    .gmni-news-sb__input-wrap:focus-within {
        border-color: var(--color-primary, #b91c1c);
    }

    .gmni-news-sb__search-icon {
        font-size: 17px;
        color: var(--color-on-surface-muted, #6b7280);
        flex-shrink: 0;
    }

    .gmni-news-sb__input {
        width: 100%;
        min-width: 0;
        border: 0;
        outline: 0;
        background: transparent;
        padding: 0;
        font-size: 12.5px;
        color: var(--color-on-surface, #111827);
    }

    .gmni-news-sb__input::placeholder {
        color: var(--color-on-surface-muted, #6b7280);
    }

    .gmni-news-sb__btn-cari {
        height: 38px;
        padding: 0 14px;
        border: 0;
        border-radius: 7px;
        background-color: var(--color-primary, #b91c1c);
        color: var(--color-on-primary, #ffffff);
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        flex-shrink: 0;
        transition: background-color 0.2s ease;
    }

    .gmni-news-sb__btn-cari:hover {
        background-color: var(--color-primary-hover, #991b1b);
    }

    .gmni-news-sb__reset-wrap {
        display: flex;
        justify-content: flex-end;
    }

    .gmni-news-sb__reset-link {
        font-size: 12px;
        color: var(--color-on-surface-muted, #6b7280);
        text-decoration: none;
    }

    .gmni-news-sb__reset-link:hover {
        color: var(--color-primary, #b91c1c);
    }

    .gmni-news-sb__empty {
        margin: 0;
        padding: 12px 0;
        font-size: 12.5px;
        color: var(--color-on-surface-muted, #6b7280);
    }

    .gmni-news-sb__cat-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding-bottom: 10px;
        margin-bottom: 4px;
        border-bottom: 1px solid var(--color-line, rgba(0, 0, 0, 0.1));
    }

    .gmni-news-sb__cat-heading {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .gmni-news-sb__cat-icon {
        font-size: 16px;
        color: var(--color-primary, #b91c1c);
    }

    .gmni-news-sb__cat-title {
        margin: 0;
        font-size: 13.5px;
        font-weight: 700;
        color: var(--color-on-surface, #111827);
    }

    .gmni-news-sb__cat-tag {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--color-on-surface-muted, #6b7280);
    }

    .gmni-news-sb__cat-list {
        display: flex;
        flex-direction: column;
    }

    .gmni-news-sb__recent-row,
    .gmni-news-sb__cat-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 0;
        border-bottom: 1px solid var(--color-line, rgba(0, 0, 0, 0.08));
        font-size: 12.5px;
        color: var(--color-on-surface, #111827);
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .gmni-news-sb__recent-row:last-child,
    .gmni-news-sb__cat-item:last-child {
        border-bottom: 0;
    }

    .gmni-news-sb__recent-row:hover,
    .gmni-news-sb__cat-item:hover,
    .gmni-news-sb__cat-item.is-active {
        color: var(--color-primary, #b91c1c);
        font-weight: 600;
    }

    .gmni-news-sb__recent-main,
    .gmni-news-sb__cat-name {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .gmni-news-sb__recent-text,
    .gmni-news-sb__cat-name span:last-child {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .gmni-news-sb__cat-dot {
        width: 6px;
        height: 6px;
        border-radius: 9999px;
        background-color: var(--color-on-surface-muted, #9ca3af);
        flex-shrink: 0;
    }

    .gmni-news-sb__recent-row:hover .gmni-news-sb__cat-dot,
    .gmni-news-sb__cat-item:hover .gmni-news-sb__cat-dot,
    .gmni-news-sb__cat-item.is-active .gmni-news-sb__cat-dot {
        background-color: var(--color-primary, #b91c1c);
    }

    .gmni-news-sb__cat-count {
        font-size: 11px;
        color: var(--color-on-surface-muted, #6b7280);
        font-variant-numeric: tabular-nums;
        flex-shrink: 0;
    }
</style>