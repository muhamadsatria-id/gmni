<?php

namespace App\Http\Controllers;

use App\Models\Dpk;
use App\Models\Karya;
use App\Models\Kategori;
use App\Models\Pengaturan;
use App\Models\SosialMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerpustakaanController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = trim($request->string('q')->toString() ?: $request->string('search')->toString());
        $kategoriSlug = trim($request->string('kategori')->toString());

        $kategoriList = Kategori::query()
            ->where('tipe', 'karya')
            ->withCount(['karya' => fn (Builder $query) => $query->published()])
            ->orderBy('nama')
            ->get();

        if ($kategoriList->doesntContain('slug', $kategoriSlug)) {
            $kategoriSlug = '';
        }

        $totalPublished = Karya::query()->published()->count();

        $baseQuery = Karya::query()
            ->published()
            ->with(['kategori', 'user', 'media'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';

                $query->where(function (Builder $query) use ($term): void {
                    $query->where('judul', 'like', $term)
                        ->orWhere('abstrak', 'like', $term)
                        ->orWhere('penulis_nama', 'like', $term)
                        ->orWhere('kata_kunci', 'like', $term);
                });
            })
            ->when($kategoriSlug !== '', function (Builder $query) use ($kategoriSlug): void {
                $query->whereHas('kategori', fn (Builder $query) => $query
                    ->where('slug', $kategoriSlug)
                    ->where('tipe', 'karya'));
            });

        $filteredTotal = (clone $baseQuery)->count();

        $featured = $filteredTotal > 3
            ? (clone $baseQuery)->latest('published_at')->latest('id')->take(3)->get()
            : collect();

        $karyaQuery = (clone $baseQuery)->latest('published_at')->latest('id');

        if ($featured->isNotEmpty()) {
            $karyaQuery->whereNotIn('id', $featured->pluck('id'));
        }

        $karya = $karyaQuery->paginate(8)->withQueryString();
        $hasFilters = $search !== '' || $kategoriSlug !== '';

        $pengaturan = Pengaturan::query()->first();
        $sosialMedia = SosialMedia::query()->active()->orderBy('urutan')->get();
        $dpkList = Dpk::query()->active()->orderBy('nama')->get();

        $metaTitle = 'Perpustakaan - ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya');
        $metaDescription = 'Perpustakaan digital karya ilmiah dan referensi bacaan kader GMNI Sukabumi Raya.';
        $metaCanonical = route('perpustakaan.index');
        $metaImage = asset('images/home-karya.jpg');
        $metaType = 'website';

        return view('pages.perpustakaan', compact(
            'pengaturan',
            'sosialMedia',
            'dpkList',
            'kategoriList',
            'karya',
            'featured',
            'search',
            'kategoriSlug',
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
