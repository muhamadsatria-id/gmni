@props([
    'pengaturan' => null,
])

@php
    $logoUrl = $pengaturan?->getFirstMediaUrl('logo') ?: asset('images/gmni-crest.jpg');
    $alamat = $pengaturan?->alamat_footer
        ?: 'Wisma Perjuangan Sukabumi, Jl. Veteran No. 19, Kota Sukabumi, Jawa Barat';
    $email = $pengaturan?->email_kontak ?: 'kontak@dpcgmnisukabumi.or.id';
@endphp

<div class="rounded-lg p-gutter-lg bg-gradient-to-br from-surface-dark via-primary-hover to-primary text-on-surface-dark flex flex-col justify-between gap-gutter-md border border-outline-dark relative overflow-hidden">
    <img src="{{ $logoUrl }}" alt="" aria-hidden="true" width="160" height="160" class="w-40 h-40 object-contain opacity-20 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 pointer-events-none" loading="lazy" decoding="async">

    <div class="text-center flex flex-col items-center relative z-10">
        <span class="font-label text-label-md text-on-surface-dark tracking-wide">DEWAN PIMPINAN CABANG</span>
        <span class="font-label text-label-md text-on-surface-dark tracking-wide">GERAKAN MAHASISWA NASIONAL INDONESIA</span>
        <span class="font-label text-label-md text-on-surface-dark tracking-wide">SUKABUMI RAYA</span>
    </div>

    <ol class="list-decimal list-inside flex flex-col gap-gutter-xs font-body text-body-sm text-on-surface-dark relative z-10">
        <li>Kartu ini merupakan identitas resmi keanggotaan DPC GMNI Sukabumi Raya dan berlaku selama pemegangnya terdaftar aktif dalam basis data organisasi.</li>
        <li>Pemegang kartu wajib menjunjung tinggi Pancasila, Marhaenisme, AD/ART, serta Peraturan Organisasi GMNI.</li>
        <li>Dilarang memindahtangankan atau menyalahgunakan kartu untuk kepentingan yang bertentangan dengan organisasi.</li>
        <li>Jika menemukan kartu ini, mohon diserahkan kembali kepada pemiliknya atau ke Sekretariat DPC GMNI Sukabumi Raya.</li>
    </ol>

    <div class="flex flex-col gap-gutter-xs relative z-10 break-words">
        <p class="font-label text-label-sm text-on-surface-dark">{{ $alamat }}</p>
        <a href="mailto:{{ $email }}" class="font-label text-label-sm text-on-surface-dark underline underline-offset-2 hover:no-underline transition-colors duration-state-change">{{ $email }}</a>
    </div>
</div>
