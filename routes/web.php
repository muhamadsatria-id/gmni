<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\KaryaController;
use App\Http\Controllers\MasukController;
use App\Http\Controllers\PerpustakaanController;
use App\Http\Controllers\StrukturalController;
use App\Http\Controllers\TentangController;
use App\Models\Agenda;
use App\Models\Berita;
use App\Models\Dpk;
use App\Models\Galeri;
use App\Models\Karya;
use App\Models\Pengaturan;
use App\Models\SosialMedia;
use App\Models\Struktural;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

/*
|--------------------------------------------------------------------------
| Frontend routes
|--------------------------------------------------------------------------
|
| Halaman publik frontend mengambil data dari database melalui controller
| atau closure (Home). Rute admin dikelola oleh Filament.
|
*/

Route::get('/', function () {
    $pengaturan = Pengaturan::query()->first();
    $sosialMedia = SosialMedia::query()->active()->orderBy('urutan')->get();

    $berita = Berita::query()
        ->with(['kategori', 'media'])
        ->published()
        ->latest('published_at')
        ->take(3)
        ->get();

    $karya = Karya::query()
        ->with(['kategori', 'media'])
        ->published()
        ->latest('published_at')
        ->take(4)
        ->get();

    $agenda = Agenda::query()
        ->with('kategori')
        ->whereIn('status', ['akan_datang', 'berlangsung'])
        ->where(function ($query) {
            $query->whereNull('tanggal_mulai')
                ->orWhere('tanggal_mulai', '>=', now()->startOfDay());
        })
        ->orderByRaw('tanggal_mulai IS NULL')
        ->orderBy('tanggal_mulai')
        ->take(3)
        ->get();

    $galeri = Galeri::query()
        ->with('media')
        ->latest('tanggal_kegiatan')
        ->take(12)
        ->get();

    $struktural = Struktural::query()
        ->with(['anggota', 'dpk'])
        ->orderBy('urutan')
        ->get();

    $dpkList = Dpk::query()->active()->orderBy('nama')->get();

    $bulan = request()->string('bulan')->toString();
    $calendarMonth = now()->startOfMonth();

    if ($bulan !== '' && preg_match('/^\d{4}-\d{2}$/', $bulan) === 1) {
        try {
            $calendarMonth = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
        } catch (Throwable) {
            $calendarMonth = now()->startOfMonth();
        }
    }

    $calendarStart = $calendarMonth->copy()->startOfWeek(Carbon::MONDAY);
    $calendarDays = collect(range(0, 41))
        ->map(fn (int $offset) => $calendarStart->copy()->addDays($offset));

    $metaTitle = ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya') . ' - Beranda';
    $metaDescription = $pengaturan?->tagline ?: 'Dewan Pimpinan Cabang Gerakan Mahasiswa Nasional Indonesia Sukabumi Raya.';
    $metaCanonical = route('home');
    $metaImage = asset('images/gmni-crest.jpg');
    $metaType = 'website';

    return view('pages.home', compact(
        'pengaturan',
        'sosialMedia',
        'berita',
        'karya',
        'agenda',
        'galeri',
        'struktural',
        'dpkList',
        'calendarMonth',
        'calendarDays',
        'metaTitle',
        'metaDescription',
        'metaCanonical',
        'metaImage',
        'metaType',
    ));
})->name('home');

Route::get('/anggota', AnggotaController::class)->name('anggota.index');
Route::get('/struktural', StrukturalController::class)->name('struktural.index');
Route::get('/perpustakaan', PerpustakaanController::class)->name('perpustakaan.index');
Route::get('/kalender', KalenderController::class)->name('kalender.index');
Route::get('/berita', BeritaController::class)->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');
Route::get('/ilmiyah', KaryaController::class)->name('ilmiyah.index');
Route::get('/ilmiyah/{slug}', [KaryaController::class, 'show'])->name('ilmiyah.show');
Route::get('/galeri', GaleriController::class)->name('galeri.index');
Route::get('/tentang', TentangController::class)->name('tentang.index');

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [MasukController::class, 'create'])->name('masuk');
    Route::post('/masuk', [MasukController::class, 'store'])->name('masuk.store');
});

