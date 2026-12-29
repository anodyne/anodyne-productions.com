<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReleaseSeriesResource\Pages\CreateReleaseSeries;
use App\Filament\Resources\ReleaseSeriesResource\Pages\EditReleaseSeries;
use App\Filament\Resources\ReleaseSeriesResource\Pages\ListReleaseSeries;
use App\Filament\Resources\ReleaseSeriesResource\Pages\ViewReleaseSeries;
use App\Filament\Resources\ReleaseSeriesResource\RelationManagers\ReleasesRelationManager;
use App\Models\ReleaseSeries;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ReleaseSeriesResource extends Resource
{
    protected static ?string $model = ReleaseSeries::class;

    protected static string|\BackedEnum|null $navigationIcon = 'flex-layers';

    protected static bool $isGloballySearchable = false;

    protected static string|\UnitEnum|null $navigationGroup = 'Nova';

    protected static ?int $navigationSort = 40;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->columnSpanFull(),
                Toggle::make('include_in_compatibility'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->ordered())
            ->reorderable('order_column')
            ->columns([
                TextColumn::make('name')
                    ->size('lg')
                    ->weight('bold')
                    ->alignLeft()
                    ->searchable(),
                TextColumn::make('releases_count')
                    ->counts('releases')
                    ->alignLeft()
                    ->label('# of releases'),
                ToggleColumn::make('include_in_compatibility'),
            ])
            ->recordActions([
                ViewAction::make()
                    ->icon('flex-eye')
                    ->size('md')
                    ->iconButton()
                    ->color('gray'),
                EditAction::make()
                    ->icon('flex-edit-circle')
                    ->size('md')
                    ->iconButton()
                    ->color('gray')
                    ->successNotificationTitle('Release series updated'),
                DeleteAction::make()
                    ->icon('flex-delete-bin')
                    ->size('md')
                    ->iconButton()
                    ->successNotificationTitle('Release series deleted'),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ReleasesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReleaseSeries::route('/'),
            'create' => CreateReleaseSeries::route('/create'),
            'view' => ViewReleaseSeries::route('/{record}'),
            'edit' => EditReleaseSeries::route('/{record}/edit'),
        ];
    }
}
