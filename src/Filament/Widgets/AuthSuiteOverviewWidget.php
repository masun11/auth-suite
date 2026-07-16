<?php

namespace Bytecrunch\AuthSuite\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;

class AuthSuiteOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $userModel = config('auth-suite.user_model', \App\Models\User::class);

        return [
            Stat::make('Users', $userModel::query()->count()),
            Stat::make('Roles', Role::query()->count()),
            Stat::make('Activity (last 24h)', Activity::query()
                ->where('created_at', '>=', now()->subDay())
                ->count()),
        ];
    }
}
