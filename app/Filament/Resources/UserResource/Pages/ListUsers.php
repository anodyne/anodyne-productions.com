<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getTableEmptyStateActions(): array
    {
        return [
            Action::make('create')
                ->label('New user')
                ->url(UserResource::getUrl('create'))
                ->button()
                ->size('md'),
        ];
    }

    protected function getTableEmptyStateHeading(): ?string
    {
        return 'No users found';
    }

    protected function getTableEmptyStateDescription(): ?string
    {
        return 'Add a user to give them access to the site.';
    }

    protected function getTableEmptyStateIcon(): ?string
    {
        return 'uxl-international-network';
    }
}
