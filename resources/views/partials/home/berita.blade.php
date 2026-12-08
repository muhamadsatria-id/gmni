@php
    $berita = $berita ?? collect();
    $featured = $berita->first();
    $secondary = $berita->slice(1, 2);
    $fallbackImage = asset('images/home-berita.jpg');
@endphp

<section id="berita" class="max-w-6xl mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-lg scroll-mt-24">
    <div class="flex flex-col gap-gutter-xs">
        <h2 class="font-headline text-headline-md text-on-surface">Berita</h2>
        <p class="font-body text-body-sm text-on-surface-muted">
            Kabar terkini kegiatan organisasi, siaran pers resmi, dan dinamika gerakan kader GMNI se-Sukabumi Raya.
        </p>
    </div>

    @if ($featured)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <article id="berita-{{ $featured->id }}" class="lg:col-span-7 flex flex-col gap-gutter-md scroll-mt-24">
                <img
                    src="{{ $featured->getFirstMediaUrl('thumbnail') ?: $featured->getFirstMediaUrl('gambar') ?: $fallbackImage }}"
                    alt="{{ $featured->judul }}"
                    class="w-full h-72 object-cover rounded-lg"
                    loading="lazy"
                    decoding="async"
                >
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-on-surface-muted">
                        {{ $featured->kategori?->nama ?? 'Berita' }}
                        @if ($featured->published_at)
                            <span aria-hidden="true">•</span> {{ $featured->published_at->locale('id')->translatedFormat('j F Y') }}
                        @endif
                    </span>
                    <h3 class="font-title text-title-md text-on-surface text-balance">
                        {{ $featured->judul }}
                    </h3>
                </div>
                <p class="font-body text-body-sm text-on-surface-muted text-pretty">
                    {{ \Illuminate\Support\Str::limit(strip_tags($featured->isi ?? ''), 220) }}
                </p>
                <div>
                    <a href="{{ route('berita.show', $featured->slug) }}" class="inline-flex items-center gap-gutter-xs text-on-surface hover:text-primary transition-colors duration-state-change">
                        <span class="font-label text-label-md">Lihat Selengkapnya</span>
                        <span class="material-symbols-outlined text-label-lg" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </article>

            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                @forelse ($secondary as $item)
                    <article id="berita-{{ $item->id }}" class="bg-surface-container text-on-surface-container rounded-md p-gutter-md grid grid-cols-12 gap-gutter-md items-center scroll-mt-24">
                        <img
                            src="{{ $item->getFirstMediaUrl('thumbnail') ?: $item->getFirstMediaUrl('gambar') ?: $fallbackImage }}"
                            alt="{{ $item->judul }}"
                            class="col-span-5 w-full h-36 object-cover rounded"
                            loading="lazy"
                            decoding="async"
                        >
                        <div class="col-span-7 flex flex-col gap-gutter-xs">
                            <h3 class="font-title text-label-md text-on-surface">
                                {{ $item->judul }}
                            </h3>
                            <p class="font-body text-body-sm text-on-surface-muted">
                                {{ \Illuminate\Support\Str::limit(strip_tags($item->isi ?? ''), 120) }}
                            </p>
                            <a href="{{ route('berita.show', $item->slug) }}" class="inline-flex items-center gap-gutter-xs text-on-surface hover:text-primary transition-colors duration-state-change mt-gutter-xs">
                                <span class="font-label text-label-sm">Lihat Selengkapnya</span>
                                <span class="material-symbols-outlined text-label-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="font-body text-body-sm text-on-surface-muted">Belum ada berita lain yang dipublikasikan.</p>
                @endforelse
            </div>
        </div>
    @else
        <div class="border border-outline rounded-lg p-gutter-xl text-center">
            <p class="font-title text-title-md text-on-surface">Belum ada berita yang dipublikasikan.</p>
            <p class="font-body text-body-sm text-on-surface-muted mt-gutter-xs">Berita akan tampil di sini setelah tersedia di panel admin.</p>
        </div>
    @endif
</section>
