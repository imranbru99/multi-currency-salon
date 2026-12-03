<?php

namespace App\Filament\DeskWidgets;

use App\Models\MultiCurrencySalonRecord;
use App\Models\MultiCurrencySalonParty;
use App\Models\MultiCurrencySalonCash;
use App\Models\MultiCurrencySalonCrew;
use App\Models\MultiCurrencySalonSupply;
use App\Models\MultiCurrencySalonDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Multi Currency Salon', (string) MultiCurrencySalonRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Multi Currency Salon', (string) MultiCurrencySalonParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live party rows')->color('primary'),            Stat::make('Money · Oakloft', (string) MultiCurrencySalonCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lagos', (string) MultiCurrencySalonCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Multi Currency Salon', (string) MultiCurrencySalonSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Oakloft', (string) MultiCurrencySalonDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live diary rows')->color('primary'),
        ];
    }
}
