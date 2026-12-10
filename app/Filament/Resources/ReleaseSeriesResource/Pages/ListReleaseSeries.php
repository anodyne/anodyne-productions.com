<?php

namespace App\Filament\Resources\ReleaseSeriesResource\Pages;

use App\Filament\Resources\ReleaseSeriesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListReleaseSeries extends ListRecords
{
    protected static string $resource = ReleaseSeriesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getTableEmptyStateHeading(): ?string
    {
        return 'No release series found';
    }

    protected function getTableEmptyStateDescription(): ?string
    {
        return 'Add a release series to track releases and compatibility for add-ons.';
    }

    protected function getTableEmptyStateIcon(): ?string
    {
        return 'uxl-app-module';
    }

    protected function getTableReorderColumn(): ?string
    {
        return 'order_column';
    }
}
