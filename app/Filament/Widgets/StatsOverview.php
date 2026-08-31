<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Responden', \App\Models\Respondent::count())
                ->description('Total anak yang berpartisipasi')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
        ];
    }
}
