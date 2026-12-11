@php
    $roadmapAgenda = $roadmapAgenda ?? collect();
    $statusLabels = $statusLabels ?? [];
@endphp

<section class="container max-w-6xl mx-auto px-gutter-lg py-gutter-xl">
    <div class="flex flex-col gap-gutter-lg">
        <div class="flex max-w-2xl flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface">Roadmap Kalender Organisasi</h2>
            <p class="font-body text-body-sm text-on-surface-muted">
                Rencana agenda organisasi yang akan datang, disusun dari jadwal DPC dan DPK GMNI Sukabumi Raya.
            </p>
        </div>

        @if ($roadmapAgenda->isNotEmpty())
            <ol class="relative flex flex-col gap-gutter-lg">
                @if ($roadmapAgenda->count() > 1)
                    <span class="absolute bottom-6 left-6 top-6 w-px bg-line" aria-hidden="true"></span>
                @endif

                @foreach ($roadmapAgenda as $item)
                    @php
                        $start = $item->tanggal_mulai;
                        $end = $item->tanggal_selesai;
                        $statusLabel = $statusLabels[$item->status] ?? null;
                        $posterUrl = $item->getFirstMediaUrl('poster');
                    @endphp

                    <li class="relative pl-16">
                        <div class="absolute left-0 top-0 flex h-12 w-12 flex-col items-center justify-center rounded-full border border-line bg-surface text-on-surface">
                            <time datetime="{{ $start->toDateString() }}" class="flex flex-col items-center">
                                <span class="font-headline text-title-md leading-none">{{ $start->format('d') }}</span>
                                <span class="font-label text-label-sm text-on-surface-muted">{{ $start->copy()->locale('id')->translatedFormat('M') }}</span>
                            </time>
                        </div>

                        <article class="flex flex-col gap-gutter-sm rounded-lg border border-line bg-surface p-gutter-lg">
                            <div class="flex flex-wrap items-center gap-gutter-xs">
                                <span class="font-label text-label-sm text-primary">
                                    {{ $item->kategori?->nama ?? 'Agenda' }}
                                </span>
                                @if ($statusLabel)
                                    <span class="font-label text-label-sm text-on-surface-muted" aria-hidden="true">·</span>
                                    <span class="font-label text-label-sm text-on-surface-muted">{{ $statusLabel }}</span>
                                @endif
                            </div>

                            <h3 class="font-headline text-headline-sm text-on-surface">{{ $item->nama }}</h3>

                            @if ($item->deskripsi)
                                <p class="font-body text-body-sm text-on-surface-muted">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 220) }}
                                </p>
                            @endif

                            <div class="flex flex-wrap items-center gap-gutter-md text-on-surface">
                                <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm">
                                    <span class="material-symbols-outlined text-primary text-label-md" aria-hidden="true">location_on</span>
                                    <span>{{ $item->alamat ?: 'Lokasi menyusul' }}</span>
                                </span>
                                <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm tabular-nums">
                                    <span class="material-symbols-outlined text-primary text-label-md" aria-hidden="true">calendar_today</span>
                                    <span>
                                        <time datetime="{{ $start->toIso8601String() }}">
                                            {{ $start->copy()->locale('id')->translatedFormat('l, j F Y') }}
                                        </time>
                                        @if ($end && ! $end->isSameDay($start))
                                            - <time datetime="{{ $end->toIso8601String() }}">{{ $end->copy()->locale('id')->translatedFormat('j F Y') }}</time>
                                        @elseif ($end)
                                            , {{ $start->format('H.i') }} - {{ $end->format('H.i') }} WIB
                                        @endif
                                    </span>
                                </span>
                            </div>

                            @if ($posterUrl)
                                <a
                                    href="{{ $posterUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex min-h-11 w-fit items-center gap-gutter-xs font-label text-label-sm text-primary transition-colors duration-state-change hover:text-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                                >
                                    <span class="material-symbols-outlined text-label-md" aria-hidden="true">image</span>
                                    Lihat poster
                                </a>
                            @endif
                        </article>
                    </li>
                @endforeach
            </ol>
        @else
            <div class="rounded-lg border border-line p-gutter-lg">
                <p class="font-title text-title-md text-on-surface">Belum ada agenda lanjutan.</p>
                <p class="mt-gutter-xs font-body text-body-sm text-on-surface-muted">
                    Agenda organisasi akan tampil di sini setelah dijadwalkan melalui panel admin.
                </p>
            </div>
        @endif
    </div>
</section>
