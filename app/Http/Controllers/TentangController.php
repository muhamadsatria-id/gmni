<?php

namespace App\Http\Controllers;

use App\Models\Dpk;
use App\Models\Pengaturan;
use App\Models\SosialMedia;
use App\Models\Struktural;
use Illuminate\View\View;

class TentangController extends Controller
{
    public function __invoke(): View
    {
        $pengaturan = Pengaturan::query()->first();
        $sosialMedia = SosialMedia::query()->active()->orderBy('urutan')->get();
        $dpkList = Dpk::query()->active()->orderBy('nama')->get();
        $struktural = Struktural::query()
            ->with(['anggota', 'dpk'])
            ->orderBy('urutan')
            ->orderBy('jabatan')
            ->get();

        $metaTitle = 'Tentang Kami - ' . ($pengaturan?->nama_situs ?? 'DPC GMNI Sukabumi Raya');
        $metaDescription = 'Profil, sejarah, nilai, dan struktur DPC GMNI Sukabumi Raya.';
        $metaCanonical = route('tentang.index');
        $metaImage = asset('images/gmni-crest.jpg');
        $metaType = 'website';

        return view('pages.tentang', compact(
            'pengaturan',
            'sosialMedia',
            'dpkList',
            'struktural',
            'metaTitle',
            'metaDescription',
            'metaCanonical',
            'metaImage',
            'metaType',
        ));
    }
}
