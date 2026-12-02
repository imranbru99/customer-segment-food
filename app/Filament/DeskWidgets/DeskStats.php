<?php

namespace App\Filament\DeskWidgets;

use App\Models\CustomerSegmentFoodRecord;
use App\Models\CustomerSegmentFoodParty;
use App\Models\CustomerSegmentFoodCash;
use App\Models\CustomerSegmentFoodCrew;
use App\Models\CustomerSegmentFoodSupply;
use App\Models\CustomerSegmentFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Customer Segment Food', (string) CustomerSegmentFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Customer Segment Food', (string) CustomerSegmentFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live party rows')->color('primary'),            Stat::make('Money · Fabledesk', (string) CustomerSegmentFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Penang', (string) CustomerSegmentFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Customer Segment Food', (string) CustomerSegmentFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fabledesk', (string) CustomerSegmentFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live diary rows')->color('primary'),
        ];
    }
}
