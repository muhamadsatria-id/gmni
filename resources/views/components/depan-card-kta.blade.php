@props([
    'anggota' => null,
    'pengaturan' => null,
])

@php
    $siteName = $pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya';
    $nameParts = explode('GMNI', $siteName, 2);
    $brandPrimary = trim(($nameParts[0] ?? 'DPC ') . 'GMNI');
    $brandSecondary = trim($nameParts[1] ?? 'Sukabumi Raya');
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
@endphp

<div class="rounded-lg p-gutter-lg bg-gradient-to-br from-surface-dark via-primary-hover to-primary text-on-surface-dark flex flex-col justify-between gap-gutter-md border border-outline-dark">
    <div class="flex items-start justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
            <img src="{{ $logoUrl }}" alt="Lambang {{ $siteName }}" width="36" height="36" class="w-9 h-9 rounded-sm object-contain" loading="lazy" decoding="async">
            <div class="flex flex-col">
                <span class="font-label text-label-md text-on-surface-dark leading-none">{{ $brandPrimary }}</span>
                <span class="font-label text-label-sm text-on-surface-dark tracking-wider">{{ $brandSecondary }}</span>
            </div>
        </div>

        <div class="text-right flex flex-col items-end">
            <span class="font-headline text-title-md text-on-surface-dark tracking-wide">KARTU TANDA ANGGOTA</span>
            <span class="font-label text-label-sm text-on-surface-dark tabular-nums break-all">{{ $noKta }}</span>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-gutter-md items-center">
        <div class="col-span-4">
            <img
                src="{{ $photoUrl }}"
                alt="{{ $hasAvatar ? 'Foto '.$nama : 'Lambang '.$siteName }}"
                width="320"
                height="144"
                class="w-full h-36 {{ $hasAvatar ? 'object-cover' : 'object-contain p-gutter-md bg-surface-dark/40' }} rounded-sm border border-outline-dark"
                loading="lazy"
                decoding="async"
            >
        </div>

        <div class="col-span-8 grid grid-cols-12 gap-y-gutter-xs font-body text-body-sm break-words">
            <span class="col-span-5 font-label text-label-sm text-on-surface-dark">Nama</span>
            <span class="col-span-7 text-on-surface-dark">: {{ $nama }}</span>

            <span class="col-span-5 font-label text-label-sm text-on-surface-dark">Komisariat</span>
            <span class="col-span-7 text-on-surface-dark">: {{ $komisariat }}</span>

            <span class="col-span-5 font-label text-label-sm text-on-surface-dark">Kampus</span>
            <span class="col-span-7 text-on-surface-dark">: {{ $kampus }}</span>

            <span class="col-span-5 font-label text-label-sm text-on-surface-dark">Jurusan</span>
            <span class="col-span-7 text-on-surface-dark">: {{ $jurusan }}</span>

            <span class="col-span-5 font-label text-label-sm text-on-surface-dark">Jenjang Kaderisasi</span>
            <span class="col-span-7 text-on-surface-dark">: {{ $jenjang }}</span>

            <span class="col-span-5 font-label text-label-sm text-on-surface-dark">Jabatan</span>
            <span class="col-span-7 text-on-surface-dark">: {{ $jabatan }}</span>
        </div>
    </div>

    <div class="flex items-end justify-between gap-gutter-md">
        <span class="font-label text-label-sm text-on-surface-dark">Pejuang Pemikir - Pemikir Pejuang</span>
        <div class="flex flex-col items-center gap-gutter-xs">
            <div class="w-12 h-12 bg-surface p-1 rounded-sm flex items-center justify-center" title="Ilustrasi kode QR verifikasi anggota">
                <svg viewBox="0 0 24 24" class="w-full h-full fill-current text-on-surface" role="img" aria-label="Ilustrasi kode QR verifikasi anggota">
                    <path d="M3 3h8v8H3V3zm2 2v4h4V5H5zm8-2h8v8h-8V3zm2 2v4h4V5h-4zM3 13h8v8H3v-8zm2 2v4h4v-4H5zm13-2h3v2h-3v-2zm-3 0h2v3h-2v-3zm3 3h3v2h-3v-2zm-3 3h2v2h-2v-2zm3 0h3v2h-3v-2zm-5-3h2v5h-2v-5z"></path>
                </svg>
            </div>
            <span class="font-label text-label-sm text-on-surface-dark tabular-nums" title="Tanggal terdaftar">{{ $tanggalTerbit }}</span>
        </div>
    </div>
</div>
