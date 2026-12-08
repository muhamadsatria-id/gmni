<?php

use App\Models\Anggota;
use App\Models\Dpk;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeAnggota(array $attributes = []): Anggota
{
    $dpk = Dpk::firstOrCreate(
        ['slug' => 'komisariat-ummi'],
        ['nama' => 'Komisariat UMMI', 'is_active' => true]
    );

    return Anggota::create(array_merge([
        'dpk_id' => $dpk->id,
        'nama' => 'Asep Marhaen',
        'no_kta' => 'KTA-001',
        'barcode' => 'BC-001',
        'alamat' => 'Jl. Veteran No. 19',
        'no_hp' => '081234567890',
        'tanggal_lahir' => '2001-02-03',
        'strata' => 'S1',
        'kampus' => 'Universitas Muhammadiyah Sukabumi',
        'jurusan' => 'Ilmu Hukum',
        'jenjang_kaderisasi' => 'Kader Dasar',
        'jabatan' => 'Ketua Komisariat',
        'status_keanggotaan' => 'aktif',
    ], $attributes));
}

test('halaman anggota menampilkan data, filter, dan KTA', function () {
    $this->withoutVite();

    makeAnggota();
    $budi = makeAnggota([
        'nama' => 'Budi Alumni',
        'no_kta' => 'KTA-002',
        'barcode' => 'BC-002',
        'status_keanggotaan' => 'alumni',
        'jenjang_kaderisasi' => null,
        'strata' => 'S2',
    ]);

    $this->get('/anggota')
        ->assertOk()
        ->assertSee('Asep Marhaen')
        ->assertSee('Budi Alumni')
        ->assertSee('Anggota Aktif')
        ->assertSee('Total Terdata')
        ->assertSee('KTA-001');

    $this->get('/anggota?kta='.$budi->id)
        ->assertOk()
        ->assertSee('KTA terpilih')
        ->assertSee('aria-current="true"', false);

    $this->get('/anggota?status=alumni')
        ->assertOk()
        ->assertSee('Budi Alumni')
        ->assertDontSee('Asep Marhaen');

    $this->get('/anggota?q=Tidak Ada')
        ->assertOk()
        ->assertSee('Tidak ada anggota yang cocok dengan filter.');
});
