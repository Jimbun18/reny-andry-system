<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class ProductionDeadlineTable extends BaseWidget
{
    protected static ?int $sort = 2;
    
    // Agar widget tabel memanjang memenuhi layar
    protected int | string | array $columnSpan = 'full';
    
    protected static ?string $heading = 'Deadline Produksi Terdekat'; //

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()
                    ->where('jenis_layanan', 'Jahit Custom')
                    ->whereIn('status_pesanan', ['Dikonfirmasi', 'Produksi'])
                    ->whereNotNull('tanggal_acara')
                    ->orderBy('tanggal_acara', 'asc')
                    ->limit(5) // Tampilkan 5 pesanan paling mendesak
            )
            ->columns([
                Tables\Columns\TextColumn::make('customer.nama_lengkap')
                    ->label('Nama Pelanggan')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('progress_produksi')
                    ->badge()
                    ->label('Progress Saat Ini')
                    ->colors([
                        'primary' => 'Desain',
                        'warning' => 'Potong Kain',
                        'success' => 'Jahit',
                        'danger' => 'Payet',
                        'info' => 'Fitting',
                        'secondary' => 'Finishing',
                    ]),
                    
                Tables\Columns\TextColumn::make('tanggal_acara')
                    ->date('d M Y')
                    ->label('Deadline Acara')
                    ->color('danger')
                    ->weight('bold'),
                    
                Tables\Columns\TextColumn::make('status_pesanan')
                    ->badge()
                    ->label('Status'),
            ])
            ->paginated(false);
    }
}