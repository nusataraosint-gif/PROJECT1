<?php

namespace App\Filament\Resources\AktekematianResource\Pages;

use App\Filament\Resources\AktekematianResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAktekematians extends ListRecords
{
    protected static string $resource = AktekematianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
