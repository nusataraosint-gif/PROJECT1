<?php

namespace App\Filament\Resources\AkteceraiResource\Pages;

use App\Filament\Resources\AkteceraiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAktecerais extends ListRecords
{
    protected static string $resource = AkteceraiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
