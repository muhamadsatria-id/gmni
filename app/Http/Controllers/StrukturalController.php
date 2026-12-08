<?php

namespace App\Http\Controllers;

use App\Models\Dpk;
use App\Models\Pengaturan;
use App\Models\SosialMedia;
use App\Models\Struktural;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\View\View;

class StrukturalController extends Controller
{
    public function __invoke(Request $request): View
    {
        $tingkatLabels = [
            'dpc' => 'DPC',
            'komisariat' => 'Komisariat',
            'dpd' => 'DPD',
            'pusat' => 'Pusat',
        ];
        $tingkatOrder = array_flip(array_keys($tingkatLabels));

        $tingkatOptions = Struktural::query()
            ->select('tingkat')
            ->whereNotNull('tingkat')
            ->where('tingkat', '!=', '')
            ->distinct()
            ->pluck('tingkat')
            ->sortBy(fn (string $tingkat): int => $tingkatOrder[$tingkat] ?? 99)
            ->values();

        $requestedTingkat = trim((string) $request->query('tingkat', ''));
        $defaultTingkat = $tingkatOptions->contains('dpc') ? 'dpc' : $tingkatOptions->first();
        $tingkat = $tingkatOptions->contains($requestedTingkat) ? $requestedTingkat : $defaultTingkat;

        $periodeOptions = Struktural::query()
            ->when($tingkat !== null, fn (Builder $query) => $query->where('tingkat', $tingkat))
            ->select('periode')
            ->whereNotNull('periode')
            ->where('periode', '!=', '')
            ->distinct()
            ->orderByDesc('periode')
            ->pluck('periode');

        $requestedPeriode = trim((string) $request->query('periode', ''));
        $defaultPeriode = $periodeOptions->first();
        $periode = $periodeOptions->contains($requestedPeriode) ? $requestedPeriode : $defaultPeriode;

        $isFiltered = ($tingkat !== null && $defaultTingkat !== null && $tingkat !== $defaultTingkat)
            || ($periode !== null && $defaultPeriode !== null && $periode !== $defaultPeriode);

        $items = Struktural::query()
            ->with(['anggota.media', 'dpk'])
            ->when($tingkat !== null, fn (Builder $query) => $query->where('tingkat', $tingkat))
            ->when($periode !== null, fn (Builder $query) => $query->where('periode', $periode))
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $pimpinan = $items->take(3)->values();
        $jajaran = $items->slice(3)->values();

        $perPage = 10;
        $totalJajaran = $jajaran->count();
        $lastPage = max(1, (int) ceil($totalJajaran / $perPage));
        $page = min(max(1, Paginator::resolveCurrentPage()), $lastPage);

        $jajaranPage = new LengthAwarePaginator(
            $jajaran->forPage($page, $perPage)->values(),
            $totalJajaran,
            $perPage,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'query' => $request->query(),
            ],
        );

        $pengaturan = Pengaturan::query()->first();
        $sosialMedia = SosialMedia::query()->active()->orderBy('urutan')->get();
        $dpkList = Dpk::query()->active()->orderBy('nama')->get();

        $metaTitle = 'Struktural - ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya');
        $metaDescription = 'Susunan struktural dan pengurus DPC GMNI Sukabumi Raya.';
        $metaCanonical = route('struktural.index');
        $metaImage = asset('images/gmni-crest.jpg');
        $metaType = 'website';

        return view('pages.struktural', compact(
            'pengaturan',
            'sosialMedia',
            'dpkList',
            'pimpinan',
            'jajaranPage',
            'tingkatOptions',
            'periodeOptions',
            'tingkat',
            'periode',
            'tingkatLabels',
            'isFiltered',
            'items',
            'metaTitle',
            'metaDescription',
            'metaCanonical',
            'metaImage',
            'metaType',
        ));
    }
}
