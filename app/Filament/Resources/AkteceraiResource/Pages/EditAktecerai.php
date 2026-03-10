<?php

namespace App\Filament\Resources\AkteceraiResource\Pages;

use App\Filament\Resources\AkteceraiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAktecerai extends EditRecord
{
    protected static string $resource = AkteceraiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
