@php
    $galeri = $galeri ?? collect();
    $fallbackImage = asset('images/home-galeri.jpg');
    $galeriItems = $galeri->map(function ($item) use ($fallbackImage) {
        return [
            'src' => $item->coverUrl() ?: $fallbackImage,
        ];
    })->values();
@endphp

<section id="galeri" class="w-full py-section flex flex-col items-center gap-gutter-xl overflow-hidden scroll-mt-24">
    <div class="max-w-6xl mx-auto px-gutter-lg w-full flex flex-col items-center text-center gap-gutter-xs">
        <h2 class="font-headline text-headline-md text-on-surface text-balance">Jejak Visual Organisasi</h2>
        <p class="font-body text-body-sm text-on-surface-muted">Dokumentasi kegiatan dan arsip visual GMNI Sukabumi Raya.</p>
    </div>

    @if ($galeri->isNotEmpty())
        <div
            id="tgh94xHero"
            class="tgh94x-hero"
            data-tgh94x-hero
            data-tgh94x-items='@json($galeriItems)'
            data-speed="4"
            data-tile-height="34"
            data-aspect-ratio="1.7778"
            data-gap="6"
            data-axis="50"
            data-curve="80"
            data-fade="10"
        >
            <style id="tgh94x-dynamic-style"></style>
            <div id="tgh94xBand" class="tgh94x-band" aria-hidden="true"></div>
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
    @push('styles')
        <style>
            .tgh94x-hero {
                --tgh94x-bg-surface: var(--color-surface, #ffffff);
                --tgh94x-bg-muted: var(--color-surface-container, #f3f4f6);
                position: relative;
                height: 520px;
                width: 100%;
                overflow: hidden;
                background-color: var(--tgh94x-bg-surface);
                container-type: size;
            }

            .tgh94x-hero *,
            .tgh94x-hero *::before,
            .tgh94x-hero *::after {
                box-sizing: border-box;
            }

            .tgh94x-band {
                pointer-events: none;
                position: absolute;
                inset: 0;
                opacity: 0;
                transition: opacity 0.5s ease;
            }

            .tgh94x-band.is-ready {
                opacity: 1;
            }

            .tgh94x-tile {
                position: absolute;
                transform-style: preserve-3d;
                animation-timing-function: linear;
                animation-iteration-count: infinite;
            }

            .tgh94x-slice {
                position: absolute;
                top: 0;
                overflow: hidden;
                background-color: var(--tgh94x-bg-muted);
            }

            .tgh94x-slice.is-first {
                border-top-left-radius: 8px;
                border-bottom-left-radius: 8px;
            }

            .tgh94x-slice.is-last {
                border-top-right-radius: 8px;
                border-bottom-right-radius: 8px;
            }

            .tgh94x-slice img {
                position: absolute;
                top: 0;
                max-width: none;
                object-fit: cover;
                user-select: none;
                -webkit-user-drag: none;
            }

            @media (max-width: 640px) {
                .tgh94x-hero {
                    height: 380px;
                }
            }

            @media (prefers-reduced-motion: reduce) {
                .tgh94x-tile {
                    animation-play-state: paused !important;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            (function () {
                const SLICES = 16;
                const CAMERA = 1.6;
                const MAX_WIDTH = 55;

                const hero = document.getElementById("tgh94xHero");
                const band = document.getElementById("tgh94xBand");
                const dynamicStyle = document.getElementById("tgh94x-dynamic-style");
                if (!hero || !band || !dynamicStyle) return;

                let IMAGES = [];
                try {
                    IMAGES = JSON.parse(hero.dataset.tgh94xItems || "[]");
                } catch (_) {
                    IMAGES = [];
                }
                if (!Array.isArray(IMAGES) || IMAGES.length === 0) return;

                const speed = Number(hero.dataset.speed ?? 4);
                const tileHeight = Number(hero.dataset.tileHeight ?? 34);
                const aspectRatio = Number(hero.dataset.aspectRatio ?? 16 / 9);
                const gap = Number(hero.dataset.gap ?? 6);
                const axis = Number(hero.dataset.axis ?? 50);
                const curve = Number(hero.dataset.curve ?? 80);
                const fade = Number(hero.dataset.fade ?? 10);

                const bend = (Math.min(85, Math.max(5, curve)) * Math.PI) / 180;
                const orbitName = "tgh94xOrbit_" + Math.random().toString(36).slice(2, 8);
                const tileClass = "tgh94xTile_" + Math.random().toString(36).slice(2, 8);

                let currentSignature = "";

                function arc(rad) {
                    return (CAMERA - 1 + Math.cos(rad)) / (2 * CAMERA * Math.sin(rad));
                }

                function measure(width, height) {
                    const h = Math.min(
                        (tileHeight / 100) * height,
                        ((MAX_WIDTH / 100) * width) / aspectRatio
                    );
                    const radius = width * arc(bend);
                    if (!(h > 0) || !(radius > 0)) {
                        return { columns: 2, sweep: 0, unit: 0, limit: 0 };
                    }
                    const deg = (rad) => (rad * 180) / Math.PI;
                    const unit = deg(h / radius);
                    const pitch = (aspectRatio + gap / 100) * unit;
                    const limit = deg(bend) + (aspectRatio * unit) / 2;
                    const columns = Math.min(60, Math.max(2, Math.ceil((2 * limit) / pitch)));
                    const round = (n) => +n.toFixed(4);
                    const sweep = round((columns * pitch) / 2);
                    return {
                        columns,
                        sweep,
                        unit: round(unit),
                        limit: round(Math.min(sweep, limit))
                    };
                }

                IMAGES.forEach(({ src }) => {
                    if (!src) return;
                    const pre = new Image();
                    pre.src = src;
                });

                const r = 100 * arc(bend);
                const radiusCss = `${+r.toFixed(3)}cqw`;
                const maskCss = `linear-gradient(90deg, transparent, #000 ${fade}%, #000 ${100 - fade}%, transparent)`;

                band.style.perspective = `${+(r * CAMERA).toFixed(3)}cqw`;
                band.style.perspectiveOrigin = `50% ${axis}%`;
                band.style.maskImage = maskCss;
                band.style.webkitMaskImage = maskCss;

                function u(n) {
                    return `calc(${+n.toFixed(4)} * min(${tileHeight}cqh, ${+(MAX_WIDTH / aspectRatio).toFixed(4)}cqw))`;
                }

                function turn(deg) {
                    return `translateZ(${radiusCss}) rotateY(${+deg.toFixed(4)}deg) translateZ(-${radiusCss})`;
                }

                function build(width, height) {
                    const { columns, sweep, unit, limit } = measure(width, height);
                    const sig = `${columns}|${sweep}|${unit}|${limit}`;
                    if (sig === currentSignature) return;
                    currentSignature = sig;

                    const hide = +(((sweep - limit) / (2 * sweep || 1)) * 100).toFixed(4);
                    dynamicStyle.textContent =
                        `@keyframes ${orbitName}{` +
                        `from{transform:${turn(-sweep)}}to{transform:${turn(sweep)}}` +
                        `0%,${hide}%,${100 - hide}%,100%{visibility:hidden}` +
                        `${hide + 0.001}%,${100 - hide - 0.001}%{visibility:visible}}` +
                        `@media(prefers-reduced-motion:reduce){.${tileClass}{animation-play-state:paused}}`;

                    const share = aspectRatio / SLICES;
                    const duration = columns * speed;
                    const fragment = document.createDocumentFragment();

                    for (let t = 0; t < columns; t++) {
                        const first = columns - 1 - t;
                        let shownIndex = first;

                        const tileEl = document.createElement("div");
                        tileEl.className = `tgh94x-tile ${tileClass}`;
                        tileEl.style.left = `calc(50% - ${u(aspectRatio / 2)})`;
                        tileEl.style.top = `calc(${axis}% - ${u(0.5)})`;
                        tileEl.style.width = u(aspectRatio);
                        tileEl.style.height = u(1);
                        tileEl.style.animationName = orbitName;
                        tileEl.style.animationDuration = `${duration}s`;
                        tileEl.style.animationDelay = `${-t * speed}s`;

                        const sliceImgs = [];

                        for (let k = 0; k < SLICES; k++) {
                            const sliceEl = document.createElement("div");
                            sliceEl.className = "tgh94x-slice";
                            if (k === 0) sliceEl.classList.add("is-first");
                            if (k === SLICES - 1) sliceEl.classList.add("is-last");

                            sliceEl.style.left = u((aspectRatio - share) / 2);
                            sliceEl.style.width = k === SLICES - 1 ? u(share) : `calc(${u(share)} + 1px)`;
                            sliceEl.style.height = u(1);
                            sliceEl.style.transform = turn((aspectRatio / 2 - (k + 0.5) * share) * unit);

                            const imgData = IMAGES[shownIndex % Math.max(IMAGES.length, 1)];
                            if (imgData) {
                                const imgEl = document.createElement("img");
                                imgEl.src = imgData.src;
                                imgEl.alt = "";
                                imgEl.draggable = false;
                                imgEl.style.left = u(-k * share);
                                imgEl.style.width = u(aspectRatio);
                                imgEl.style.height = u(1);
                                sliceEl.appendChild(imgEl);
                                sliceImgs.push(imgEl);
                            }

                            tileEl.appendChild(sliceEl);
                        }

                        tileEl.addEventListener("animationiteration", (e) => {
                            const lap = Math.round(e.elapsedTime / duration);
                            const nextIndex = lap * columns + first;
                            if (nextIndex === shownIndex) return;
                            shownIndex = nextIndex;
                            const nextImg = IMAGES[shownIndex % Math.max(IMAGES.length, 1)];
                            if (!nextImg) return;
                            sliceImgs.forEach((imgEl) => {
                                imgEl.src = nextImg.src;
                            });
                        });

                        fragment.appendChild(tileEl);
                    }

                    band.replaceChildren(fragment);
                    band.classList.add("is-ready");
                }

                const ro = new ResizeObserver((entries) => {
                    for (const entry of entries) {
                        const { width, height } = entry.contentRect;
                        build(width, height);
                    }
                });
                ro.observe(hero);
            })();
        </script>
    @endpush
@endonce