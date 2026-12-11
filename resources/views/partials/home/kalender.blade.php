@php
    $agenda = $agenda ?? collect();
    $calendarMonth = $calendarMonth ?? now()->startOfMonth();
    $calendarDays = $calendarDays ?? collect(range(0, 41))->map(
        fn (int $offset) => $calendarMonth->copy()->startOfWeek(\Carbon\Carbon::MONDAY)->addDays($offset)
    );
@endphp

<section id="kalender" class="container section max-w-6xl mx-auto px-gutter-lg py-gutter-md scroll-mt-24">
    <div class="calendar-panel bg-surface-dark text-on-surface-dark rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="calendar-head section-head flex flex-col gap-gutter-xs">
            <h2 class="section-title font-headline text-headline-md text-on-surface-dark">Kalender &amp; Agenda Organisasi</h2>
            <p class="section-desc font-body-md text-on-primary">
                Pantau jadwal agenda resmi, forum diskusi, dan momentum gerakan DPC serta 10 DPK GMNI se-Sukabumi Raya.
            </p>
        </div>

        <div class="calendar-layout grid grid-cols-1 lg:grid-cols-[minmax(0,420px)_minmax(0,1fr)] gap-gutter-xl items-start">
            <div class="calendar-card bg-surface text-on-surface rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                <div class="calendar-top flex items-center justify-between gap-gutter-sm">
                    <h3 class="font-headline text-title-md text-on-surface">{{ $calendarMonth->locale('id')->translatedFormat('F Y') }}</h3>
                    <div class="calendar-controls flex items-center gap-gutter-xs">
                        <a href="{{ route('home', ['bulan' => $calendarMonth->copy()->subMonth()->format('Y-m')]) }}#kalender" aria-label="Bulan sebelumnya" class="inline-flex items-center justify-center w-9 h-9 rounded border border-outline text-on-surface hover:bg-surface-container transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-title-sm" aria-hidden="true">chevron_left</span>
                        </a>
                        <a href="{{ route('home', ['bulan' => $calendarMonth->copy()->addMonth()->format('Y-m')]) }}#kalender" aria-label="Bulan berikutnya" class="inline-flex items-center justify-center w-9 h-9 rounded border border-outline text-on-surface hover:bg-surface-container transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-title-sm" aria-hidden="true">chevron_right</span>
                        </a>
                    </div>
                </div>

                <div class="calendar-grid grid grid-cols-7 border-t border-l border-outline tabular-nums">
                    @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayLabel)
                        <div class="calendar-weekday border-r border-b border-outline flex items-center justify-center font-label text-label-sm text-on-surface-muted">{{ $dayLabel }}</div>
                    @endforeach

                    @foreach ($calendarDays as $day)
                        <div @class([
                            'calendar-day border-r border-b border-outline flex items-center justify-center text-body-sm',
                            'bg-primary text-on-primary font-medium' => $day->isToday(),
                            'text-on-surface' => ! $day->isToday() && $day->month === $calendarMonth->month,
                            'text-on-surface-muted/60 bg-surface-container/40' => ! $day->isToday() && $day->month !== $calendarMonth->month,
                            'is-today' => $day->isToday(),
                            'is-muted' => $day->month !== $calendarMonth->month,
                        ])>
                            <span>{{ $day->day }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="agenda-col flex flex-col gap-gutter-md min-w-0">

                <div class="agenda-list flex flex-col gap-gutter-md">
                    @forelse ($agenda->take(2) as $item)
                        <article id="agenda-{{ $item->id }}" class="agenda-item bg-surface-container text-on-surface-container rounded-md p-gutter-md flex flex-col gap-gutter-xs scroll-mt-24">
                            <span class="agenda-item-top font-label text-label-sm text-on-surface-muted">
                                <span class="cat">{{ $item->kategori?->nama ?? 'Agenda' }}</span>
                                @if ($item->tanggal_mulai)
                                    <time class="date" datetime="{{ $item->tanggal_mulai->toDateString() }}">{{ $item->tanggal_mulai->locale('id')->translatedFormat('l, j F Y') }}</time>
                                @endif
                            </span>
                            <h4 class="font-title text-title-md text-on-surface">{{ $item->nama }}</h4>
                            @if ($item->deskripsi)
                                <p class="font-body text-body-sm text-on-surface-muted">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 180) }}
                                </p>
                            @endif
                            <div class="agenda-item-foot flex flex-wrap items-center gap-gutter-md mt-gutter-xs text-on-surface">
                                <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm">
                                    <span class="material-symbols-outlined text-primary text-label-md" aria-hidden="true">location_on</span>
                                    <span>{{ $item->alamat ?: 'Lokasi menyusul' }}</span>
                                </span>
                                <span class="inline-flex items-center gap-gutter-xs font-label text-label-sm tabular-nums">
                                    <span class="material-symbols-outlined text-primary text-label-md" aria-hidden="true">calendar_today</span>
                                    <span>
                                        @if ($item->tanggal_mulai)
                                            {{ $item->tanggal_mulai->format('H.i') }} WIB
                                            @if ($item->tanggal_selesai)
                                                s/d {{ $item->tanggal_selesai->format('H.i') }} WIB
                                            @else
                                                s/d Selesai
                                            @endif
                                        @else
                                            Waktu menyusul
                                        @endif
                                    </span>
                                </span>
                            </div>
                        </article>
                    @empty
                        <div class="border border-outline-dark rounded-lg p-gutter-md">
                            <p class="font-title text-title-md text-on-surface-dark">Belum ada agenda terjadwal.</p>
                            <p class="font-body text-body-sm text-on-surface-dark-muted mt-gutter-xs">Agenda akan tampil di sini setelah tersedia di panel admin.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
