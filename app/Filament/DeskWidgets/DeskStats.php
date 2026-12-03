<?php

namespace App\Filament\DeskWidgets;

use App\Models\ConstructionProjectManagerRecord;
use App\Models\ConstructionProjectManagerParty;
use App\Models\ConstructionProjectManagerCash;
use App\Models\ConstructionProjectManagerCrew;
use App\Models\ConstructionProjectManagerSupply;
use App\Models\ConstructionProjectManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Construction Project Manager', (string) ConstructionProjectManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Construction Project Manager', (string) ConstructionProjectManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live party rows')->color('primary'),            Stat::make('Money · Oakforge', (string) ConstructionProjectManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Shanghai', (string) ConstructionProjectManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Construction Project Manager', (string) ConstructionProjectManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Oakforge', (string) ConstructionProjectManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CNY') . ' · live diary rows')->color('primary'),
        ];
    }
}
