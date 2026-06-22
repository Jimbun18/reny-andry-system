<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class StatsOverview extends BaseWidget
{
    // Mengatur urutan tampilan widget agar berada paling atas
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Kalkulasi Pendapatan Bulan Ini
        $pendapatanBulanIni = Order::whereMonth('created_at', Carbon::now()->month)
                                    ->whereYear('created_at', Carbon::now()->year)
                                    ->sum('total_harga');

        // Kalkulasi Pesanan Aktif (Yang belum selesai/batal)
        $pesananAktif = Order::whereIn('status_pesanan', ['Menunggu', 'Dikonfirmasi', 'Produksi'])->count();

        // Kalkulasi Reservasi Masuk Hari Ini
        $reservasiHariIni = Order::whereDate('created_at', Carbon::today())->count();

        return [
            Stat::make('Total Leads / Pelanggan', Customer::count()) //
                ->description('Seluruh data pelanggan yang tersimpan')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->chart([7, 2, 10, 3, 15, 4, 17]), // Grafik dummy visual
            
            Stat::make('Reservasi Hari Ini', $reservasiHariIni)
                ->description('Pesanan masuk hari ini')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            
            Stat::make('Pesanan Aktif', $pesananAktif)
                ->description('Dalam antrean & proses produksi')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            
            Stat::make('Pendapatan Bulan Ini', 'Rp ' . number_format($pendapatanBulanIni, 0, ',', '.'))
                ->description('Total omzet kotor bulan ini')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}