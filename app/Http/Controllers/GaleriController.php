<?php

namespace App\Http\Controllers;

use App\Models\Dpk;
use App\Models\Galeri;
use App\Models\Kategori;
use App\Models\Pengaturan;
use App\Models\SosialMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = trim($request->string('q')->toString() ?: $request->string('search')->toString());
        $kategoriSlug = trim($request->string('kategori')->toString());
        $urutan = $request->string('urutan')->toString() === 'terlama' ? 'terlama' : 'terbaru';

        $kategoriList = Kategori::query()
            ->where('tipe', 'galeri')
            ->withCount(['galeri'])
            ->orderBy('nama')
            ->get();

        if ($kategoriList->doesntContain('slug', $kategoriSlug)) {
            $kategoriSlug = '';
        }

        $kategoriAktif = $kategoriList->firstWhere('slug', $kategoriSlug);
        $totalPublished = Galeri::query()->count();

        $baseQuery = Galeri::query()
            ->with(['kategori', 'agenda', 'media'])
            ->withCount('media')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';

                $query->where(function (Builder $query) use ($term): void {
                    $query->where('nama', 'like', $term)
                        ->orWhere('deskripsi', 'like', $term);
                });
            })
            ->when($kategoriSlug !== '', function (Builder $query) use ($kategoriSlug): void {
                $query->whereHas('kategori', fn (Builder $query) => $query
                    ->where('slug', $kategoriSlug)
                    ->where('tipe', 'galeri'));
            });

        $filteredTotal = (clone $baseQuery)->count();
        $hasFilters = $search !== '' || $kategoriSlug !== '' || $urutan !== 'terbaru';

        $galeriQuery = clone $baseQuery;

        if ($urutan === 'terlama') {
            $galeriQuery->oldest('tanggal_kegiatan')->oldest('id');
        } else {
            $galeriQuery->latest('tanggal_kegiatan')->latest('id');
        }

        $galeri = $galeriQuery->paginate(9)->withQueryString();

        $pengaturan = Pengaturan::query()->first();
        $sosialMedia = SosialMedia::query()->active()->orderBy('urutan')->get();
        $dpkList = Dpk::query()->active()->orderBy('nama')->get();

        $metaTitle = 'Galeri - ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya');
        $metaDescription = 'Dokumentasi kegiatan, aksi, dan jejak kerja kader DPC GMNI Sukabumi Raya.';
        $metaCanonical = route('galeri.index');
        $metaImage = asset('images/home-galeri.jpg');
        $metaType = 'website';

        return view('pages.galeri', compact(
            'pengaturan',
            'sosialMedia',
            'dpkList',
            'kategoriList',
            'kategoriAktif',
            'galeri',
            'search',
            'kategoriSlug',
            'urutan',
            'totalPublished',
            'filteredTotal',
            'hasFilters',
            'metaTitle',
            'metaDescription',
            'metaCanonical',
            'metaImage',
            'metaType',
        ));
    }
}
