<?php

namespace App\Filament\Resources\ExternalContentResource\Pages;

use App\Filament\Resources\ExternalContentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditExternalContent extends EditRecord
{
    protected static string $resource = ExternalContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
