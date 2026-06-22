<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use pxlrbt\FilamentExcel\Actions\ExportBulkAction;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // --- CUSTOMER: Menampilkan ID dan Nama Berdampingan ---
                TextColumn::make('customer.id')
                    ->label('ID Customer')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('customer.nama_lengkap')
                    ->label('Nama Customer')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('jenis_layanan')
                    ->label('Jenis Layanan')
                    ->badge(),
                
                TextColumn::make('tanggal_acara')
                    ->date()
                    ->sortable(),
                
                TextColumn::make('progress_produksi')
                    ->badge(),
                
                // Ukuran badan disembunyikan secara default agar tabel rapi
                TextColumn::make('dada')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('pinggang')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('pinggul')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('bahu')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('panjang_tangan')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('panjang_rok')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                // --- PRODUK: Menampilkan ID dan Nama Berdampingan ---
                TextColumn::make('product.id')
                    ->label('ID Produk')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('product.nama') // Asumsi kolom nama produk adalah 'nama'
                    ->label('Produk Sewa')
                    ->searchable()
                    ->sortable(),
                
                TextColumn::make('tanggal_ambil')
                    ->date()
                    ->sortable(),
                
                TextColumn::make('tanggal_kembali')
                    ->date()
                    ->sortable(),
                
                TextColumn::make('deposit')
                    ->numeric()
                    ->prefix('Rp ')
                    ->sortable(),
                
                TextColumn::make('status_pengembalian')
                    ->badge(),
                
                TextColumn::make('total_harga')
                    ->numeric()
                    ->prefix('Rp ')
                    ->sortable(),
                
                TextColumn::make('status_pesanan')
                    ->badge(),
                
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ExportBulkAction::make(), // Tombol Export Excel tetap terpasang
                ]),
            ]);
    }
}