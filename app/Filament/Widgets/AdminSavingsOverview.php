<?php

namespace App\Filament\Widgets;

use App\Models\Saving;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminSavingsOverview extends BaseWidget
{
    protected static ?int $sort = 3;

    protected function getStats(): array
    {
        $wajib = Saving::where('type', 'wajib')->sum('amount');
        $sukarela = Saving::where('type', 'sukarela')->sum('amount');
        $total = $wajib + $sukarela;

        $chart = fn($val) => [(float)($val * 0.1), (float)($val * 0.3), (float)($val * 0.5), (float)($val * 0.8), (float)$val];

        return [
            Stat::make('Total Simpanan Wajib (Koperasi)', 'Rp ' . number_format($wajib, 0, ',', '.'))
                ->description('Keseluruhan Anggota')
                ->chart($chart($wajib))
                ->color('warning'),
            Stat::make('Total Simpanan Sukarela (Koperasi)', 'Rp ' . number_format($sukarela, 0, ',', '.'))
                ->description('Keseluruhan Anggota')
                ->chart($chart($sukarela))
                ->color('success'),
            Stat::make('Total Simpanan (Wajib + Sukarela)', 'Rp ' . number_format($total, 0, ',', '.'))
                ->description('Gabungan Seluruh Simpanan')
                ->chart($chart($total))
                ->color('primary'),
        ];
    }

    public static function canView(): bool
    {
        return auth()->user()->is_admin;
    }
}
