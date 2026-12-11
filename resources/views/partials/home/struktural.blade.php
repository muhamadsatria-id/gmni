@php
    $dpkList = $dpkList ?? collect();
    $struktural = $struktural ?? collect();
    $dpkCount = $dpkList->count();
    $angleStep = $dpkCount > 0 ? 360 / $dpkCount : 40;
@endphp

<section id="struktural" class="container dpk-section max-w-6xl mx-auto px-gutter-lg py-section scroll-mt-24 overflow-hidden">
    @if ($dpkList->isNotEmpty())
        <div class="dpk-orbit-wrapper" aria-label="Daftar DPK GMNI Se-Sukabumi Raya">
            <div class="dpk-orbit-container">
                {{-- Teks Tengah --}}
                <div class=" text-center z-10 flex flex-col items-center gap-gutter-xs">
                    <p class=" font-headline text-headline-xl text-on-surface">DPK GMNI</p>
                    <h2 class=" font-headline text-headline-xl text-on-surface">Se-Sukabumi <span class="text-primary-hover">Raya</span></h2>
                    <!-- @if ($struktural->isNotEmpty())
                        <p class="font-body text-body-sm text-on-surface-muted">
                            {{ $struktural->count() }} pengurus tercatat
                            @if ($struktural->take(3)->isNotEmpty())
                                <span aria-hidden="true">|</span> {{ $struktural->take(3)->pluck('jabatan')->join(', ') }}
                            @endif
                        </p>
                    @endif -->
                </div>

                {{-- Lintasan Orbit --}}
                <div class="dpk-orbit-ring">
                    @foreach ($dpkList as $index => $dpk)
                        @php
                            $angle = $index * $angleStep;
                        @endphp
                        <div class="dpk-orbit-item" style="--angle: {{ $angle }}deg;">
                            <a
                                href="{{ route('tentang.index') }}#sebaran"
                                title="{{ $dpk->nama }}"
                                class="dpk-orbit-node group flex flex-col items-center gap-1.5 text-center"
                            >
                                <span class=" w-20 h-20 sm:w-20 sm:h-20 rounded-full flex items-center justify-center  duration-state-change">
                                    <img
                                        src="{{ $dpk->logoUrl() }}"
                                        alt="Logo {{ $dpk->nama }}"
                                        width="80"
                                        height="80"
                                        loading="lazy"
                                        decoding="async"
                                        class="dpk-dot-logo w-full h-full object-contain rounded rounded-full transition-transform duration-state-change group-hover:scale-110 group-focus-visible:scale-110"
                                    >
                                </span>
                                <!-- <span class="font-label text-label-sm text-on-surface line-clamp-1 max-w-[110px]">
                                    {{ $dpk->nama }}
                                </span> -->
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- <p class="mt-gutter-md font-body text-body-sm text-on-surface-muted text-center">
                Arahkan kursor ke logo untuk menghentikan gerakan.
            </p> -->
        </div>
    @else
        <div class="flex flex-col items-center gap-gutter-xs text-center">
            <p class="dpk-title font-headline text-headline-xs text-on-surface">DPK GMNI</p>
            <h2 class="dpk-title font-headline text-headline-xs text-on-surface">Se-Sukabumi Raya</h2>
            <!-- @if ($struktural->isNotEmpty())
                <p class="font-body text-body-sm text-on-surface-muted">
                    {{ $struktural->count() }} pengurus tercatat
                    @if ($struktural->take(3)->isNotEmpty())
                        <span aria-hidden="true">|</span> {{ $struktural->take(3)->pluck('jabatan')->join(', ') }}
                    @endif
                </p>
            @endif -->
            <p class="mt-gutter-sm font-body text-body-sm text-on-surface-muted">Belum ada data DPK aktif.</p>
        </div>
    @endif
</section>

@once
    @push('styles')
        <style>
            .dpk-orbit-wrapper {
                width: 100%;
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            .dpk-orbit-container {
                position: relative;
                width: 100%;
                max-width: 920px;
                height: 500px;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .dpk-orbit-center {
                position: relative;
                max-width: 260px;
                padding: 0.75rem;
            }

            .dpk-orbit-ring {
                position: absolute;
                inset: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                transform: scaleY(0.68);
            }

            .dpk-orbit-item {
                position: absolute;
                --radius-x: 380px;
                animation: dpk-orbit-spin 26s linear infinite;
                will-change: transform;
            }

            .dpk-orbit-node {
                transform: scaleY(1.47);
                transition: transform 0.25s ease;
            }

            .dpk-orbit-node:hover,
            .dpk-orbit-node:focus-visible {
                transform: scaleY(1.47) scale(1.1);
            }

            .dpk-orbit-ring:hover .dpk-orbit-item,
            .dpk-orbit-ring:focus-within .dpk-orbit-item {
                animation-play-state: paused;
            }

            .dpk-orbit-node:hover .dpk-logo-wrap,
            .dpk-orbit-node:focus-visible .dpk-logo-wrap {
                border-color: #b70011;
            }

            @keyframes dpk-orbit-spin {
                from {
                    transform: rotate(var(--angle))
                               translateX(var(--radius-x))
                               rotate(calc(-1 * var(--angle)));
                }
                to {
                    transform: rotate(calc(var(--angle) + 360deg))
                               translateX(var(--radius-x))
                               rotate(calc(-1 * (var(--angle) + 360deg)));
                }
            }

            @media (max-width: 767px) {
                .dpk-orbit-container {
                    height: 380px;
                }

                .dpk-orbit-item {
                    --radius-x: 150px;
                }

                .dpk-orbit-center {
                    max-width: 155px;
                }
            }

            @media (prefers-reduced-motion: reduce) {
                .dpk-orbit-item {
                    animation: none;
                    transform: rotate(var(--angle))
                               translateX(var(--radius-x))
                               rotate(calc(-1 * var(--angle)));
                }
            }
        </style>
    @endpush
@endonce