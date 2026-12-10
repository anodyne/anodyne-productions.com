<?php

namespace App\Filament\Resources\SponsorResource\Pages;

use App\Filament\Resources\SponsorResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSponsors extends ListRecords
{
    protected static string $resource = SponsorResource::class;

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
                ->label('New sponsor')
                ->url(SponsorResource::getUrl('create'))
                ->button()
                ->size('md'),
        ];
    }

    protected function getTableEmptyStateHeading(): ?string
    {
        return 'No sponsors found';
    }

    protected function getTableEmptyStateDescription(): ?string
    {
        return 'Add a sponsor to share it on the website.';
    }

    protected function getTableEmptyStateIcon(): ?string
    {
        return 'uxl-contract-deal';
    }
}
