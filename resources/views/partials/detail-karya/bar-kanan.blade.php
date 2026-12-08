@php
    $karya = $karya ?? null;
    $relatedKarya = $relatedKarya ?? collect();
    $dokumenUrl = $karya?->dokumenUrl();
    $canDownloadDokumen = $karya?->canDownloadDokumen(auth()->user()) ?? false;
@endphp

@if ($karya)
    <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
        <div class="bg-surface border border-line rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-label text-label-md text-primary">Informasi dokumen</p>
                <h2 class="font-title text-title-lg text-on-surface">Detail karya</h2>
            </div>

            <dl class="flex flex-col gap-gutter-sm">
                <div class="flex items-start justify-between gap-gutter-md border-b border-line pb-gutter-sm">
                    <dt class="font-body text-body-sm text-on-surface-muted">Penulis</dt>
                    <dd class="font-label text-label-md text-on-surface text-right">{{ $karya->penulis_nama ?: ($karya->user?->name ?: '-') }}</dd>
                </div>
                <div class="flex items-start justify-between gap-gutter-md border-b border-line pb-gutter-sm">
                    <dt class="font-body text-body-sm text-on-surface-muted">Kategori</dt>
                    <dd class="font-label text-label-md text-on-surface text-right">{{ $karya->kategori?->nama ?: '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-gutter-md border-b border-line pb-gutter-sm">
                    <dt class="font-body text-body-sm text-on-surface-muted">Terbit</dt>
                    <dd class="font-label text-label-md text-on-surface text-right tabular-nums">{{ $karya->published_at?->copy()->locale('id')->translatedFormat('j F Y') ?: '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-gutter-md border-b border-line pb-gutter-sm">
                    <dt class="font-body text-body-sm text-on-surface-muted">Halaman</dt>
                    <dd class="font-label text-label-md text-on-surface text-right tabular-nums">{{ $karya->jumlahHalamanLabel() }}</dd>
                </div>
                <div class="flex items-start justify-between gap-gutter-md border-b border-line pb-gutter-sm">
                    <dt class="font-body text-body-sm text-on-surface-muted">Format</dt>
                    <dd class="font-label text-label-md text-on-surface text-right">{{ $karya->formatBerkasLabel() }}</dd>
                </div>
                <div class="flex items-start justify-between gap-gutter-md">
                    <dt class="font-body text-body-sm text-on-surface-muted">Ukuran</dt>
                    <dd class="font-label text-label-md text-on-surface text-right tabular-nums">{{ $karya->ukuranFileLabel() }}</dd>
                </div>
            </dl>

            <div class="flex flex-col gap-gutter-xs pt-gutter-xs">
                @if ($dokumenUrl && $canDownloadDokumen)
                    <a href="{{ $dokumenUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center min-h-11 rounded bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary-hover transition-colors duration-state-change">
                        Buka dokumen
                    </a>
                    <a href="{{ $dokumenUrl }}" download class="inline-flex items-center justify-center min-h-11 rounded border border-line px-gutter-md font-label text-label-md text-on-surface hover:border-ink transition-colors duration-state-change">
                        Unduh dokumen
                    </a>
                @elseif ($dokumenUrl && ! $canDownloadDokumen)
                    <p class="font-body text-body-sm text-on-surface-muted">
                        Dokumen ini khusus anggota. Masuk untuk membuka atau mengunduh.
                    </p>
                    <a href="{{ route('masuk') }}" class="inline-flex items-center justify-center min-h-11 rounded bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary-hover transition-colors duration-state-change">
                        Masuk anggota
                    </a>
                @else
                    <p class="font-body text-body-sm text-on-surface-muted">Dokumen belum tersedia.</p>
                @endif
            </div>
        </div>

        <div class="bg-surface border border-line rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <p class="font-label text-label-md text-primary">Karya terkait</p>
                <h2 class="font-title text-title-lg text-on-surface">Baca juga</h2>
            </div>

            @if ($relatedKarya->isNotEmpty())
                <nav class="flex flex-col gap-gutter-md" aria-label="Karya terkait">
                    @foreach ($relatedKarya as $item)
                        @php
                            $itemDate = $item->published_at?->copy()->locale('id');
                        @endphp
                        <a href="{{ route('ilmiyah.show', $item->slug) }}" class="group flex flex-col gap-gutter-xs border-b border-line pb-gutter-md last:border-b-0 last:pb-0">
                            <p class="font-label text-label-sm text-on-surface-muted">
                                <span class="text-primary">{{ $item->kategori?->nama ?? 'Karya ilmiah' }}</span>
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
                <p class="font-body text-body-sm text-on-surface-muted">Belum ada karya terkait.</p>
            @endif

            <a href="{{ route('ilmiyah.index') }}" class="inline-flex items-center gap-gutter-xs min-h-11 font-label text-label-md text-primary hover:text-primary-hover transition-colors duration-state-change">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Karya Ilmiah</span>
            </a>
        </div>
    </aside>
@endif
