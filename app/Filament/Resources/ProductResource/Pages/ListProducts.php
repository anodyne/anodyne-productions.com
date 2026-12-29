<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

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
                ->label('New product')
                ->url(ProductResource::getUrl('create'))
                ->button()
                ->size('md'),
        ];
    }

    protected function getTableEmptyStateHeading(): ?string
    {
        return 'No products found';
    }

    protected function getTableEmptyStateDescription(): ?string
    {
        return 'Create a product for users to interact with.';
    }

    protected function getTableEmptyStateIcon(): ?string
    {
        return 'uxl-app-launch';
    }
}
