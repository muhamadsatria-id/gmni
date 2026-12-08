<?php

namespace App\Providers;

use App\Models\Agenda;
use App\Models\Anggota;
use App\Models\Berita;
use App\Models\Dpk;
use App\Models\Galeri;
use App\Models\Karya;
use App\Models\Kategori;
use App\Models\Maps;
use App\Models\Pengaturan;
use App\Models\RiwayatKaderisasi;
use App\Models\SosialMedia;
use App\Models\Struktural;
use App\Models\User;
use App\Policies\AgendaPolicy;
use App\Policies\AnggotaPolicy;
use App\Policies\BeritaPolicy;
use App\Policies\DpkPolicy;
use App\Policies\GaleriPolicy;
use App\Policies\KaryaPolicy;
use App\Policies\KategoriPolicy;
use App\Policies\MapsPolicy;
use App\Policies\PengaturanPolicy;
use App\Policies\RiwayatKaderisasiPolicy;
use App\Policies\SosialMediaPolicy;
use App\Policies\StrukturalPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Agenda::class, AgendaPolicy::class);
        Gate::policy(Anggota::class, AnggotaPolicy::class);
        Gate::policy(Berita::class, BeritaPolicy::class);
        Gate::policy(Dpk::class, DpkPolicy::class);
        Gate::policy(Galeri::class, GaleriPolicy::class);
        Gate::policy(Karya::class, KaryaPolicy::class);
        Gate::policy(Kategori::class, KategoriPolicy::class);
        Gate::policy(Maps::class, MapsPolicy::class);
        Gate::policy(Pengaturan::class, PengaturanPolicy::class);
        Gate::policy(RiwayatKaderisasi::class, RiwayatKaderisasiPolicy::class);
        Gate::policy(SosialMedia::class, SosialMediaPolicy::class);
        Gate::policy(Struktural::class, StrukturalPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}
