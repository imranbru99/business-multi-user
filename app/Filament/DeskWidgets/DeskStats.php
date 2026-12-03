<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessMultiUserRecord;
use App\Models\BusinessMultiUserParty;
use App\Models\BusinessMultiUserCash;
use App\Models\BusinessMultiUserCrew;
use App\Models\BusinessMultiUserSupply;
use App\Models\BusinessMultiUserDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business Multi User', (string) BusinessMultiUserRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business Multi User', (string) BusinessMultiUserParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live party rows')->color('primary'),            Stat::make('Money · Quarrypoint', (string) BusinessMultiUserCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Warsaw', (string) BusinessMultiUserCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business Multi User', (string) BusinessMultiUserSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quarrypoint', (string) BusinessMultiUserDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live diary rows')->color('primary'),
        ];
    }
}
