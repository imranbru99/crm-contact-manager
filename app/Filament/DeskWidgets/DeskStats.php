<?php

namespace App\Filament\DeskWidgets;

use App\Models\CrmContact;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Contacts', (string) CrmContact::query()->count())
                ->description('Rolodex records')
                ->color('primary'),
        ];
    }
}
