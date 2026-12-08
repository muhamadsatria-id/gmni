<?php

use App\Models\Berita;
use App\Models\Kategori;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeBeritaArticle(Kategori $kategori, array $attributes = []): Berita
{
    static $index = 0;
    $index++;

    return Berita::create(array_merge([
        'kategori_id' => $kategori->id,
        'judul' => 'Berita '.$index,
        'slug' => 'berita-'.$index,
        'kata_kunci' => 'kata kunci '.$index,
        'isi' => 'Isi berita '.$index,
        'status' => 'published',
        'published_at' => now()->subMinutes($index),
    ], $attributes));
}

test('halaman berita memisahkan sorotan, berita lainnya, dan mendukung pencarian serta filter', function () {
    $this->withoutVite();

    $siaran = Kategori::create([
        'tipe' => 'berita',
        'nama' => 'Siaran Pers',
        'slug' => 'siaran-pers',
    ]);
    $kajian = Kategori::create([
        'tipe' => 'berita',
        'nama' => 'Kajian & Isu Strategis',
        'slug' => 'kajian-isu-strategis',
    ]);
    Kategori::create([
        'tipe' => 'karya',
        'nama' => 'Karya Ilmiah',
        'slug' => 'karya-ilmiah',
    ]);

    $featured = makeBeritaArticle($siaran, [
        'judul' => 'Konsolidasi Akbar Kader Sukabumi',
        'slug' => 'konsolidasi-akbar-kader-sukabumi',
        'isi' => 'Rapat koordinasi cabang membahas penguatan organisasi.',
        'kata_kunci' => 'konsolidasi',
        'published_at' => now()->subMinutes(1),
    ]);
    $reforma = makeBeritaArticle($siaran, [
        'judul' => 'Siaran Pers Reforma Agraria',
        'slug' => 'siaran-pers-reforma-agraria',
        'isi' => 'DPC GMNI mendesak penyelesaian konflik agraria.',
        'kata_kunci' => 'reforma',
        'published_at' => now()->subMinutes(2),
    ]);
    $ekonomi = makeBeritaArticle($kajian, [
        'judul' => 'Kajian Ekonomi Kerakyatan',
        'slug' => 'kajian-ekonomi-kerakyatan',
        'isi' => 'Diskusi ekonomi kerakyatan bersama komisariat.',
        'kata_kunci' => 'ekonomi',
        'published_at' => now()->subMinutes(3),
    ]);
    $advokasi = makeBeritaArticle($siaran, [
        'judul' => 'Pendampingan Buruh Pelabuhan',
        'slug' => 'pendampingan-buruh-pelabuhan',
        'isi' => 'Pendampingan hukum untuk buruh pelabuhan.',
        'kata_kunci' => 'advokasi',
        'published_at' => now()->subMinutes(4),
    ]);

    foreach (range(1, 10) as $index) {
        makeBeritaArticle($kajian, [
            'judul' => 'Berita Tambahan '.$index,
            'slug' => 'berita-tambahan-'.$index,
            'isi' => 'Isi berita tambahan '.$index,
            'kata_kunci' => 'tambahan '.$index,
            'published_at' => now()->subMinutes(10 + $index),
        ]);
    }

    $this->get('/berita')
        ->assertOk()
        ->assertSee('Berita & Siaran Pers')
        ->assertSee($featured->judul)
        ->assertSee($reforma->judul)
        ->assertSee($ekonomi->judul)
        ->assertSee($advokasi->judul)
        ->assertSee('Berita Tambahan 1')
        ->assertSee('aria-current="page"', false)
        ->assertViewHas('featured', fn ($item) => $item?->is($featured))
        ->assertViewHas('secondary', fn ($items) => $items->pluck('id')->all() === [
            $reforma->id,
            $ekonomi->id,
            $advokasi->id,
        ])
        ->assertViewHas('berita', fn ($paginator) => $paginator->total() === 10 && $paginator->lastPage() === 2);

    $this->get('/berita?page=2')
        ->assertOk()
        ->assertSee('Berita Tambahan 10')
        ->assertViewHas('berita', fn ($paginator) => $paginator->currentPage() === 2);

    $this->get('/berita?kategori=kajian-isu-strategis')
        ->assertOk()
        ->assertSee($ekonomi->judul)
        ->assertSee('Berita Tambahan 1')
        ->assertDontSee($featured->judul)
        ->assertSee('aria-current="true"', false)
        ->assertViewHas('featured', null)
        ->assertViewHas('kategoriSlug', 'kajian-isu-strategis')
        ->assertViewHas('kategoriAktif', fn ($kategori) => $kategori?->is($kajian));

    $this->get('/berita?kategori=karya-ilmiah')
        ->assertOk()
        ->assertSee($featured->judul)
        ->assertViewHas('kategoriSlug', '')
        ->assertViewHas('featured', fn ($item) => $item?->is($featured));

    $this->get('/berita?q=konflik')
        ->assertOk()
        ->assertSee($reforma->judul)
        ->assertDontSee($featured->judul)
        ->assertViewHas('search', 'konflik')
        ->assertViewHas('featured', null)
        ->assertViewHas('berita', fn ($paginator) => $paginator->total() === 1);

    $this->get('/berita?search=advokasi')
        ->assertOk()
        ->assertSee($advokasi->judul)
        ->assertDontSee($featured->judul)
        ->assertViewHas('search', 'advokasi');

    $this->get('/berita?q=Konsolidasi')
        ->assertOk()
        ->assertSee($featured->judul)
        ->assertDontSee($reforma->judul)
        ->assertViewHas('featured', null);
});

test('halaman berita menampilkan empty state tanpa berita', function () {
    $this->withoutVite();

    $this->get('/berita')
        ->assertOk()
        ->assertSee('Belum ada berita yang dipublikasikan.')
        ->assertSee('Berita akan tampil setelah dipublikasikan melalui panel admin.')
        ->assertViewHas('featured', null)
        ->assertViewHas('secondary', fn ($items) => $items->isEmpty())
        ->assertViewHas('berita', fn ($paginator) => $paginator->total() === 0);
});

test('halaman berita aman ketika hanya ada satu berita terbit', function () {
    $this->withoutVite();

    $kategori = Kategori::create([
        'tipe' => 'berita',
        'nama' => 'Kabar Cabang',
        'slug' => 'kabar-cabang',
    ]);

    $berita = makeBeritaArticle($kategori, [
        'judul' => 'Satu Berita',
        'slug' => 'satu-berita',
        'published_at' => now(),
    ]);
    $draft = makeBeritaArticle($kategori, [
        'judul' => 'Draf Internal',
        'slug' => 'draf-internal',
        'status' => 'draft',
        'published_at' => null,
    ]);
    $terjadwal = makeBeritaArticle($kategori, [
        'judul' => 'Berita Terjadwal',
        'slug' => 'berita-terjadwal',
        'published_at' => now()->addDay(),
    ]);

    $this->get('/berita')
        ->assertOk()
        ->assertSee($berita->judul)
        ->assertSee('Belum ada berita lain.')
        ->assertSee(asset('images/home-berita.jpg'))
        ->assertDontSee($draft->judul)
        ->assertDontSee($terjadwal->judul)
        ->assertViewHas('featured', fn ($item) => $item?->is($berita))
        ->assertViewHas('secondary', fn ($items) => $items->isEmpty())
        ->assertViewHas('berita', fn ($paginator) => $paginator->total() === 0);
});
