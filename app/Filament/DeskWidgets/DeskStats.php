<?php

namespace App\Filament\DeskWidgets;

use App\Models\ExamPlan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Exams', (string) ExamPlan::query()->count())
                ->description('Examdate records')
                ->color('primary'),
        ];
    }
}
