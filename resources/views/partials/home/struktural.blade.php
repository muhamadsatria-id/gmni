@php
    $dpkList = $dpkList ?? collect();
    $struktural = $struktural ?? collect();
    $dpkLoop = $dpkList->count() > 0 && $dpkList->count() < 8 ? $dpkList->concat($dpkList)->concat($dpkList) : $dpkList;
@endphp

<section id="struktural" class="max-w-6xl mx-auto px-gutter-lg py-section scroll-mt-24 overflow-hidden">
    <div class="flex flex-col items-center gap-gutter-xl">
        <div class="text-center z-10 flex flex-col items-center gap-gutter-xs">
            <p class="font-headline text-headline-md text-on-surface">DPK GMNI</p>
            <h2 class="font-headline text-headline-md text-on-surface">Se-Sukabumi Raya</h2>
            @if ($struktural->isNotEmpty())
                <p class="font-body text-body-sm text-on-surface-muted">
                    {{ $struktural->count() }} pengurus tercatat
                    @if ($struktural->take(3)->isNotEmpty())
                        <span aria-hidden="true">|</span> {{ $struktural->take(3)->pluck('jabatan')->join(', ') }}
                    @endif
                </p>
            @endif
        </div>

        @if ($dpkList->isNotEmpty())
            <div class="w-full" aria-label="Daftar DPK GMNI Se-Sukabumi Raya">
                <div class="dpk-marquee group">
                    <div class="dpk-marquee-track">
                        @foreach ($dpkLoop as $dpk)
                            <a
                                href="{{ route('tentang.index') }}#sebaran"
                                title="{{ $dpk->nama }}"
                                class="dpk-marquee-item shrink-0 w-36 sm:w-44 flex flex-col items-center gap-gutter-sm text-center"
                            >
                                <span class="dpk-logo-wrap w-20 h-20 sm:w-24 sm:h-24 rounded-full border border-line bg-surface-container flex items-center justify-center p-3 overflow-hidden transition-colors duration-state-change">
                                    <img
                                        src="{{ $dpk->logoUrl() }}"
                                        alt="Logo {{ $dpk->nama }}"
                                        width="96"
                                        height="96"
                                        loading="lazy"
                                        decoding="async"
                                        class="w-full h-full object-contain"
                                    >
                                </span>
                                <span class="font-label text-label-sm text-on-surface line-clamp-2">{{ $dpk->nama }}</span>
                            </a>
                        @endforeach

                        @foreach ($dpkLoop as $dpk)
                            <a
                                href="{{ route('tentang.index') }}#sebaran"
                                title="{{ $dpk->nama }}"
                                aria-hidden="true"
                                tabindex="-1"
                                class="dpk-marquee-item shrink-0 w-36 sm:w-44 flex flex-col items-center gap-gutter-sm text-center"
                            >
                                <span class="dpk-logo-wrap w-20 h-20 sm:w-24 sm:h-24 rounded-full border border-line bg-surface-container flex items-center justify-center p-3 overflow-hidden transition-colors duration-state-change">
                                    <img
                                        src="{{ $dpk->logoUrl() }}"
                                        alt=""
                                        width="96"
                                        height="96"
                                        loading="lazy"
                                        decoding="async"
                                        class="w-full h-full object-contain"
                                    >
                                </span>
                                <span class="font-label text-label-sm text-on-surface line-clamp-2">{{ $dpk->nama }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                <p class="mt-gutter-sm font-body text-body-sm text-on-surface-muted text-center">Arahkan kursor ke logo untuk menghentikan gerakan.</p>
            </div>
        @else
            <p class="font-body text-body-sm text-on-surface-muted">Belum ada data DPK aktif.</p>
        @endif
    </div>
</section>

@once
    @push('styles')
        <style>
            .dpk-marquee {
                overflow: hidden;
                width: 100%;
            }

            .dpk-marquee-track {
                display: flex;
                gap: 1.5rem;
                width: max-content;
                animation: dpk-marquee-right 28s linear infinite;
            }

            .dpk-marquee:hover .dpk-marquee-track,
            .dpk-marquee:focus-within .dpk-marquee-track {
                animation-play-state: paused;
            }

            .dpk-marquee-item:hover .dpk-logo-wrap,
            .dpk-marquee-item:focus-visible .dpk-logo-wrap {
                border-color: #b70011;
            }

            @keyframes dpk-marquee-right {
                0% {
                    transform: translateX(-50%);
                }
                100% {
                    transform: translateX(0%);
                }
            }

            @media (prefers-reduced-motion: reduce) {
                .dpk-marquee-track {
                    animation: none;
                }
            }
        </style>
    @endpush
@endonce
