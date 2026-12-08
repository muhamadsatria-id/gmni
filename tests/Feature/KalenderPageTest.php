<?php

use App\Models\Agenda;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeKalenderAgenda(array $attributes = []): Agenda
{
    static $index = 0;
    $index++;

    return Agenda::create(array_merge([
        'nama' => 'Agenda '.$index,
        'slug' => 'agenda-'.$index,
        'deskripsi' => 'Deskripsi agenda '.$index,
        'alamat' => 'Sekretariat DPC GMNI Sukabumi Raya',
        'tanggal_mulai' => now()->startOfMonth()->addDays(3)->setTime(15, 0),
        'tanggal_selesai' => now()->startOfMonth()->addDays(3)->setTime(17, 0),
        'status' => 'akan_datang',
    ], $attributes));
}

test('halaman kalender menampilkan agenda bulan terpilih dan roadmap', function () {
    $this->withoutVite();

    $selectedMonth = now()->startOfMonth()->subMonth();
    $nextMonth = now()->startOfMonth()->addMonth();

    $selected = makeKalenderAgenda([
        'nama' => 'Kajian Reforma Agraria',
        'slug' => 'kajian-reforma-agraria',
        'tanggal_mulai' => $selectedMonth->copy()->addDays(4)->setTime(15, 0),
        'tanggal_selesai' => $selectedMonth->copy()->addDays(4)->setTime(17, 0),
        'status' => 'selesai',
    ]);

    $upcoming = makeKalenderAgenda([
        'nama' => 'Pekan Penerimaan Anggota Baru',
        'slug' => 'pekan-penerimaan-anggota-baru',
        'tanggal_mulai' => $nextMonth->copy()->addDays(2)->setTime(9, 0),
        'tanggal_selesai' => $nextMonth->copy()->addDays(2)->setTime(12, 0),
        'status' => 'akan_datang',
    ]);

    $this->get('/kalender?bulan='.$selectedMonth->format('Y-m'))
        ->assertOk()
        ->assertSee('Agenda '.$selectedMonth->copy()->locale('id')->translatedFormat('F Y'))
        ->assertSee('Kajian Reforma Agraria')
        ->assertSee('Pekan Penerimaan Anggota Baru')
        ->assertSee('Roadmap Kalender Organisasi')
        ->assertViewHas('agendaBulan', fn ($agenda) => $agenda->contains('id', $selected->id)
            && ! $agenda->contains('id', $upcoming->id))
        ->assertViewHas('agendaList', fn ($agenda) => $agenda->contains('id', $selected->id))
        ->assertViewHas('roadmapAgenda', fn ($agenda) => $agenda->contains('id', $upcoming->id)
            && ! $agenda->contains('id', $selected->id))
        ->assertViewHas('agendaByDate', fn ($agendaByDate) => (int) $agendaByDate->get($selected->tanggal_mulai->toDateString()) === 1);
});

test('halaman kalender memakai bulan berjalan dan menampilkan empty state', function () {
    $this->withoutVite();

    $monthLabel = now()->startOfMonth()->copy()->locale('id')->translatedFormat('F Y');

    $this->get('/kalender')
        ->assertOk()
        ->assertSee('Kalender Organisasi')
        ->assertSee($monthLabel)
        ->assertSee('Belum ada agenda pada '.$monthLabel.'.')
        ->assertSee('Belum ada agenda lanjutan.');
});

test('bulan kalender yang tidak valid kembali ke bulan berjalan', function () {
    $this->withoutVite();

    $this->get('/kalender?bulan=2026-13')
        ->assertOk()
        ->assertViewHas('calendarMonth', fn ($calendarMonth) => $calendarMonth->isSameMonth(now()));
});