Route::post('/keluar', [MasukController::class, 'destroy'])->middleware('auth')->name('keluar');

Route::get('/sitemap.xml', function () {
    $sitemap = Sitemap::create()
        ->add(Url::create(route('home'))->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)->setPriority(1.0))
        ->add(Url::create(route('berita.index'))->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)->setPriority(0.9))
        ->add(Url::create(route('ilmiyah.index'))->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)->setPriority(0.9))
        ->add(Url::create(route('galeri.index'))->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)->setPriority(0.8))
        ->add(Url::create(route('tentang.index'))->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setPriority(0.7))
        ->add(Url::create(route('struktural.index'))->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setPriority(0.7))
        ->add(Url::create(route('anggota.index'))->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setPriority(0.6))
        ->add(Url::create(route('perpustakaan.index'))->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)->setPriority(0.7))
        ->add(Url::create(route('kalender.index'))->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)->setPriority(0.7));

    try {
        Berita::query()->published()->latest('published_at')->get(['slug', 'updated_at'])->each(function (Berita $item) use ($sitemap): void {
            if (! $item->slug) {
                return;
            }
            $url = Url::create(route('berita.show', $item->slug))->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)->setPriority(0.8);
            if ($item->updated_at) {
                $url->setLastModificationDate($item->updated_at);
            }
            $sitemap->add($url);
        });

        Karya::query()->published()->latest('published_at')->get(['slug', 'updated_at'])->each(function (Karya $item) use ($sitemap): void {
            if (! $item->slug) {
                return;
            }
            $url = Url::create(route('ilmiyah.show', $item->slug))->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)->setPriority(0.8);
            if ($item->updated_at) {
                $url->setLastModificationDate($item->updated_at);
            }
            $sitemap->add($url);
        });
    } catch (\Throwable $e) {
        // Sitemap tetap bisa diakses meski data dinamis belum tersedia.
    }

    return $sitemap->toResponse(request());
})->name('sitemap');

Route::get('/llms.txt', function () {
    $pengaturan = null;
    try {
        $pengaturan = Pengaturan::query()->first();
    } catch (\Throwable $e) {
        $pengaturan = null;
    }

    $siteName = $pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya';
    $tagline = $pengaturan?->tagline ?? 'Dewan Pimpinan Cabang Gerakan Mahasiswa Nasional Indonesia Sukabumi Raya';
    $email = $pengaturan?->email_kontak ?? '-';
    $phone = $pengaturan?->telepon_kontak ?? '-';
    $address = $pengaturan?->alamat_footer ?? 'Sukabumi Raya, Jawa Barat, Indonesia';

    $lines = [
        '# ' . $siteName,
        '',
        '> ' . $tagline,
        '',
        'Situs resmi ' . $siteName . '. Berisi informasi organisasi, berita, karya ilmiah, galeri, agenda, dan data publik GMNI Sukabumi Raya.',
        '',
        '## Halaman utama',
        '- Beranda: ' . route('home'),
        '- Tentang Kami: ' . route('tentang.index'),
        '- Berita: ' . route('berita.index'),
        '- Karya Ilmiah: ' . route('ilmiyah.index'),
        '- Perpustakaan: ' . route('perpustakaan.index'),
        '- Galeri: ' . route('galeri.index'),
        '- Kalender Agenda: ' . route('kalender.index'),
        '- Struktural: ' . route('struktural.index'),
        '- Anggota: ' . route('anggota.index'),
        '',
        '## Topik utama',
        '- Profil dan sejarah DPC GMNI Sukabumi Raya',
        '- Berita kegiatan, siaran pers, dan dinamika gerakan',
        '- Karya ilmiah dan kajian kader',
        '- Dokumentasi galeri kegiatan',
        '- Agenda organisasi dan kalender kegiatan',
        '- Struktur organisasi, DPK, dan data anggota',
        '',
        '## Kontak',
        '- Alamat: ' . $address,
        '- Email: ' . $email,
        '- Telepon: ' . $phone,
        '',
        '## Sitemap',
        '- ' . route('sitemap'),
        '',
    ];

    return response(implode("
", $lines), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
})->name('llms');
