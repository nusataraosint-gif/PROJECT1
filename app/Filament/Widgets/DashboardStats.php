<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

use App\Models\KartuKeluarga;
use App\Models\Aktelahir;

class DashboardStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [


            Stat::make('Total', KartuKeluarga::count())
                ->description('Berhasil Diperbaiki')
                ->descriptionIcon('heroicon-m-home')
                ->color('success'),

            Stat::make('Total', Aktelahir::count())
                ->description('Berhasil Diperbaiki')
                ->descriptionIcon('heroicon-m-home')
                ->color('Success'),

            Stat::make('Total', Aktelahir::whereDate('updated_at', today())->count())
                ->description('Proses Pebaikan')
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color('warning'),

        ];
    }
}
