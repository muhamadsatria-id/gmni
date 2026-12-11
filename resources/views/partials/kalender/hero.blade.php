@php
    $agendaList = $agendaList ?? collect();
    $agendaHeading = $agendaHeading ?? 'Agenda Terdekat';
    $statusLabels = $statusLabels ?? [];
    $monthLabel = $calendarMonth->copy()->locale('id')->translatedFormat('F Y');
@endphp

<section class="container max-w-6xl mx-auto px-gutter-lg pt-gutter-xl pb-gutter-md">
    <div class="bg-surface-dark text-on-surface-dark rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="flex max-w-2xl flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-lg text-on-surface-dark">Kalender Organisasi</h1>
            <p class="section-desc font-body text-body-sm text-on-surface-dark-muted">
                Pantau jadwal agenda resmi, forum diskusi, dan momentum gerakan DPC serta DPK GMNI se-Sukabumi Raya.
            </p>
        </div>

        <div class="grid grid-cols-1 items-start gap-gutter-xl lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-kalender
                    :calendar-month="$calendarMonth"
                    :calendar-days="$calendarDays"
                    :agenda-by-date="$agendaByDate"
                />
            </div>

            <div class="flex flex-col gap-gutter-md lg:col-span-7">
                <!-- <div class="flex flex-col gap-gutter-xs">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <h2 class="font-headline text-headline-sm text-on-surface-dark">{{ $agendaHeading }}</h2>
                        <span class="rounded-full border border-outline-dark px-gutter-sm py-1 font-label text-label-sm text-on-surface-dark-muted">
                            {{ $agendaList->count() }} agenda
                        </span>
                    </div>
                    <p class="font-body text-body-sm text-on-surface-dark-muted">
                        {{ $monthLabel }}. Agenda yang tampil bersumber dari jadwal organisasi di panel admin.
                    </p>
                </div> -->

                <div class="flex flex-col gap-gutter-md">
                    @forelse ($agendaList as $item)
                        @php
                            $posterUrl = $item->getFirstMediaUrl('poster');
                            $statusLabel = $statusLabels[$item->status] ?? null;
                            $start = $item->tanggal_mulai;
                            $end = $item->tanggal_selesai;
                        @endphp

                        <article id="agenda-{{ $item->id }}" class="scroll-mt-24 rounded-md bg-surface-container p-gutter-md text-on-surface-container">
                            <div class="flex gap-gutter-md">
                                @if ($posterUrl)
                                    <img
                                        src="{{ $posterUrl }}"
                                        alt="Poster {{ $item->nama }}"
                                        width="160"
                                        height="192"
                                        loading="lazy"
                                        decoding="async"
                                        class="h-24 w-20 shrink-0 rounded object-cover"
                                    >
                                @endif

                                <div class="flex min-w-0 flex-1 flex-col gap-gutter-xs">
                                    <div class="flex flex-wrap items-center gap-gutter-xs">
                                        <span class="font-label text-label-sm text-on-surface-muted">
                                            {{ $item->kategori?->nama ?? 'Agenda' }}
                                        </span>
                                        @if ($statusLabel)
                                            <span class="font-label text-label-sm text-on-surface-muted" aria-hidden="true">·</span>
                                            <span class="font-label text-label-sm text-on-surface-muted">{{ $statusLabel }}</span>
                                        @endif
                                    </div>

                                    <h3 class="font-title text-title-md text-on-surface">{{ $item->nama }}</h3>

                                    @if ($item->deskripsi)
                                        <p class="font-body text-body-sm text-on-surface-muted">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 180) }}
                                        </p>
                                    @endif

                                    <div class="mt-gutter-xs flex flex-wrap items-center gap-gutter-md text-on-surface">
                                        <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm">
                                            <span class="material-symbols-outlined text-primary text-label-md" aria-hidden="true">location_on</span>
                                            <span>{{ $item->alamat ?: 'Lokasi menyusul' }}</span>
                                        </span>
                                        <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm tabular-nums">
                                            <span class="material-symbols-outlined text-primary text-label-md" aria-hidden="true">calendar_today</span>
                                            <span>
                                                @if ($start)
                                                    <time datetime="{{ $start->toIso8601String() }}">
                                                        {{ $start->copy()->locale('id')->translatedFormat('l, j F Y') }}
                                                    </time>
                                                    , {{ $start->format('H.i') }} WIB
                                                    @if ($end && ! $end->isSameDay($start))
                                                        - <time datetime="{{ $end->toIso8601String() }}">{{ $end->copy()->locale('id')->translatedFormat('j F Y') }}</time>
                                                    @elseif ($end)
                                                        s/d {{ $end->format('H.i') }} WIB
                                                    @endif
                                                @else
                                                    Waktu menyusul
                                                @endif
                                            </span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-lg border border-outline-dark p-gutter-md">
                            <p class="font-title text-title-md text-on-surface-dark">
                                Belum ada agenda pada {{ $monthLabel }}.
                            </p>
                            <p class="mt-gutter-xs font-body text-body-sm text-on-surface-dark-muted">
                                Agenda akan tampil setelah dijadwalkan melalui panel admin.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
