<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Dpk;
use App\Models\Pengaturan;
use App\Models\SosialMedia;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class KalenderController extends Controller
{
    public function __invoke(Request $request): View
    {
        $bulan = trim($request->string('bulan')->toString());
        $calendarMonth = now()->startOfMonth();

        if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan) === 1) {
            try {
                $calendarMonth = Carbon::createFromFormat('!Y-m', $bulan)->startOfMonth();
            } catch (\Throwable) {
                $calendarMonth = now()->startOfMonth();
            }
        }

        $monthStart = $calendarMonth->copy()->startOfMonth();
        $monthEnd = $calendarMonth->copy()->endOfMonth();
        $calendarStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
        $calendarDays = collect(range(0, 41))
            ->map(fn (int $offset) => $calendarStart->copy()->addDays($offset));

        $agendaBulan = Agenda::query()
            ->with(['kategori', 'media'])
            ->whereIn('status', ['akan_datang', 'berlangsung', 'selesai'])
            ->whereNotNull('tanggal_mulai')
            ->where('tanggal_mulai', '<=', $monthEnd)
            ->where(function (Builder $query) use ($monthStart): void {
                $query->where(function (Builder $query) use ($monthStart): void {
                    $query->whereNull('tanggal_selesai')
                        ->where('tanggal_mulai', '>=', $monthStart);
                })->orWhere('tanggal_selesai', '>=', $monthStart);
            })
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->get();

        $agendaByDate = $this->agendaByDate($agendaBulan, $monthStart, $monthEnd);

        $isCurrentMonth = $calendarMonth->isSameMonth(now());
        $today = now()->startOfDay();

        $agendaList = $isCurrentMonth
            ? $agendaBulan
                ->filter(function (Agenda $agenda) use ($today): bool {
                    $end = $agenda->tanggal_selesai ?? $agenda->tanggal_mulai;

                    return $end !== null && $end->copy()->endOfDay()->greaterThanOrEqualTo($today);
                })
                ->values()
            : $agendaBulan;

        $agendaHeading = $isCurrentMonth
            ? 'Agenda Terdekat'
            : 'Agenda '.$calendarMonth->copy()->locale('id')->translatedFormat('F Y');

        $roadmapAgenda = Agenda::query()
            ->with(['kategori', 'media'])
            ->whereIn('status', ['akan_datang', 'berlangsung'])
            ->whereNotNull('tanggal_mulai')
            ->where(function (Builder $query) use ($today): void {
                $query->where('tanggal_mulai', '>=', $today)
                    ->orWhere(function (Builder $query) use ($today): void {
                        $query->whereNotNull('tanggal_selesai')
                            ->where('tanggal_selesai', '>=', $today);
                    });
            })
            ->when($agendaBulan->isNotEmpty(), function (Builder $query) use ($agendaBulan): void {
                $query->whereNotIn('id', $agendaBulan->pluck('id')->all());
            })
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->take(6)
            ->get();

        $statusLabels = [
            'akan_datang' => 'Akan datang',
            'berlangsung' => 'Berlangsung',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $pengaturan = Pengaturan::query()->first();
        $sosialMedia = SosialMedia::query()->active()->orderBy('urutan')->get();
        $dpkList = Dpk::query()->active()->orderBy('nama')->get();

        $metaTitle = 'Kalender Agenda - ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya');
        $metaDescription = 'Agenda kegiatan dan kalender organisasi DPC GMNI Sukabumi Raya.';
        $metaCanonical = route('kalender.index');
        $metaImage = asset('images/gmni-crest.jpg');
        $metaType = 'website';

        return view('pages.kalender', compact(
            'pengaturan',
            'sosialMedia',
            'dpkList',
            'calendarMonth',
            'calendarDays',
            'agendaBulan',
            'agendaByDate',
            'agendaList',
            'agendaHeading',
            'roadmapAgenda',
            'isCurrentMonth',
            'statusLabels',
            'metaTitle',
            'metaDescription',
            'metaCanonical',
            'metaImage',
            'metaType',
        ));
    }

    /**
     * @param  Collection<int, Agenda>  $agendaBulan
     * @return Collection<string, int>
     */
    private function agendaByDate(Collection $agendaBulan, Carbon $monthStart, Carbon $monthEnd): Collection
    {
        return $agendaBulan
            ->flatMap(function (Agenda $agenda) use ($monthStart, $monthEnd): array {
                if ($agenda->tanggal_mulai === null) {
                    return [];
                }

                $start = $agenda->tanggal_mulai->copy()->startOfDay();
                $end = ($agenda->tanggal_selesai ?? $agenda->tanggal_mulai)->copy()->startOfDay();

                if ($end->lessThan($start)) {
                    $end = $start->copy();
                }

                if ($start->lessThan($monthStart)) {
                    $start = $monthStart->copy();
                }

                if ($end->greaterThan($monthEnd)) {
                    $end = $monthEnd->copy();
                }

                if ($start->greaterThan($end)) {
                    return [];
                }

                $dates = [];

                for ($date = $start->copy(); $date->lessThanOrEqualTo($end); $date->addDay()) {
                    $dates[] = $date->toDateString();
                }

                return $dates;
            })
            ->countBy();
    }
}
