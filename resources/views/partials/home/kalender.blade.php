@php
    $agenda = $agenda ?? collect();
    $calendarMonth = $calendarMonth ?? now()->startOfMonth();
    $calendarDays = $calendarDays ?? collect(range(0, 41))->map(
        fn (int $offset) => $calendarMonth->copy()->startOfWeek(\Carbon\Carbon::MONDAY)->addDays($offset)
    );
@endphp

<section id="kalender" class="max-w-6xl mx-auto px-gutter-lg py-gutter-md scroll-mt-24">
    <div class="bg-surface-dark text-on-surface-dark rounded-lg p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-md text-on-surface-dark">Kalender Organisasi</h2>
            <p class="font-body text-body-sm text-on-surface-dark-muted">
                Pantau jadwal agenda resmi, forum diskusi, dan momentum gerakan DPC serta DPK GMNI se-Sukabumi Raya.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-5 bg-surface text-on-surface rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-md">
                    <h3 class="font-headline text-headline-sm text-on-surface">{{ $calendarMonth->locale('id')->translatedFormat('F Y') }}</h3>
                    <div class="flex items-center gap-gutter-xs">
                        <a href="{{ route('home', ['bulan' => $calendarMonth->copy()->subMonth()->format('Y-m')]) }}#kalender" aria-label="Bulan sebelumnya" class="inline-flex items-center justify-center w-8 h-8 rounded text-on-surface hover:bg-surface-container transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                        </a>
                        <a href="{{ route('home', ['bulan' => $calendarMonth->copy()->addMonth()->format('Y-m')]) }}#kalender" aria-label="Bulan berikutnya" class="inline-flex items-center justify-center w-8 h-8 rounded text-on-surface hover:bg-surface-container transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-7 text-center font-label text-label-sm text-on-surface pb-gutter-xs">
                    @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayLabel)
                        <span>{{ $dayLabel }}</span>
                    @endforeach
                </div>

                <div class="grid grid-cols-7 border-t border-l border-outline tabular-nums">
                    @foreach ($calendarDays as $day)
                        <div @class([
                            'h-11 border-r border-b border-outline flex items-center justify-center',
                            'bg-primary text-on-primary font-label text-label-md' => $day->isToday(),
                            'font-body text-body-sm text-on-surface' => ! $day->isToday() && $day->month === $calendarMonth->month,
                            'font-body text-body-sm text-on-surface-muted' => ! $day->isToday() && $day->month !== $calendarMonth->month,
                        ])>
                            <span>{{ $day->day }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <h3 class="font-headline text-headline-sm text-on-surface-dark">Agenda Terdekat</h3>

                <div class="flex flex-col gap-gutter-md">
                    @forelse ($agenda as $item)
                        <article id="agenda-{{ $item->id }}" class="bg-surface-container text-on-surface-container rounded-md p-gutter-md flex flex-col gap-gutter-xs scroll-mt-24">
                            <span class="font-label text-label-sm text-on-surface-muted">
                                {{ $item->kategori?->nama ?? 'Agenda' }}
                                @if ($item->tanggal_mulai)
                                    <span aria-hidden="true">|</span> {{ $item->tanggal_mulai->locale('id')->translatedFormat('l, j F Y') }}
                                @endif
                            </span>
                            <h4 class="font-title text-title-md text-on-surface">{{ $item->nama }}</h4>
                            @if ($item->deskripsi)
                                <p class="font-body text-body-sm text-on-surface-muted">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 180) }}
                                </p>
                            @endif
                            <div class="flex flex-wrap items-center gap-gutter-md mt-gutter-xs text-on-surface">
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
