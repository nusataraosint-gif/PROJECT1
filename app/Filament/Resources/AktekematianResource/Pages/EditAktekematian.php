<?php

namespace App\Filament\Resources\AktekematianResource\Pages;

use App\Filament\Resources\AktekematianResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAktekematian extends EditRecord
{
    protected static string $resource = AktekematianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
