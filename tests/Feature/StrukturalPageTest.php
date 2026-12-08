<?php

use App\Models\Anggota;
use App\Models\Dpk;
use App\Models\Struktural;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeStrukturalFixture(string $nama, string $periode, string $tingkat, int $urutan): Struktural
{
    $dpk = Dpk::firstOrCreate(
        ['slug' => 'dpk-gmni-sukabumi'],
        ['nama' => 'DPK GMNI Sukabumi', 'is_active' => true]
    );

    $anggota = Anggota::create([
        'dpk_id' => $dpk->id,
        'nama' => $nama,
        'status_keanggotaan' => 'aktif',
    ]);

    return Struktural::create([
        'dpk_id' => $dpk->id,
        'anggota_id' => $anggota->id,
        'jabatan' => 'Jabatan '.$nama,
        'tingkat' => $tingkat,
        'periode' => $periode,
        'urutan' => $urutan,
    ]);
}

test('halaman struktural memisahkan pimpinan dan jajaran serta memfilter periode', function () {
    $this->withoutVite();

    foreach (range(1, 8) as $index) {
        makeStrukturalFixture('Pengurus '.$index, '2024-2027', 'dpc', $index);
    }

    makeStrukturalFixture('Pengurus Lama', '2021-2024', 'dpc', 1);
    makeStrukturalFixture('Pengurus Komisariat', '2024-2027', 'komisariat', 1);

    $this->get('/struktural')
        ->assertOk()
        ->assertSee('Struktural Kepengurusan')
        ->assertSee('Pengurus 1')
        ->assertSee('Pengurus 3')
        ->assertSee('Jajaran bidang')
        ->assertSee('Pengurus 4')
        ->assertSee('Tingkat DPC')
        ->assertSee('periode 2024-2027');

    $this->get('/struktural?periode=2021-2024')
        ->assertOk()
        ->assertSee('Pengurus Lama')
        ->assertDontSee('Pengurus 1')
        ->assertDontSee('Jajaran bidang');

    $this->get('/struktural?tingkat=komisariat')
        ->assertOk()
        ->assertSee('Pengurus Komisariat')
        ->assertDontSee('Pengurus 1');
});

test('halaman struktural menampilkan empty state tanpa data', function () {
    $this->withoutVite();

    $this->get('/struktural')
        ->assertOk()
        ->assertSee('Data kepengurusan belum tersedia.')
        ->assertDontSee('Bung Ahmad Ibrahim Maqbul');
});
