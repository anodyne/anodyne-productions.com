<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExternalContentResource\Pages\CreateExternalContent;
use App\Filament\Resources\ExternalContentResource\Pages\EditExternalContent;
use App\Filament\Resources\ExternalContentResource\Pages\ListExternalContents;
use App\Filament\Resources\ExternalContentResource\Pages\ViewExternalContent;
use App\Models\ExternalContent;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ExternalContentResource extends Resource
{
    protected static ?string $model = ExternalContent::class;

    protected static ?string $modelLabel = 'External Content';

    protected static ?string $pluralModelLabel = 'External Content';

    protected static ?string $navigationLabel = 'External Content';

    protected static string|\BackedEnum|null $navigationIcon = 'flex-sharing-data';

    protected static string|\UnitEnum|null $navigationGroup = 'Nova';

    protected static ?int $navigationSort = 60;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->required(),
                        TextInput::make('key')->required(),
                        Textarea::make('value')->columnSpanFull(),
                        Toggle::make('active')->default(false),
                    ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(3)->schema([
                Grid::make(1)
                    ->schema([
                        Section::make()
                            ->columns(2)
                            ->schema([
                                TextEntry::make('name'),
                                TextEntry::make('key')->copyable(),
                                TextEntry::make('value')->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpan(2),
                Grid::make(1)
                    ->schema([
                        Section::make('Active')
                            ->icon('flex-check-square')
                            ->iconColor('success')
                            ->schema([
                                TextEntry::make('active')
                                    ->hiddenLabel()
                                    ->state('This piece of external content is active and will be synced with any Nova 3 game.'),
                            ])
                            ->visible(fn (ExternalContent $record): bool => $record->active),
                        Section::make('Inactive')
                            ->icon('flex-delete-square')
                            ->iconColor('danger')
                            ->schema([
                                TextEntry::make('active')
                                    ->hiddenLabel()
                                    ->state('This piece of external content is inactive and will not be synced with any Nova 3 game.'),
                            ])
                            ->hidden(fn (ExternalContent $record): bool => $record->active),
                    ])
                    ->columnSpan(1),
            ]),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->description(fn (ExternalContent $record): string => $record->key)
                    ->searchable(),
                TextColumn::make('value'),
                ToggleColumn::make('active')->visible(Auth::user()->isAdmin),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->emptyStateHeading('No external content found')
            ->emptyStateDescription('Create external content that will sync with Nova 3 games.')
            ->emptyStateIcon('uxl-package-fly');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExternalContents::route('/'),
            'create' => CreateExternalContent::route('/create'),
            'view' => ViewExternalContent::route('/{record}'),
            'edit' => EditExternalContent::route('/{record}/edit'),
        ];
    }
}
