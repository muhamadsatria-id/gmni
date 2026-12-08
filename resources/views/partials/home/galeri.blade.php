@php
    $galeri = $galeri ?? collect();
    $fallbackImage = asset('images/home-galeri.jpg');
@endphp

<section id="galeri" class="w-full py-section flex flex-col items-center gap-gutter-xl overflow-hidden scroll-mt-24">
    <div class="max-w-6xl mx-auto px-gutter-lg w-full flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface text-balance">Jejak Visual Organisasi</h2>
            <p class="font-body text-body-sm text-on-surface-muted">Dokumentasi kegiatan dan arsip visual GMNI Sukabumi Raya.</p>
        </div>

        @if ($galeri->count() > 1)
            <div class="flex items-center gap-gutter-xs">
                <button type="button" data-galeri-prev class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-line bg-surface text-on-surface hover:border-ink hover:bg-surface-container transition-colors duration-state-change" aria-label="Geser galeri ke kiri" aria-controls="galeri-track">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
                </button>
                <button type="button" data-galeri-next class="inline-flex items-center justify-center min-h-11 min-w-11 rounded border border-line bg-surface text-on-surface hover:border-ink hover:bg-surface-container transition-colors duration-state-change" aria-label="Geser galeri ke kanan" aria-controls="galeri-track">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                </button>
            </div>
        @endif
    </div>

    @if ($galeri->isNotEmpty())
        <div class="relative w-full max-w-full" data-galeri-slider>
            <svg viewBox="0 0 1440 48" preserveAspectRatio="none" aria-hidden="true" class="w-full h-8 text-surface fill-current absolute top-0 left-0 z-10 pointer-events-none">
                <path d="M0,0 L1440,0 L1440,12 Q720,48 0,12 Z"></path>
            </svg>

            <div class="overflow-hidden px-gutter-md" data-galeri-viewport tabindex="0" aria-label="Slider galeri, gunakan tombol panah untuk menggeser">
                <div id="galeri-track" class="flex gap-gutter-md transition-transform duration-500 ease-in-out" data-galeri-track>
                    @foreach ($galeri as $item)
                        @php
                            $imageUrl = $item->coverUrl() ?: $fallbackImage;
                            $tanggal = $item->tanggal_kegiatan?->copy()->locale('id')?->translatedFormat('j F Y');
                            $meta = collect([$item->kategori?->nama, $tanggal])->filter()->implode(' · ');
                        @endphp
                        <div class="w-[78%] sm:w-[46%] lg:w-[calc(25%-12px)] shrink-0" data-galeri-slide>
                            <button
                                type="button"
                                class="group block w-full text-left"
                                data-galeri-open
                                data-galeri-src="{{ $imageUrl }}"
                                data-galeri-title="{{ $item->nama }}"
                                data-galeri-alt="{{ $item->nama }}"
                                data-galeri-meta="{{ $meta }}"
                                aria-label="Buka foto {{ $item->nama }}"
                            >
                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $item->nama }}"
                                    width="960"
                                    height="720"
                                    class="w-full h-56 sm:h-64 object-cover rounded-sm bg-surface-container group-hover:opacity-90 transition-opacity duration-state-change"
                                    loading="lazy"
                                    decoding="async"
                                >
                                <span class="mt-gutter-xs flex flex-col gap-1">
                                    <span class="font-label text-label-sm text-on-surface-muted">{{ $meta !== '' ? $meta : 'Dokumentasi GMNI' }}</span>
                                    <span class="font-title text-title-md text-on-surface line-clamp-2">{{ $item->nama }}</span>
                                </span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <svg viewBox="0 0 1440 48" preserveAspectRatio="none" aria-hidden="true" class="w-full h-8 text-surface fill-current absolute bottom-0 left-0 z-10 pointer-events-none">
                <path d="M0,48 L1440,48 L1440,36 Q720,0 0,36 Z"></path>
            </svg>
        </div>

        <a href="{{ route('galeri.index') }}" class="inline-flex items-center justify-center bg-primary text-on-primary hover:bg-primary-hover px-gutter-lg py-gutter-sm rounded transition-colors duration-state-change ease-state-change">
            <span class="font-label text-label-md">Selengkapnya</span>
        </a>
    @else
        <div class="max-w-6xl mx-auto px-gutter-lg w-full">
            <div class="border border-outline rounded-lg p-gutter-xl text-center">
                <p class="font-title text-title-md text-on-surface">Belum ada foto galeri.</p>
                <p class="font-body text-body-sm text-on-surface-muted mt-gutter-xs">Dokumentasi kegiatan akan tampil di sini setelah tersedia di panel admin.</p>
            </div>
        </div>
    @endif
</section>

@once
    @push('scripts')
        <script>
            (() => {
                const slider = document.querySelector('[data-galeri-slider]');
                if (!slider) return;

                const viewport = slider.querySelector('[data-galeri-viewport]');
                const track = slider.querySelector('[data-galeri-track]');
                const slides = Array.from(track.querySelectorAll('[data-galeri-slide]'));
                const prev = document.querySelector('[data-galeri-prev]');
                const next = document.querySelector('[data-galeri-next]');
                if (!viewport || !track || slides.length === 0) return;

                let index = 0;
                let timer = null;
                let paused = false;
                const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                const visibleCount = () => {
                    const viewportWidth = viewport.clientWidth;
                    const slideWidth = slides[0].getBoundingClientRect().width;
                    const gap = parseFloat(getComputedStyle(track).gap || '0');
                    return Math.max(1, Math.floor((viewportWidth + gap) / (slideWidth + gap)));
                };

                const maxIndex = () => Math.max(0, slides.length - visibleCount());

                const update = () => {
                    const slideWidth = slides[0].getBoundingClientRect().width;
                    const gap = parseFloat(getComputedStyle(track).gap || '0');
                    index = Math.min(index, maxIndex());
                    track.style.transform = `translateX(-${index * (slideWidth + gap)}px)`;
                };

                const goNext = () => {
                    index = index >= maxIndex() ? 0 : index + 1;
                    update();
                };

                const goPrev = () => {
                    index = index <= 0 ? maxIndex() : index - 1;
                    update();
                };

                const stop = () => {
                    if (timer) window.clearInterval(timer);
                    timer = null;
                };

                const start = () => {
                    stop();
                    if (prefersReduced || paused || slides.length <= visibleCount()) return;
                    timer = window.setInterval(goPrev, 3500);
                };

                prev?.addEventListener('click', () => { goPrev(); start(); });
                next?.addEventListener('click', () => { goNext(); start(); });

                slider.addEventListener('mouseenter', () => { paused = true; stop(); });
                slider.addEventListener('mouseleave', () => { paused = false; start(); });
                slider.addEventListener('focusin', () => { paused = true; stop(); });
                slider.addEventListener('focusout', () => { paused = false; start(); });

                viewport.addEventListener('keydown', (event) => {
                    if (event.key === 'ArrowRight') { event.preventDefault(); goNext(); start(); }
                    if (event.key === 'ArrowLeft') { event.preventDefault(); goPrev(); start(); }
                });

                window.addEventListener('resize', () => {
                    update();
                    start();
                });

                update();
                start();
            })();
        </script>
    @endpush
@endonce
