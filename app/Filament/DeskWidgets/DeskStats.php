<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProjectStencil;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Templates', (string) ProjectStencil::query()->count())
                ->description('Projectstencil records')
                ->color('primary'),
        ];
    }
}
