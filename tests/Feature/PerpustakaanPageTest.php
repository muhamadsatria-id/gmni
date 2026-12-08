<?php

use App\Models\Karya;
use App\Models\Kategori;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makePerpustakaanKarya(Kategori $kategori, array $attributes = []): Karya
{
    static $index = 0;
    $index++;

    return Karya::create(array_merge([
        'kategori_id' => $kategori->id,
        'judul' => 'Koleksi '.$index,
        'slug' => 'koleksi-'.$index,
        'abstrak' => 'Ringkasan koleksi '.$index,
        'penulis_nama' => 'Penulis '.$index,
        'status' => 'published',
        'published_at' => now(),
        'jumlah_halaman' => 120,
        'format_berkas' => 'PDF',
        'ukuran_file' => '2,1 MB',
    ], $attributes));
}

test('halaman perpustakaan menampilkan koleksi unggulan, katalog, dan metadata', function () {
    $this->withoutVite();

    $ideologi = Kategori::create([
        'tipe' => 'karya',
        'nama' => 'Ideologi',
        'slug' => 'ideologi',
    ]);
    $sejarah = Kategori::create([
        'tipe' => 'karya',
        'nama' => 'Sejarah',
        'slug' => 'sejarah',
    ]);

    foreach (range(1, 5) as $index) {
        makePerpustakaanKarya($ideologi, [
            'judul' => 'Koleksi Ideologi '.$index,
            'slug' => 'koleksi-ideologi-'.$index,
            'published_at' => now()->subDays($index),
        ]);
    }

    makePerpustakaanKarya($sejarah, [
        'judul' => 'Sarinah dan Gerakan',
        'slug' => 'sarinah-dan-gerakan',
        'abstrak' => 'Pembacaan atas gagasan Sarinah dalam konteks gerakan.',
        'penulis_nama' => 'Penulis Sarinah',
        'jumlah_halaman' => 720,
        'format_berkas' => 'PDF',
        'ukuran_file' => '18,4 MB',
    ]);

    $this->get('/perpustakaan')
        ->assertOk()
        ->assertSee('Perpustakaan Digital')
        ->assertSee('Koleksi Ideologi 1')
        ->assertSee('Sarinah dan Gerakan')
        ->assertSee('Koleksi lainnya')
        ->assertSee('720 halaman')
        ->assertSee('18,4 MB');

    $this->get('/perpustakaan?kategori=sejarah')
        ->assertOk()
        ->assertSee('Sarinah dan Gerakan')
        ->assertDontSee('Koleksi Ideologi 1');

    $this->get('/perpustakaan?q=Sarinah')
        ->assertOk()
        ->assertSee('Sarinah dan Gerakan')
        ->assertDontSee('Koleksi Ideologi 1');
});

test('halaman perpustakaan menampilkan empty state tanpa koleksi', function () {
    $this->withoutVite();

    $this->get('/perpustakaan')
        ->assertOk()
        ->assertSee('Koleksi belum tersedia.')
        ->assertSee('Koleksi akan tampil setelah dipublikasikan melalui panel admin.');
});

test('metadata perpustakaan yang kosong tidak menampilkan angka palsu', function () {
    $kategori = Kategori::create([
        'tipe' => 'karya',
        'nama' => 'Kajian',
        'slug' => 'kajian',
    ]);

    $karya = makePerpustakaanKarya($kategori, [
        'judul' => 'Koleksi Tanpa Metadata',
        'slug' => 'koleksi-tanpa-metadata',
        'jumlah_halaman' => null,
        'format_berkas' => null,
        'ukuran_file' => null,
    ]);

    expect($karya->jumlahHalamanLabel())->toBe('-')
        ->and($karya->formatBerkasLabel())->toBe('-')
        ->and($karya->ukuranFileLabel())->toBe('-');
});
