<?php

namespace App\Filament\Resources\PosTransactions\Schemas;

use Filament\Schemas\Schema;

class PosTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                
                // ==========================================
                // 1. PEMBATAS: INFORMASI PELANGGAN
                // ==========================================
                \Filament\Forms\Components\Placeholder::make('title_info')
                    ->label('👤 INFORMASI PELANGGAN')
                    ->content('Masukkan data pelanggan di bawah ini:')
                    ->columnSpanFull(), // Memaksa pembatas ini mengambil 1 baris penuh

                \Filament\Forms\Components\TextInput::make('no_invoice')
                    ->default('INV-' . date('YmdHis'))
                    ->disabled()
                    ->dehydrated() 
                    ->required(),
                
                \Filament\Forms\Components\TextInput::make('nama_pelanggan'),
                
                \Filament\Forms\Components\TextInput::make('no_hp'),
                
                \Filament\Forms\Components\Textarea::make('alamat')
                    ->columnSpanFull(), // Memaksa alamat memanjang sendirian di barisnya

                // ==========================================
                // 2. PEMBATAS: DAFTAR BARANG
                // ==========================================
                \Filament\Forms\Components\Placeholder::make('title_items')
                    ->label('🛒 RINCIAN PESANAN BARANG')
                    ->content('')
                    ->columnSpanFull(),

                \Filament\Forms\Components\Repeater::make('items')
                    ->label('')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('item_description')
                            ->label('Deskripsi Barang')
                            ->required(),
                        
                        \Filament\Forms\Components\TextInput::make('price')
                            ->label('Harga')
                            ->numeric()
                            ->prefix('Rp')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($get, $set) {
                                // Hitung total per baris
                                $set('total', floatval($get('price')) * floatval($get('qty')));

                                // Trik ../../ untuk mengirim angka ke Subtotal Induk
                                $items = $get('../../items') ?? [];
                                $subtotal = 0;
                                foreach ($items as $item) {
                                    $subtotal += floatval($item['total'] ?? 0);
                                }
                                $set('../../subtotal', $subtotal);
                                
                                $diskon = floatval($get('../../diskon') ?? 0);
                                $dp = floatval($get('../../dp_atau_dibayar') ?? 0);
                                $total_akhir = $subtotal - $diskon;
                                $set('../../total_akhir', $total_akhir);
                                $set('../../sisa_tagihan', $total_akhir - $dp);
                            }),
                        
                        \Filament\Forms\Components\TextInput::make('qty')
                            ->label('Qty')
                            ->numeric()
                            ->default(1)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($get, $set) {
                                $set('total', floatval($get('price')) * floatval($get('qty')));

                                $items = $get('../../items') ?? [];
                                $subtotal = 0;
                                foreach ($items as $item) {
                                    $subtotal += floatval($item['total'] ?? 0);
                                }
                                $set('../../subtotal', $subtotal);
                                
                                $diskon = floatval($get('../../diskon') ?? 0);
                                $dp = floatval($get('../../dp_atau_dibayar') ?? 0);
                                $total_akhir = $subtotal - $diskon;
                                $set('../../total_akhir', $total_akhir);
                                $set('../../sisa_tagihan', $total_akhir - $dp);
                            }),
                        
                        \Filament\Forms\Components\TextInput::make('total')
                            ->label('Total')
                            ->numeric()
                            ->prefix('Rp')
                            ->readOnly() 
                            ->default(0),
                    ])
                    ->columns(4)
                    
                    ->columnSpanFull(), // SANGAT PENTING: Mendorong elemen subtotal agar tidak nyangkut di samping repeater

                // ==========================================
                // 3. PEMBATAS: PEMBAYARAN & KALKULASI
                // ==========================================
                \Filament\Forms\Components\Placeholder::make('title_payment')
                    ->label('💳 PEMBAYARAN & KALKULASI TAGIHAN')
                    ->content('')
                    ->columnSpanFull(),

                \Filament\Forms\Components\Select::make('metode_pembayaran')
                    ->options([
                        'Cash' => 'Cash',
                        'Transfer' => 'Transfer (BCA Reny Andry)',
                        'QRIS' => 'QRIS',
                    ])
                    ->default('Transfer')
                    ->required()
                    ->columnSpanFull(), // Biarkan metode pembayaran memakan 1 baris di atas angka

                // Deretan Angka Keuangan di Bawah
                \Filament\Forms\Components\TextInput::make('subtotal')
                    ->numeric()
                    ->prefix('Rp')
                    ->readOnly()
                    ->default(0),
                
                \Filament\Forms\Components\TextInput::make('diskon')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($get, $set) {
                        $subtotal = floatval($get('subtotal') ?? 0);
                        $diskon = floatval($get('diskon') ?? 0);
                        $dp = floatval($get('dp_atau_dibayar') ?? 0);
                        
                        $total_akhir = $subtotal - $diskon;
                        $set('total_akhir', $total_akhir);
                        $set('sisa_tagihan', $total_akhir - $dp);
                    }),
                
                \Filament\Forms\Components\TextInput::make('total_akhir')
                    ->numeric()
                    ->prefix('Rp')
                    ->readOnly()
                    ->default(0),
                
                \Filament\Forms\Components\TextInput::make('dp_atau_dibayar')
                    ->label('DP / Uang Muka')
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($get, $set) {
                        $total_akhir = floatval($get('total_akhir') ?? 0);
                        $dp = floatval($get('dp_atau_dibayar') ?? 0);
                        $set('sisa_tagihan', $total_akhir - $dp);
                    }),
                
                \Filament\Forms\Components\TextInput::make('sisa_tagihan')
                    ->label('Sisa Tagihan')
                    ->numeric()
                    ->prefix('Rp')
                    ->readOnly()
                    ->default(0),
            ]);
    }
}