<?php

namespace App\Filament\DeskWidgets;

use App\Models\MultiCurrencyRetailRecord;
use App\Models\MultiCurrencyRetailParty;
use App\Models\MultiCurrencyRetailCash;
use App\Models\MultiCurrencyRetailCrew;
use App\Models\MultiCurrencyRetailSupply;
use App\Models\MultiCurrencyRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Multi Currency Retail', (string) MultiCurrencyRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Multi Currency Retail', (string) MultiCurrencyRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Stoneworks', (string) MultiCurrencyRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Paris', (string) MultiCurrencyRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Multi Currency Retail', (string) MultiCurrencyRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Stoneworks', (string) MultiCurrencyRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
