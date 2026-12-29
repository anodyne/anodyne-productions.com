<?php

namespace App\Filament\Pages;

use App\Enums\AddonType;
use App\Enums\CompatibilityStatus;
use App\Models\Compatibility;
use Filament\Actions\Action;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Components\Group;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Number;

class IncompatibilityReport extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|\UnitEnum|null $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Incompatibility Report';

    protected static string|\BackedEnum|null $navigationIcon = 'flex-delete-square';

    protected static ?int $navigationSort = 3;

    protected ?string $heading = 'Incompatibility Report';

    protected ?string $subheading = 'This report provides an overview of the published add-on versions that the community has reported as incompatible with a Nova release series.';

    protected string $view = 'filament.pages.incompatibility-report';

    public function mount(): void
    {
        abort_unless(auth()->user()->isStaff || auth()->user()->isAdmin, 404);
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('addon.name')
                ->label('Add-on')
                ->size('lg')
                ->weight('bold')
                ->searchable(),
            TextColumn::make('version.version')->label('Version'),
            TextColumn::make('releaseSeries.name')->label('Nova version'),
            TextColumn::make('addon.type')
                ->badge()
                ->label('Type'),
            TextColumn::make('user.name')->label('Reported by'),
            TextColumn::make('updated_at')->date()->label('Date'),
        ];
    }

    protected function getTableFilters(): array
    {
        return [
            SelectFilter::make('release_series')
                ->relationship('releaseSeries', 'name')
                ->label('Nova version'),
            SelectFilter::make('type')
                ->options(AddonType::class)
                ->query(fn (Builder $query, array $data): Builder => $query->when(
                    $data['value'] ?? null,
                    fn (Builder $query, string $type): Builder => $query->whereRelation('addon', 'type', $type),
                ))
                ->label('Type'),
        ];
    }

    protected function getTableQuery(): Builder
    {
        return Compatibility::query()
            ->with('addon', 'releaseSeries')
            ->withWhereHas('version', fn ($query) => $query->published())
            ->where('status', CompatibilityStatus::Incompatible)
            ->latest();
    }

    protected function getTableActions(): array
    {
        return [
            Action::make('viewReport')
                ->modalHeading('View compatibility report')
                ->schema([
                    Group::make([
                        TextInput::make('addon_id')
                            ->formatStateUsing(fn (Model $record) => $record->addon->name)
                            ->label('Add-on')
                            ->columnSpan(1)
                            ->disabled(),
                        TextInput::make('version_id')
                            ->formatStateUsing(fn (Model $record) => $record->version->version)
                            ->label('Add-on version')
                            ->columnSpan(1)
                            ->disabled(),
                        TextInput::make('user_id')
                            ->formatStateUsing(fn (Model $record) => $record->user->name)
                            ->label('Reported by')
                            ->columnSpan(1)
                            ->disabled(),
                        TextInput::make('release_series_id')
                            ->formatStateUsing(fn (Model $record) => $record->releaseSeries->name)
                            ->label('Nova version')
                            ->columnSpan(1)
                            ->disabled(),
                        MarkdownEditor::make('notes')
                            ->label('Notes')
                            ->columnSpanFull()
                            ->disabled(),
                    ])->columns(2),
                ])
                ->action(fn () => null),
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->isStaff || auth()->user()->isAdmin;
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Compatibility::query()
            ->with('addon', 'releaseSeries')
            ->withWhereHas('version', fn ($query) => $query->published())
            ->where('status', CompatibilityStatus::Incompatible)
            ->count();

        return $count > 0 ? Number::format($count) : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'danger';
    }

    protected function getTableEmptyStateHeading(): ?string
    {
        return 'No incompatibility reports found';
    }

    protected function getTableEmptyStateIcon(): ?string
    {
        return 'uxl-like-sparkling';
    }
}
