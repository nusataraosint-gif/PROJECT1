<?php

namespace App\Filament\Widgets;

use Illuminate\Database\Eloquent\Builder;

use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Columns\TextColumn;

use App\Models\KartuKeluarga;

class LatestTasks extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected function getTableQuery(): Builder
    {
        return KartuKeluarga::query()->latest();
    }

    protected function getTableColumns(): array
    {
        return [

            TextColumn::make('nomor_kk')
                ->label('NIK')
                ->searchable()
                ->sortable(),

            TextColumn::make('nama_kepala_keluarga')
                ->label('NAMA')
                ->searchable(),

            TextColumn::make('kota_kabupaten')
                ->limit(30)
                ->label('KOTA/KABUPATEN'),

            TextColumn::make('provinsi')
                ->label('PROVINSI'),

            TextColumn::make('created_at')
                ->label('Tanggal Input')
                ->dateTime(),

        ];
    }
}