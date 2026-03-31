<?php

namespace App\Filament\Widgets;

use App\Models\BusinessResult;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BusinessOverview extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $totalSavings = \App\Models\Saving::sum('amount');
        $totalCirculating = BusinessResult::sum('circulating_funds');
        $totalCapital = $totalSavings - $totalCirculating;
        
        $totalProfit = BusinessResult::sum('profit');
        
        $chart = fn($val) => [(float)($val * 0.1), (float)($val * 0.3), (float)($val * 0.5), (float)($val * 0.8), (float)$val];

        return [
            Stat::make('Modal Koperasi', 'Rp ' . number_format($totalCapital, 0, ',', '.'))
                ->description('Total Keseluruhan Modal')
                ->chart($chart($totalCapital))
                ->color('success')
                ->icon('heroicon-o-building-library'),
            Stat::make('Keuntungan', 'Rp ' . number_format($totalProfit, 0, ',', '.'))
                ->description('Total Keseluruhan Keuntungan')
                ->chart($chart($totalProfit))
                ->color('primary')
                ->icon('heroicon-o-arrow-trending-up'),
            Stat::make('Dana Beredar', 'Rp ' . number_format($totalCirculating, 0, ',', '.'))
                ->description('Dana Sedang Beredar')
                ->chart($chart($totalCirculating))
                ->color('warning')
                ->icon('heroicon-o-banknotes'),
        ];
    }
}
