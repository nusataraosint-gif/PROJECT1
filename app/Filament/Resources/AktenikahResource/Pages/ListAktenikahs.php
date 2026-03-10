<?php

namespace App\Filament\Resources\AktenikahResource\Pages;

use App\Filament\Resources\AktenikahResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAktenikahs extends ListRecords
{
    protected static string $resource = AktenikahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
