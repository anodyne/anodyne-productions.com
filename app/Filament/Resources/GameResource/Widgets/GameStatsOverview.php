<?php

namespace App\Filament\Resources\GameResource\Widgets;

use App\Models\Game;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class GameStatsOverview extends BaseWidget
{
    protected ?string $pollingInterval = null;

    protected function getCards(): array
    {
        return [
            Stat::make(
                'Total users',
                Number::format(Game::isIncluded()->sum('active_users'))
            ),

            Stat::make(
                'Total posts',
                Number::format(Game::isIncluded()->sum('total_posts'))
            ),

            Stat::make(
                'Total words',
                Number::format(Game::isIncluded()->sum('total_post_words'))
            ),
        ];
    }
}
