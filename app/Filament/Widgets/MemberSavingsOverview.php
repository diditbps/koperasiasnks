<?php

namespace App\Filament\Widgets;

use App\Models\Saving;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class MemberSavingsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $userId = Auth::id();

        $myWajib = Saving::where('user_id', $userId)->where('type', 'wajib')->sum('amount');
        $mySukarela = Saving::where('user_id', $userId)->where('type', 'sukarela')->sum('amount');
        $myTotal = $myWajib + $mySukarela;

        $allWajib = Saving::where('type', 'wajib')->sum('amount');
        $allSukarela = Saving::where('type', 'sukarela')->sum('amount');
        $allTotal = $allWajib + $allSukarela;

        $chart = fn($val) => [(float)($val * 0.1), (float)($val * 0.3), (float)($val * 0.5), (float)($val * 0.8), (float)$val];

        return [
            Stat::make('Simpanan Wajib (Saya)', 'Rp ' . number_format($myWajib, 0, ',', '.'))
                ->description('Tabungan Wajib Anda')
                ->chart($chart($myWajib))
                ->color('warning')
                ->icon('heroicon-o-user'),
            Stat::make('Simpanan Sukarela (Saya)', 'Rp ' . number_format($mySukarela, 0, ',', '.'))
                ->description('Tabungan Sukarela Anda')
                ->chart($chart($mySukarela))
                ->color('success')
                ->icon('heroicon-o-user'),
            Stat::make('Total Simpanan (Saya)', 'Rp ' . number_format($myTotal, 0, ',', '.'))
                ->description('Total Tabungan Aktif Anda')
                ->chart($chart($myTotal))
                ->color('primary')
                ->icon('heroicon-o-user'),
            Stat::make('Total Wajib (Koperasi)', 'Rp ' . number_format($allWajib, 0, ',', '.'))
                ->description('Total Keseluruhan Anggota')
                ->chart($chart($allWajib))
                ->color('info')
                ->icon('heroicon-o-users'),
            Stat::make('Total Sukarela (Koperasi)', 'Rp ' . number_format($allSukarela, 0, ',', '.'))
                ->description('Total Keseluruhan Anggota')
                ->chart($chart($allSukarela))
                ->color('info')
                ->icon('heroicon-o-users'),
            Stat::make('Total Simpanan (Koperasi)', 'Rp ' . number_format($allTotal, 0, ',', '.'))
                ->description('Gabungan Keseluruhan Anggota')
                ->chart($chart($allTotal))
                ->color('info')
                ->icon('heroicon-o-users'),
        ];
    }

    public static function canView(): bool
    {
        // Only members (non-admins) see this specific overview
        return !auth()->user()->is_admin;
    }
}
