<?php

namespace App\Providers;

use App\Components\Markdown;
use App\Models\Addon;
use App\Models\Game;
use App\Models\Question;
use App\Models\Sponsor;
use App\Models\Version;
use App\View\Components\Button;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\DetachAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Support\Facades\FilamentIcon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Spatie\PrefixedIds\PrefixedIds;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::component('button', Button::class);
        Blade::component('buk-markdown', Markdown::class);

        Relation::morphMap([
            'addon' => Addon::class,
            'question' => Question::class,
            'sponsor' => Sponsor::class,
            'version' => Version::class,
        ]);

        $this->setupFactories();
        $this->setupMacros();
        $this->setupFilament();

        PrefixedIds::registerModels([
            'add_' => Addon::class,
            'game_' => Game::class,
        ]);
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->callAfterResolving('markdown.environment', function ($environment) {
            $environment->mergeConfig(['heading_permalink' => [
                'html_class' => '',
                'id_prefix' => '',
                'fragment_prefix' => '',
                'symbol' => '',
                'min_heading_level' => 2,
                'max_heading_level' => 3,
            ]]);
        });
    }

    protected function setupFactories()
    {
        Factory::guessFactoryNamesUsing(function (string $modelName) {
            $namespace = 'Database\\Factories\\';

            $modelName = Str::afterLast($modelName, '\\');

            return $namespace.$modelName.'Factory';
        });
    }

    protected function setupMacros()
    {
        Builder::macro('search', function ($field, $string) {
            return $string ? $this->where($field, 'like', "%{$string}%") : $this;
        });
    }

    protected function setupFilament(): void
    {
        Table::configureUsing(fn (Table $table) => $table
            ->deferFilters(false)
            ->modifyUngroupedRecordActionsUsing(fn (Action $action) => $action->iconButton()));
        Grid::configureUsing(fn (Grid $grid) => $grid->columnSpanFull());
        Section::configureUsing(fn (Section $section) => $section->columnSpanFull());
        FileUpload::configureUsing(fn (FileUpload $upload) => $upload->visibility('public'));

        FilamentIcon::register([
            'forms::components.repeater.actions.delete' => 'flex-delete-bin',

            'panels::global-search.field' => 'flex-search',
            'panels::pages.dashboard.navigation-item' => 'flex-home',
            'panels::theme-switcher.light-button' => 'flex-weather-sun',
            'panels::theme-switcher.dark-button' => 'flex-weather-moon',
            'panels::theme-switcher.system-button' => 'flex-computer',
            'panels::user-menu.profile-item' => 'flex-user-square',
            'panels::user-menu.logout-button' => 'flex-logout',

            'tables::actions.filter' => 'flex-filter',
            'tables::actions.toggle-columns' => 'flex-columns',
            'tables::search-field' => 'flex-search',
        ]);

        DeleteAction::configureUsing(function (DeleteAction $action) {
            $action
                ->icon('flex-delete-bin')
                ->size('md');
        }, isImportant: true);

        DetachAction::configureUsing(function (DetachAction $action) {
            $action
                ->icon('flex-delete-bin')
                ->size('md');
        }, isImportant: true);

        EditAction::configureUsing(function (EditAction $action) {
            $action
                ->icon('flex-edit-circle')
                ->size('md')
                ->color('gray');
        }, isImportant: true);

        ForceDeleteAction::configureUsing(function (ForceDeleteAction $action) {
            $action
                ->icon('flex-delete-bin')
                ->size('md');
        }, isImportant: true);

        RestoreAction::configureUsing(function (RestoreAction $action) {
            $action
                ->icon('flex-delete-bin-restore')
                ->size('md');
        }, isImportant: true);

        ViewAction::configureUsing(function (ViewAction $action) {
            $action
                ->icon('flex-eye')
                ->size('md')
                ->color('gray');
        }, isImportant: true);
    }
}
