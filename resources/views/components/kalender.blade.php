@props([
    'calendarMonth',
    'calendarDays',
    'agendaByDate' => null,
])

@php
    $agendaByDate = $agendaByDate ?? collect();
    $monthLabel = $calendarMonth->copy()->locale('id')->translatedFormat('F Y');
    $previousMonth = $calendarMonth->copy()->subMonth()->format('Y-m');
    $nextMonth = $calendarMonth->copy()->addMonth()->format('Y-m');
    $isCurrentMonth = $calendarMonth->isSameMonth(now());
    $previousMonthLabel = $calendarMonth->copy()->subMonth()->locale('id')->translatedFormat('F Y');
    $nextMonthLabel = $calendarMonth->copy()->addMonth()->locale('id')->translatedFormat('F Y');
@endphp

<div class="bg-surface text-on-surface rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-start justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-headline-sm text-on-surface">{{ $monthLabel }}</h2>
            <p class="font-body text-body-sm text-on-surface-muted">Titik menandai hari yang memiliki agenda.</p>
        </div>

        <div class="flex shrink-0 items-center gap-gutter-xs">
            <a
                href="{{ route('kalender.index', ['bulan' => $previousMonth]) }}"
                aria-label="Bulan sebelumnya: {{ $previousMonthLabel }}"
                title="Bulan sebelumnya"
                class="inline-flex h-11 w-11 items-center justify-center rounded text-on-surface transition-colors duration-state-change hover:bg-surface-container focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
            </a>
            <a
                href="{{ route('kalender.index', ['bulan' => $nextMonth]) }}"
                aria-label="Bulan berikutnya: {{ $nextMonthLabel }}"
                title="Bulan berikutnya"
                class="inline-flex h-11 w-11 items-center justify-center rounded text-on-surface transition-colors duration-state-change hover:bg-surface-container focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
            </a>
        </div>
    </div>

    @if (! $isCurrentMonth)
        <a
            href="{{ route('kalender.index') }}"
            class="inline-flex min-h-11 w-fit items-center gap-gutter-xs font-label text-label-sm text-primary transition-colors duration-state-change hover:text-primary-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
        >
            <span class="material-symbols-outlined text-label-md" aria-hidden="true">today</span>
            Kembali ke bulan ini
        </a>
    @endif

    <div class="grid grid-cols-7 pb-gutter-xs text-center font-label text-label-sm text-on-surface-muted" aria-hidden="true">
        @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayLabel)
            <span>{{ $dayLabel }}</span>
        @endforeach
    </div>

    <div class="grid grid-cols-7 border-l border-t border-outline tabular-nums">
        @foreach ($calendarDays as $day)
            @php
                $dateKey = $day->toDateString();
                $agendaCount = (int) ($agendaByDate[$dateKey] ?? 0);
                $isDayInMonth = $day->month === $calendarMonth->month && $day->year === $calendarMonth->year;
                $isToday = $day->isToday();
                $dayLabel = $day->copy()->locale('id')->translatedFormat('l, j F Y');

                if ($agendaCount > 0) {
                    $dayLabel .= ', '.$agendaCount.' agenda';
                }
            @endphp

            <div @class([
                'relative flex h-12 flex-col items-center justify-center border-b border-r border-outline',
                'bg-primary text-on-primary' => $isToday,
                'text-on-surface' => ! $isToday && $isDayInMonth,
                'text-on-surface-muted' => ! $isToday && ! $isDayInMonth,
            ])>
                <span class="sr-only">{{ $dayLabel }}</span>
                <span class="font-body text-body-sm" aria-hidden="true">{{ $day->day }}</span>

                @if ($agendaCount > 0)
                    <span @class([
                        'mt-gutter-xs h-1.5 w-1.5 rounded-full',
                        'bg-on-primary' => $isToday,
                        'bg-primary' => ! $isToday,
                    ]) aria-hidden="true"></span>
                @endif
            </div>
        @endforeach
    </div>
</div>
