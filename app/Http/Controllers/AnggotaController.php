<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Dpk;
use App\Models\Pengaturan;
use App\Models\RiwayatKaderisasi;
use App\Models\SosialMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnggotaController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $dpkId = $request->integer('dpk');

        $statusOptions = [
            'aktif' => 'Aktif',
            'nonaktif' => 'Nonaktif',
            'alumni' => 'Alumni',
        ];

        $status = (string) $request->query('status', '');
        $status = array_key_exists($status, $statusOptions) ? $status : '';
        $jenjang = trim((string) $request->query('jenjang', ''));
        $strata = trim((string) $request->query('strata', ''));

        $pengaturan = Pengaturan::query()->first();
        $sosialMedia = SosialMedia::query()->active()->orderBy('urutan')->get();
        $dpkList = Dpk::query()->active()->orderBy('nama')->get();

        $anggotaQuery = Anggota::query()
            ->with([
                'dpk:id,nama',
                'riwayatKaderisasi' => fn (HasMany $query) => $query->orderByDesc('tahun')->orderByDesc('id'),
                'struktural' => fn (HasMany $query) => $query->orderBy('urutan')->orderBy('id'),
            ])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';

                $query->where(function (Builder $query) use ($term): void {
                    $query
                        ->where('nama', 'like', $term)
                        ->orWhere('no_kta', 'like', $term)
                        ->orWhere('barcode', 'like', $term)
                        ->orWhere('alamat', 'like', $term)
                        ->orWhere('no_hp', 'like', $term)
                        ->orWhere('kampus', 'like', $term)
                        ->orWhere('jurusan', 'like', $term)
                        ->orWhere('jabatan', 'like', $term)
                        ->orWhere('jenjang_kaderisasi', 'like', $term)
                        ->orWhere('strata', 'like', $term)
                        ->orWhereHas('dpk', fn (Builder $query) => $query->where('nama', 'like', $term))
                        ->orWhereHas('riwayatKaderisasi', fn (Builder $query) => $query->where('jenjang', 'like', $term))
                        ->orWhereHas('struktural', fn (Builder $query) => $query->where('jabatan', 'like', $term));
                });
            })
            ->when($dpkId > 0, fn (Builder $query) => $query->where('dpk_id', $dpkId))
            ->when($status !== '', fn (Builder $query) => $query->where('status_keanggotaan', $status))
            ->when($jenjang !== '', function (Builder $query) use ($jenjang): void {
                $query->where(function (Builder $query) use ($jenjang): void {
                    $query
                        ->where('jenjang_kaderisasi', $jenjang)
                        ->orWhereHas('riwayatKaderisasi', fn (Builder $query) => $query->where('jenjang', $jenjang));
                });
            })
            ->when($strata !== '', fn (Builder $query) => $query->where('strata', $strata));

        $ktaId = $request->integer('kta');
        $ktaAnggota = $ktaId > 0
            ? (clone $anggotaQuery)->whereKey($ktaId)->first()
            : null;

        $anggota = $anggotaQuery
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $ktaAnggota ??= $anggota->first();

        $summary = [
            'total' => Anggota::query()->count(),
            'aktif' => Anggota::query()->where('status_keanggotaan', 'aktif')->count(),
            'kader' => Anggota::query()
                ->where(function (Builder $query): void {
                    $query
                        ->whereNotNull('jenjang_kaderisasi')
                        ->where('jenjang_kaderisasi', '!=', '')
                        ->orWhereHas('riwayatKaderisasi');
                })
                ->count(),
        ];

        $jenjangOptions = Anggota::query()
            ->select('jenjang_kaderisasi')
            ->whereNotNull('jenjang_kaderisasi')
            ->where('jenjang_kaderisasi', '!=', '')
            ->distinct()
            ->orderBy('jenjang_kaderisasi')
            ->pluck('jenjang_kaderisasi')
            ->merge(
                RiwayatKaderisasi::query()
                    ->select('jenjang')
                    ->whereNotNull('jenjang')
                    ->where('jenjang', '!=', '')
                    ->distinct()
                    ->orderBy('jenjang')
                    ->pluck('jenjang')
            )
            ->unique()
            ->sort()
            ->values();

        $strataOptions = Anggota::query()
            ->select('strata')
            ->whereNotNull('strata')
            ->where('strata', '!=', '')
            ->distinct()
            ->orderBy('strata')
            ->pluck('strata');

        $hasFilters = $search !== ''
            || $dpkId > 0
            || $status !== ''
            || $jenjang !== ''
            || $strata !== '';

        $metaTitle = 'Anggota - ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya');
        $metaDescription = 'Direktori anggota dan data kader GMNI Sukabumi Raya.';
        $metaCanonical = route('anggota.index');
        $metaImage = asset('images/gmni-crest.jpg');
        $metaType = 'website';

        return view('pages.anggota', compact(
            'pengaturan',
            'sosialMedia',
            'dpkList',
            'anggota',
            'summary',
            'statusOptions',
            'jenjangOptions',
            'strataOptions',
            'search',
            'dpkId',
            'status',
            'jenjang',
            'strata',
            'hasFilters',
            'ktaAnggota',
            'metaTitle',
            'metaDescription',
            'metaCanonical',
            'metaImage',
            'metaType',
        ));
    }
}
