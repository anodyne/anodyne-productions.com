<?php

namespace App\Filament\Resources\AddonResource\RelationManagers;

use App\Models\Review;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ReviewsRelationManager extends RelationManager
{
    protected static string $relationship = 'reviews';

    protected static ?string $modelLabel = 'review';

    public function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('user_id')
                ->label('')
                ->size(TextSize::Large)
                ->weight(FontWeight::SemiBold)
                ->formatStateUsing(fn (Review $record): ?string => $record->user->name),
            ViewEntry::make('rating')
                ->view('filament.infolists.entries.rating')
                ->label('Rating'),
            TextEntry::make('content')
                ->label('')
                ->size(TextSize::Large),
        ])->columns(1);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name'),
                ViewColumn::make('rating')->view('filament.components.rating'),
            ])
            ->recordActions([
                ViewAction::make()->iconButton(),
                DeleteAction::make()->iconButton(),
            ])
            ->emptyStateHeading('No reviews found')
            ->emptyStateDescription(null)
            ->emptyStateIcon('uxl-rating-click');
    }

    public static function getBadge(Model $ownerRecord, string $pageClass): ?string
    {
        $count = $ownerRecord->reviews()->count();

        return $count > 0 ? $count : null;
    }
}