<!-- 
@php
    $agenda = $agenda ?? collect();
    $calendarMonth = $calendarMonth ?? now()->startOfMonth();
    $calendarDays = $calendarDays ?? collect(range(0, 41))->map(
        fn (int $offset) => $calendarMonth->copy()->startOfWeek(\Carbon\Carbon::MONDAY)->addDays($offset)
    );
    $featuredAgenda = $agenda->first();
@endphp

<section id="kalender" class="container max-w-6xl mx-auto px-gutter-lg py-16 scroll-mt-24 calendar-section">

    <div class="calendar-layout grid grid-cols-1 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-6 items-stretch">

        {{-- KALENDER --}}
        <div class="calendar-card bg-white rounded-2xl p-6 md:p-7 shadow-sm border border-gray-100 flex flex-col">

            <div class="flex items-center justify-between mb-5">
                <div>
                    <span class="text-sm font-semibold text-red-600">Kalender Kegiatan</span>
                    <h3 class="text-lg font-bold text-gray-900 mt-2">
                        {{ $calendarMonth->locale('id')->translatedFormat('F Y') }}
                    </h3>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('home', ['bulan' => $calendarMonth->copy()->subMonth()->format('Y-m')]) }}#kalender"
                       aria-label="Bulan sebelumnya"
                       class="calendar-nav">
                        <span class="material-symbols-outlined">chevron_left</span>
                    </a>

                    <a href="{{ route('home', ['bulan' => $calendarMonth->copy()->addMonth()->format('Y-m')]) }}#kalender"
                       aria-label="Bulan berikutnya"
                       class="calendar-nav">
                        <span class="material-symbols-outlined">chevron_right</span>
                    </a>
                </div>
            </div>

            <div class="calendar-grid grid grid-cols-7 tabular-nums">

                @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayLabel)
                    <div class="calendar-weekday">
                        {{ $dayLabel }}
                    </div>
                @endforeach

                @foreach ($calendarDays as $day)
                    <div @class([
                        'calendar-day',
                        'is-today' => $day->isToday(),
                        'is-current-month' => $day->month === $calendarMonth->month,
                        'is-muted' => $day->month !== $calendarMonth->month,
                    ])>
                        <span>{{ $day->day }}</span>
                    </div>
                @endforeach

            </div>
        </div>


        {{-- PANEL AGENDA --}}
        <div class="calendar-contact-panel relative overflow-hidden rounded-2xl p-7 md:p-9 flex flex-col justify-center">

            <div class="calendar-panel-overlay"></div>

            <div class="calendar-panel-content relative z-10">

                <span class="text-xs md:text-sm font-bold text-red-500 tracking-wide">
                    Agenda Organisasi
                </span>

                @if ($featuredAgenda)

                    <h3 class="text-2xl md:text-3xl font-bold text-white mt-3 leading-tight max-w-md">
                        {{ $featuredAgenda->nama }}
                    </h3>

                    <p class="text-sm text-gray-300 mt-3 max-w-md leading-relaxed">
                        {{ $featuredAgenda->deskripsi
                            ? \Illuminate\Support\Str::limit(strip_tags($featuredAgenda->deskripsi), 130)
                            : 'Ikuti kegiatan dan agenda resmi DPC GMNI Sukabumi Raya.' }}
                    </p>

                    <div class="flex flex-col gap-3 mt-5 text-sm text-gray-200">

                        <span class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-red-500 text-lg">location_on</span>
                            {{ $featuredAgenda->alamat ?: 'Lokasi menyusul' }}
                        </span>

                        <span class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-red-500 text-lg">calendar_month</span>
                            @if ($featuredAgenda->tanggal_mulai)
                                {{ $featuredAgenda->tanggal_mulai->locale('id')->translatedFormat('l, j F Y') }}
                            @else
                                Jadwal menyusul
                            @endif
                        </span>

                    </div>

                    <a href="#agenda-{{ $featuredAgenda->id }}"
                       class="calendar-contact-button mt-7">
                        Lihat Agenda
                        <span class="material-symbols-outlined text-base">arrow_forward</span>
                    </a>

                @else

                    <h3 class="text-2xl md:text-3xl font-bold text-white mt-3 leading-tight max-w-md">
                        Mari Terhubung Bersama Kami
                    </h3>

                    <p class="text-sm text-gray-300 mt-3 max-w-md leading-relaxed">
                        Kami selalu terbuka untuk kolaborasi, pertanyaan,
                        dan masukan dari Anda.
                    </p>

                    <a href="#kontak" class="calendar-contact-button mt-7">
                        Kontak Kami
                        <span class="material-symbols-outlined text-base">arrow_forward</span>
                    </a>

                @endif

            </div>

        </div>

    </div>

    {{-- DAFTAR AGENDA --}}
    @if ($agenda->count() > 1)
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-4">

            @foreach ($agenda->skip(1)->take(2) as $item)
                <article id="agenda-{{ $item->id }}"
                         class="agenda-item bg-white border border-gray-100 shadow-sm rounded-xl p-5">

                    <span class="text-xs font-semibold text-red-600">
                        {{ $item->kategori?->nama ?? 'Agenda' }}
                    </span>

                    <h4 class="font-bold text-gray-900 mt-2">
                        {{ $item->nama }}
                    </h4>

                    @if ($item->deskripsi)
                        <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 130) }}
                        </p>
                    @endif

                    <div class="flex flex-wrap gap-4 mt-4 text-xs text-gray-500">

                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-red-600 text-base">location_on</span>
                            {{ $item->alamat ?: 'Lokasi menyusul' }}
                        </span>

                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-red-600 text-base">calendar_month</span>
                            {{ $item->tanggal_mulai
                                ? $item->tanggal_mulai->locale('id')->translatedFormat('j F Y')
                                : 'Jadwal menyusul' }}
                        </span>

                    </div>
                </article>
            @endforeach

        </div>
    @endif

</section> -->
