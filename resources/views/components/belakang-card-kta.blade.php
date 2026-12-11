@props([
    'pengaturan' => null,
])

@php
    $logoUrl = $pengaturan?->getFirstMediaUrl('logo') ?: asset('images/gmni-crest.jpg');
    $alamat = $pengaturan?->alamat_footer
        ?: 'Wisma Perjuangan Sukabumi, Jl. Veteran No. 19, Kota Sukabumi, Jawa Barat';
    $email = $pengaturan?->email_kontak ?: 'kontak@dpcgmnisukabumi.or.id';
    $ktaBackImage = asset('assets/images/kta-belakang.png');
@endphp

<div class="relative w-full aspect-[1.6/1] rounded-2xl overflow-hidden bg-surface-dark border border-outline-dark shadow-xl select-none">
    <img
        src="{{ $ktaBackImage }}"
        alt="Kartu Tanda Anggota Tampak Belakang"
        class="w-full h-full object-cover"
        loading="lazy"
        decoding="async"
    >
</div>