<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Cache;

use App\Models\KartuKeluarga;
use App\Models\Aktelahir;
use App\Models\Aktenikah;
use App\Models\Aktecerai;
use App\Models\Aktekematian;

class DashboardStats extends BaseWidget
{
    protected function getStats(): array
    {
        $totalKK = Cache::remember('stats_total_kk', 3600, function () {
            return KartuKeluarga::count();
        });

        $totalLahir = Cache::remember('stats_total_lahir', 3600, function () {
            return Aktelahir::count();
        });

        $totalNikah = Cache::remember('stats_total_nikah', 3600, function () {
            return Aktenikah::count();
        });

        $totalCerai = Cache::remember('stats_total_cerai', 3600, function () {
            return Aktecerai::count();
        });

        $totalKematian = Cache::remember('stats_total_kematian', 3600, function () {
            return Aktekematian::count();
        });

        $updatedToday = Cache::remember('stats_updated_today', 300, function () {
            return Aktelahir::whereDate('updated_at', today())->count();
        });

        return [
            Stat::make('Total KK', $totalKK)
                ->description('Kartu Keluarga')
                ->descriptionIcon('heroicon-m-identification')
                ->color('success'),

            Stat::make('Total Lahir', $totalLahir)
                ->description('Akte Kelahiran')
                ->descriptionIcon('heroicon-m-bolt')
                ->color('primary'),

            Stat::make('Total Nikah', $totalNikah)
                ->description('Akte Nikah')
                ->descriptionIcon('heroicon-m-heart')
                ->color('warning'),

            Stat::make('Total Cerai', $totalCerai)
                ->description('Akte Cerai')
                ->descriptionIcon('heroicon-m-document')
                ->color('danger'),

            Stat::make('Total Kematian', $totalKematian)
                ->description('Akte Kematian')
                ->descriptionIcon('heroicon-m-flag')
                ->color('gray'),

            Stat::make('Update Hari Ini', $updatedToday)
                ->description('Dokumen Diperbarui')
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color('info'),
        ];
    }
}
