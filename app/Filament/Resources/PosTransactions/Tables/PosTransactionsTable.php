<?php

namespace App\Filament\Resources\PosTransactions\Tables;

// --- PERHATIKAN BARIS IMPORT INI ---
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action; // <-- Kita panggil Action dari jalur inti ini
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Barryvdh\DomPDF\Facade\Pdf;
use pxlrbt\FilamentExcel\Actions\ExportBulkAction;

class PosTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no_invoice')
                    ->searchable(),
                TextColumn::make('nama_pelanggan')
                    ->searchable(),
                TextColumn::make('subtotal')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('diskon')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('total_akhir')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('dp_atau_dibayar')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('kembalian')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('metode_pembayaran')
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
                
                // --- TOMBOL CETAK PDF (Menggunakan jalur Action yang baru) ---
                Action::make('cetak_pdf')
                    ->label('Cetak Invoice')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->action(function ($record) {
                        // Memanggil file desain pos-receipt.blade.php
                        $pdf = Pdf::loadView('invoices.pos-receipt', ['record' => $record]);
                        
                        // Set format kertas (A4 Portrait)
                        $pdf->setPaper('a4', 'portrait');
                        
                        // Perintah otomatis unduh ke komputer
                        return response()->streamDownload(
                            fn () => print($pdf->output()),
                            "Invoice-{$record->no_invoice}.pdf"
                        );
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ExportBulkAction::make(),
                ]),
            ]);
    }
}