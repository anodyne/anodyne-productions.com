<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SponsorshipTierResource\RelationManagers\SponsorsRelationManager;
use App\Filament\Resources\SponsorTierResource\Pages\CreateSponsorTier;
use App\Filament\Resources\SponsorTierResource\Pages\EditSponsorTier;
use App\Filament\Resources\SponsorTierResource\Pages\ListSponsorTiers;
use App\Filament\Resources\SponsorTierResource\Pages\ViewSponsorTier;
use App\Models\SponsorTier;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;

class SponsorTierResource extends Resource
{
    protected static ?string $model = SponsorTier::class;

    protected static ?string $modelLabel = 'Sponsorship Tiers';

    protected static string|\BackedEnum|null $navigationIcon = 'flex-bill-dollar';

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    protected static ?int $navigationSort = 100;

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->schema([
                TextEntry::make('name'),
                TextEntry::make('external_id')->label('Patreon ID'),
                TextEntry::make('description')->html(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->size('lg')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('sponsors_count')
                    ->counts('sponsors')
                    ->label('# of sponsors'),
            ])
            ->recordActions([
                ViewAction::make()
                    ->icon('flex-eye')
                    ->size('md')
                    ->iconButton()
                    ->color('gray'),
            ])
            ->headerActions([
                Action::make('refreshTiers')
                    ->label('Refresh sponsorship tiers')
                    ->color('gray')
                    ->action(function () {
                        Artisan::call('anodyne:fetch-sponsorship-tiers');

                        Notification::make()->success()->title('Sponsorship tiers refreshed');
                    })
                    ->visible(Auth::user()->is_admin),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            SponsorsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSponsorTiers::route('/'),
            'create' => CreateSponsorTier::route('/create'),
            'view' => ViewSponsorTier::route('/{record}'),
            'edit' => EditSponsorTier::route('/{record}/edit'),
        ];
    }
}
