@php
    $karya = $karya ?? collect();
    $fallbackImage = asset('images/home-karya.jpg');
@endphp

<section id="karya-ilmiah" class="container section max-w-6xl mx-auto px-gutter-lg py-gutter-md scroll-mt-24">
    <div class="karya-panel on-dark bg-surface-dark text-on-surface-dark rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="karya-head flex flex-col gap-gutter-xs">
            <h2 class="section-title font-headline text-headline-md text-on-surface-dark">Karya Ilmiah</h2>
            <p class="section-desc font-body text-body-sm text-on-surface-dark-muted">
                Ruang diskursus intelektual, kajian ilmiah, dan bedah pemikiran kader se-Sukabumi Raya untuk memperkuat dialektika gerakan.
            </p>
        </div>

        @if ($karya->isNotEmpty())
            <div class="karya-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                @foreach ($karya as $item)
                    @php
                        $karyaUrl = $item->slug ? route('ilmiyah.show', $item->slug) : route('ilmiyah.index');
                    @endphp
                    <a id="karya-{{ $item->id }}" href="{{ $karyaUrl }}" class="karya-card flex flex-col gap-gutter-sm text-on-surface-dark hover:opacity-90 transition-opacity duration-state-change h-full scroll-mt-24">
                        <div class="karya-cover">
                            <img
                                src="{{ $item->coverUrl() ?: $fallbackImage }}"
                                alt="{{ $item->judul }}"
                                width="640"
                                height="480"
                                loading="lazy"
                                decoding="async"
                            >
                        </div>
                        <span class="flex flex-col gap-gutter-xs">
                            <span class="karya-meta font-label text-label-sm text-on-surface-dark-muted">
                                {{ $item->penulis_nama ?: 'Redaksi GMNI' }}
                                @if ($item->kategori?->nama)
                                    <span aria-hidden="true">|</span> {{ $item->kategori->nama }}
                                @endif
                            </span>
                            <span class="font-title text-label-md text-on-surface-dark">{{ $item->judul }}</span>
                        </span>
                    </a>
                @endforeach
            </div>

            <div>
            </div>
        @else
            <div class="border border-outline-dark rounded-lg p-gutter-lg">
                <p class="font-title text-title-md text-on-surface-dark">Belum ada karya ilmiah yang dipublikasikan.</p>
                <p class="font-body text-body-sm text-on-surface-dark-muted mt-gutter-xs">Karya akan tampil di sini setelah tersedia di panel admin.</p>
            </div>
        @endif
    </div>
</section>
