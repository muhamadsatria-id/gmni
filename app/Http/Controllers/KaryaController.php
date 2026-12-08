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

class KaryaController extends Controller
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

        $kategoriAktif = $kategoriList->firstWhere('slug', $kategoriSlug);
        $totalPublished = Karya::query()->published()->count();

        $baseQuery = Karya::query()
            ->published()
            ->with(['kategori', 'user', 'media'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';

                $query->where(function (Builder $query) use ($term): void {
                    $query->where('judul', 'like', $term)
                        ->orWhere('abstrak', 'like', $term)
                        ->orWhere('kata_kunci', 'like', $term)
                        ->orWhere('penulis_nama', 'like', $term)
                        ->orWhere('isi', 'like', $term);
                });
            })
            ->when($kategoriSlug !== '', function (Builder $query) use ($kategoriSlug): void {
                $query->whereHas('kategori', fn (Builder $query) => $query
                    ->where('slug', $kategoriSlug)
                    ->where('tipe', 'karya'));
            });

        $filteredTotal = (clone $baseQuery)->count();
        $hasFilters = $search !== '' || $kategoriSlug !== '';

        $featured = $hasFilters
            ? null
            : (clone $baseQuery)->latest('published_at')->latest('id')->first();

        $karyaQuery = (clone $baseQuery)->latest('published_at')->latest('id');

        if ($featured) {
            $karyaQuery->whereKeyNot($featured->getKey());
        }

        $karya = $karyaQuery->paginate(6)->withQueryString();

        $pengaturan = Pengaturan::query()->first();
        $sosialMedia = SosialMedia::query()->active()->orderBy('urutan')->get();
        $dpkList = Dpk::query()->active()->orderBy('nama')->get();

        $metaTitle = 'Karya Ilmiah - ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya');
        $metaDescription = 'Kumpulan karya ilmiah, kajian, dan gagasan kader GMNI Sukabumi Raya.';
        $metaCanonical = route('ilmiyah.index');
        $metaImage = asset('images/home-karya.jpg');
        $metaType = 'website';

        return view('pages.ilmiyah', compact(
            'pengaturan',
            'sosialMedia',
            'dpkList',
            'kategoriList',
            'kategoriAktif',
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

    public function show(string $slug): View
    {
        $karya = Karya::query()
            ->published()
            ->where('slug', $slug)
            ->with(['kategori', 'user', 'media'])
            ->firstOrFail();

        $relatedKarya = Karya::query()
            ->published()
            ->whereKeyNot($karya->getKey())
            ->with(['kategori', 'user', 'media'])
            ->when($karya->kategori_id, function (Builder $query) use ($karya): void {
                $query->orderByRaw('kategori_id = ? desc', [$karya->kategori_id]);
            })
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        $pengaturan = Pengaturan::query()->first();
        $sosialMedia = SosialMedia::query()->active()->orderBy('urutan')->get();
        $dpkList = Dpk::query()->active()->orderBy('nama')->get();

        $metaTitle = $karya->judul . ' - ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya');
        $metaDescription = \Illuminate\Support\Str::limit(strip_tags((string) ($karya->abstrak ?: $karya->isi ?: $karya->judul)), 160);
        $metaCanonical = route('ilmiyah.show', $karya->slug);
        $metaImage = $karya->coverUrl() ?: asset('images/home-karya.jpg');
        $metaType = 'article';
        $seoModel = $karya;

        return view('pages.detail-ilmiyah', compact(
            'pengaturan',
            'sosialMedia',
            'dpkList',
            'karya',
            'relatedKarya',
            'metaTitle',
            'metaDescription',
            'metaCanonical',
            'metaImage',
            'metaType',
            'seoModel',
        ));
    }
}
