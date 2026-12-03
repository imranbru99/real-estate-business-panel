<?php

namespace App\Filament\DeskWidgets;

use App\Models\RealEstateBusinessPanelRecord;
use App\Models\RealEstateBusinessPanelParty;
use App\Models\RealEstateBusinessPanelCash;
use App\Models\RealEstateBusinessPanelCrew;
use App\Models\RealEstateBusinessPanelSupply;
use App\Models\RealEstateBusinessPanelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Real Estate Business Panel', (string) RealEstateBusinessPanelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Real Estate Business Panel', (string) RealEstateBusinessPanelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live party rows')->color('primary'),            Stat::make('Money · Yarrowtable', (string) RealEstateBusinessPanelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Busan', (string) RealEstateBusinessPanelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Real Estate Business Panel', (string) RealEstateBusinessPanelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Yarrowtable', (string) RealEstateBusinessPanelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live diary rows')->color('primary'),
        ];
    }
}
