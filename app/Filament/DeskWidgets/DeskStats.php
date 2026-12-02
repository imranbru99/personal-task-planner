<?php

namespace App\Filament\DeskWidgets;

use App\Models\PlannedTask;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Plan', (string) PlannedTask::query()->count())
                ->description('Weekleaf records')
                ->color('primary'),
        ];
    }
}
