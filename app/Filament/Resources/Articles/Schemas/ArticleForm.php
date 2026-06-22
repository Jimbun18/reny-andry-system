<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\RichEditor; // <-- Tambahkan import ini
use Filament\Schemas\Schema;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('kategori')
                    ->required(),
                
                // --- KITA UBAH MENJADI RICH EDITOR ---
                RichEditor::make('konten')
                    ->label('Isi Artikel')
                    ->required()
                    ->columnSpanFull(),
                
                // --- KITA ARAHKAN KE FOLDER PUBLIK ---
                FileUpload::make('image_url')
                    ->label('Foto Banner Artikel')
                    ->image()
                    ->disk('public') // Wajib agar bisa dibaca browser
                    ->directory('blog'), // Disimpan rapi di folder /storage/blog/
                
                Toggle::make('is_published')
                    ->label('Tampilkan Artikel Publik?')
                    ->required(),
            ]);
    }
}