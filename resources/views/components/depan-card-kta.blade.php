@props([
    'anggota' => null,
    'pengaturan' => null,
])

@php
    $siteName = $pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya';
    $nameParts = explode('GMNI', $siteName, 2);
    $brandPrimary = trim(($nameParts[0] ?? 'DPC ') . 'GMNI');
    $brandSecondary = strtoupper(trim($nameParts[1] ?? 'Sukabumi Raya'));
    $logoUrl = $pengaturan?->getFirstMediaUrl('logo') ?: asset('images/gmni-crest.jpg');
    $avatarUrl = $anggota?->getFirstMediaUrl('avatar');
    $photoUrl = $avatarUrl ?: $logoUrl;
    $hasAvatar = filled($avatarUrl);
    $nama = $anggota?->nama ?: 'Belum ada anggota';
    $noKta = $anggota?->no_kta ?: 'Nomor KTA belum tersedia';
    $komisariat = $anggota?->dpk?->nama ?: 'Belum tersedia';
    $kampus = $anggota?->kampus ?: 'Belum tersedia';
    $jurusan = $anggota?->jurusan ?: 'Belum tersedia';
    $jenjang = $anggota?->jenjang_kaderisasi
        ?: $anggota?->riwayatKaderisasi?->first()?->jenjang
        ?: 'Belum tersedia';
    $jabatan = $anggota?->jabatan
        ?: $anggota?->struktural?->first()?->jabatan
        ?: 'Belum tersedia';
    $tanggalTerbit = $anggota?->created_at?->locale('id')->translatedFormat('d-m-Y') ?? 'Belum terdaftar';
    $ktaFrontImage = asset('assets/images/kta-depan.png');
@endphp

<div class="relative w-full aspect-[1.6/1] rounded-2xl overflow-hidden bg-surface-dark border border-outline-dark shadow-xl select-none">
    <img
        src="{{ $ktaFrontImage }}"
        alt="Kartu Tanda Anggota {{ $nama }} — {{ $siteName }}"
        class="w-full h-full object-cover"
        loading="lazy"
        decoding="async"
    >
</div>