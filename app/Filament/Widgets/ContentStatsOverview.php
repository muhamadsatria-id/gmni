<?php

namespace App\Filament\Widgets;

use App\Models\Agenda;
use App\Models\Anggota;
use App\Models\Berita;
use App\Models\Dpk;
use App\Models\Galeri;
use App\Models\Karya;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContentStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Berita', Berita::query()->count())
                ->description('Total berita')
                ->icon('heroicon-o-newspaper'),
            Stat::make('Karya Ilmiah', Karya::query()->count())
                ->description('Total karya ilmiah')
                ->icon('heroicon-o-book-open'),
            Stat::make('Agenda', Agenda::query()->count())
                ->description('Total agenda')
                ->icon('heroicon-o-calendar-days'),
            Stat::make('Galeri', Galeri::query()->count())
                ->description('Total galeri')
                ->icon('heroicon-o-photo'),
            Stat::make('Anggota', Anggota::query()->count())
                ->description('Total anggota')
                ->icon('heroicon-o-users'),
            Stat::make('DPK', Dpk::query()->count())
                ->description('Total DPK')
                ->icon('heroicon-o-building-office-2'),
        ];
    }
}
