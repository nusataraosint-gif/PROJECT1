<?php

namespace App\Filament\Resources\AktelahirResource\Pages;

use App\Filament\Resources\AktelahirResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAktelahirs extends ListRecords
{
    protected static string $resource = AktelahirResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
