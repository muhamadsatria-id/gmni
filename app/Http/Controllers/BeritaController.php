<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Dpk;
use App\Models\Kategori;
use App\Models\Pengaturan;
use App\Models\SosialMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = trim($request->string('q')->toString() ?: $request->string('search')->toString());
        $kategoriSlug = trim($request->string('kategori')->toString());

        $kategoriList = Kategori::query()
            ->where('tipe', 'berita')
            ->withCount(['berita' => fn (Builder $query) => $query->published()])
            ->orderBy('nama')
            ->get();

        if ($kategoriList->doesntContain('slug', $kategoriSlug)) {
            $kategoriSlug = '';
        }

        $kategoriAktif = $kategoriList->firstWhere('slug', $kategoriSlug);
        $totalPublished = Berita::query()->published()->count();

        $baseQuery = Berita::query()
            ->published()
            ->with(['kategori', 'user', 'media'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $term = '%'.$search.'%';

                $query->where(function (Builder $query) use ($term): void {
                    $query->where('judul', 'like', $term)
                        ->orWhere('isi', 'like', $term)
                        ->orWhere('kata_kunci', 'like', $term);
                });
            })
            ->when($kategoriSlug !== '', function (Builder $query) use ($kategoriSlug): void {
                $query->whereHas('kategori', fn (Builder $query) => $query
                    ->where('slug', $kategoriSlug)
                    ->where('tipe', 'berita'));
            });

        $filteredTotal = (clone $baseQuery)->count();
        $hasFilters = $search !== '' || $kategoriSlug !== '';

        $highlight = $hasFilters
            ? collect()
            : (clone $baseQuery)->latest('published_at')->latest('id')->take(4)->get();

        $featured = $highlight->first();
        $secondary = $highlight->slice(1)->values();

        $beritaQuery = (clone $baseQuery)->latest('published_at')->latest('id');

        if ($highlight->isNotEmpty()) {
            $beritaQuery->whereNotIn('id', $highlight->pluck('id')->all());
        }

        $berita = $beritaQuery->paginate(9)->withQueryString();

        $pengaturan = Pengaturan::query()->first();
        $sosialMedia = SosialMedia::query()->active()->orderBy('urutan')->get();
        $dpkList = Dpk::query()->active()->orderBy('nama')->get();

        $metaTitle = 'Berita - ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya');
        $metaDescription = 'Kabar terkini kegiatan, siaran pers, dan dinamika gerakan DPC GMNI Sukabumi Raya.';
        $metaCanonical = route('berita.index');
        $metaImage = asset('images/home-berita.jpg');
        $metaType = 'website';

        return view('pages.berita', compact(
            'pengaturan',
            'sosialMedia',
            'dpkList',
            'kategoriList',
            'kategoriAktif',
            'berita',
            'featured',
            'secondary',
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
        $beritaItem = Berita::query()
            ->published()
            ->where('slug', $slug)
            ->with(['kategori', 'user', 'media'])
            ->firstOrFail();

        $relatedBerita = Berita::query()
            ->published()
            ->whereKeyNot($beritaItem->getKey())
            ->with(['kategori', 'user', 'media'])
            ->when($beritaItem->kategori_id, function (Builder $query) use ($beritaItem): void {
                $query->orderByRaw('kategori_id = ? desc', [$beritaItem->kategori_id]);
            })
            ->latest('published_at')
            ->latest('id')
            ->take(4)
            ->get();

        $categories = Kategori::query()
            ->where('tipe', 'berita')
            ->withCount(['berita' => fn (Builder $query) => $query->published()])
            ->orderBy('nama')
            ->get();

        $pengaturan = Pengaturan::query()->first();
        $sosialMedia = SosialMedia::query()->active()->orderBy('urutan')->get();
        $dpkList = Dpk::query()->active()->orderBy('nama')->get();

        $metaTitle = $beritaItem->judul . ' - ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya');
        $metaDescription = \Illuminate\Support\Str::limit(strip_tags((string) ($beritaItem->isi ?? $beritaItem->judul)), 160);
        $metaCanonical = route('berita.show', $beritaItem->slug);
        $metaImage = $beritaItem->thumbnailUrl() ?: asset('images/home-berita.jpg');
        $metaType = 'article';
        $seoModel = $beritaItem;

        return view('pages.detail-berita', [
            'pengaturan' => $pengaturan,
            'sosialMedia' => $sosialMedia,
            'dpkList' => $dpkList,
            'berita' => $beritaItem,
            'relatedBerita' => $relatedBerita,
            'categories' => $categories,
            'metaTitle' => $metaTitle,
            'metaDescription' => $metaDescription,
            'metaCanonical' => $metaCanonical,
            'metaImage' => $metaImage,
            'metaType' => $metaType,
            'seoModel' => $seoModel,
        ]);
    }
}
