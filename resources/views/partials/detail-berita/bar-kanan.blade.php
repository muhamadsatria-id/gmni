@php
    $berita = $berita ?? null;
    $relatedBerita = $relatedBerita ?? collect();
    $categories = $categories ?? collect();
@endphp

@if ($berita)
    <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
        <div class="bg-surface border border-line rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-label text-label-md text-primary">Ringkasan</p>
                <h2 class="font-title text-title-lg text-on-surface">Informasi berita</h2>
            </div>

            <dl class="flex flex-col gap-gutter-sm">
                <div class="flex items-start justify-between gap-gutter-md border-b border-line pb-gutter-sm">
                    <dt class="font-body text-body-sm text-on-surface-muted">Penulis</dt>
                    <dd class="font-label text-label-md text-on-surface text-right">{{ $berita->user?->name ?: 'Redaksi GMNI' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-gutter-md border-b border-line pb-gutter-sm">
                    <dt class="font-body text-body-sm text-on-surface-muted">Kategori</dt>
                    <dd class="font-label text-label-md text-on-surface text-right">{{ $berita->kategori?->nama ?: '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-gutter-md border-b border-line pb-gutter-sm">
                    <dt class="font-body text-body-sm text-on-surface-muted">Terbit</dt>
                    <dd class="font-label text-label-md text-on-surface text-right tabular-nums">{{ $berita->published_at?->copy()->locale('id')->translatedFormat('j F Y') ?: '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-gutter-md">
                    <dt class="font-body text-body-sm text-on-surface-muted">Dibaca</dt>
                    <dd class="font-label text-label-md text-on-surface text-right tabular-nums">{{ number_format((int) ($berita->views ?? 0), 0, ',', '.') }} kali</dd>
                </div>
            </dl>
        </div>

        <div class="bg-surface border border-line rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-label text-label-md text-primary">Berita terkait</p>
                <h2 class="font-title text-title-lg text-on-surface">Baca juga</h2>
            </div>

            @if ($relatedBerita->isNotEmpty())
                <nav class="flex flex-col gap-gutter-md" aria-label="Berita terkait">
                    @foreach ($relatedBerita as $item)
                        @php
                            $itemDate = $item->published_at?->copy()->locale('id');
                        @endphp
                        <a href="{{ route('berita.show', $item->slug) }}" class="group flex flex-col gap-gutter-xs border-b border-line pb-gutter-md last:border-b-0 last:pb-0">
                            <p class="font-label text-label-sm text-on-surface-muted">
                                <span class="text-primary">{{ $item->kategori?->nama ?? 'Berita' }}</span>
                                @if ($itemDate)
                                    <span aria-hidden="true">·</span>
                                    <time datetime="{{ $item->published_at->toIso8601String() }}">{{ $itemDate->translatedFormat('j M Y') }}</time>
                                @endif
                            </p>
                            <p class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors duration-state-change text-balance">
                                {{ $item->judul }}
                            </p>
                        </a>
                    @endforeach
                </nav>
            @else
                <p class="font-body text-body-sm text-on-surface-muted">Belum ada berita terkait.</p>
            @endif

            <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-gutter-xs min-h-11 font-label text-label-md text-primary hover:text-primary-hover transition-colors duration-state-change">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Berita</span>
            </a>
        </div>

        @if ($categories->isNotEmpty())
            <div class="bg-surface border border-line rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <p class="font-label text-label-md text-primary">Kategori</p>
                    <h2 class="font-title text-title-lg text-on-surface">Jelajahi kategori</h2>
                </div>

                <div class="flex flex-wrap gap-gutter-xs">
                    @foreach ($categories as $category)
                        <a href="{{ route('berita.index', ['kategori' => $category->slug]) }}" class="inline-flex items-center min-h-11 rounded-full border border-line px-gutter-sm font-body text-body-sm text-on-surface hover:border-ink transition-colors duration-state-change">
                            {{ $category->nama }}
                            <span class="ml-gutter-xs text-on-surface-muted tabular-nums">({{ number_format($category->berita_count ?? 0, 0, ',', '.') }})</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </aside>
@endif
