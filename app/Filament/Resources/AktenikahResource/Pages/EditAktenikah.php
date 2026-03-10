<?php

namespace App\Filament\Resources\AktenikahResource\Pages;

use App\Filament\Resources\AktenikahResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAktenikah extends EditRecord
{
    protected static string $resource = AktenikahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
