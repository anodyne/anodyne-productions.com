<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SponsorResource\Pages\CreateSponsor;
use App\Filament\Resources\SponsorResource\Pages\EditSponsor;
use App\Filament\Resources\SponsorResource\Pages\ListSponsors;
use App\Filament\Resources\SponsorResource\Pages\ViewSponsor;
use App\Models\Sponsor;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;

class SponsorResource extends Resource
{
    protected static ?string $model = Sponsor::class;

    protected static string|\BackedEnum|null $navigationIcon = 'flex-cash-bag-share';

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    protected static ?int $navigationSort = 110;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name'),
                TextInput::make('display_name'),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->label('User')
                    ->placeholder('Select a user'),
                Select::make('tier_id')
                    ->relationship('tier', 'name')
                    ->label('Sponsorship tier')
                    ->reactive(),
                Toggle::make('active')->columnSpan(2),
                Fieldset::make('Gold / Platinum Perks')
                    ->schema([
                        TextInput::make('link'),
                        SpatieMediaLibraryFileUpload::make('logo')->collection('logo'),
                    ])
                    ->hidden(fn (Get $get) => ! in_array($get('sponsor_tier_id'), ['6330679', '6330702'])),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->groups([
                'tier.name',
            ])
            ->defaultGroup('tier.name')
            ->columns([
                TextColumn::make('name')
                    ->getStateUsing(fn (Model $record) => $record->formattedName)
                    ->description(fn (Model $record) => $record->email)
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where(
                            fn ($q) => $q
                                ->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                        );
                    })
                    ->icon(fn (Model $record) => $record->requiresAttention ? 'flex-alert-diamond' : '')
                    ->iconPosition('after')
                    ->color(fn (Model $record) => $record->requiresAttention ? 'danger' : ''),
                TextColumn::make('tier.name'),
                IconColumn::make('active')
                    ->boolean()
                    ->trueIcon('flex-check-square')
                    ->falseIcon('flex-delete-square'),
            ])
            ->filters([
                TernaryFilter::make('active')->default(),
                SelectFilter::make('tier')
                    ->relationship('tier', 'name')
                    ->multiple()
                    ->label('Sponsorship tier'),
                Filter::make('requires_attention')
                    ->toggle()
                    ->query(fn (Builder $query) => $query->attentionRequired()),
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
                    ->color('gray'),
            ])
            ->toolbarActions([]);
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
            'index' => ListSponsors::route('/'),
            'create' => CreateSponsor::route('/create'),
            'view' => ViewSponsor::route('/{record}'),
            'edit' => EditSponsor::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::premiumTier()->whereNull('link')->count();

        return $count > 0 ? Number::format($count) : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }
}
