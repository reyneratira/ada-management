<?php

namespace App\Filament\Widgets;

use App\Models\Absensi;
use App\Models\Cabang;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $userId = auth()->id();
        if ($userId) {
            \Illuminate\Support\Facades\DB::statement("SELECT set_config('app.current_user_id', ?, false)", [$userId]);
        }

        return [
            Stat::make('Total Karyawan', User::where('role', 'karyawan')->count())
                ->description('Karyawan aktif')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            Stat::make('Total Cabang', Cabang::count())
                ->description('Tersebar di berbagai region')
                ->descriptionIcon('heroicon-m-building-storefront')
                ->color('info'),

            Stat::make('Hadir Hari Ini', Absensi::whereDate('created_at', now())->count())
                ->description('Realtime check-in')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}
