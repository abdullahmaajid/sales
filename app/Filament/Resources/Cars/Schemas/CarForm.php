<?php

namespace App\Filament\Resources\Cars\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Placeholder;
use Illuminate\Support\HtmlString;

class CarForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    Grid::make(1)->schema([
                        Section::make('Informasi Mobil')->schema([
                            TextInput::make('name')
                                ->required(),
                            TextInput::make('slug')
                                ->required(),
                            TextInput::make('category')
                                ->required(),
                            Textarea::make('description')
                                ->default(null)
                                ->columnSpanFull(),
                            TextInput::make('brochure_path')
                                ->default(null),
                            Toggle::make('is_active')
                                ->required(),
                            TextInput::make('views_count')
                                ->required()
                                ->numeric()
                                ->default(0),
                        ]),
                    ])->columnSpan(['lg' => 2]),
                    
                    Grid::make(1)->schema([
                        Section::make('Panduan Penggunaan')
                            ->description('Informasi halaman Mobil')
                            ->schema([
                                Placeholder::make('about')
                                    ->label('Fungsi Halaman')
                                    ->content(new HtmlString('Halaman ini digunakan untuk <strong>menambahkan atau mengubah data mobil</strong> yang dijual. Anda bisa mengatur nama mobil, kategori, dan deskripsi.')),
                                Placeholder::make('impact')
                                    ->label('Pengaruh di Website')
                                    ->content(new HtmlString('<ul class="list-disc pl-4 text-sm text-gray-500"><li>Mobil yang berstatus <strong>Aktif</strong> akan muncul di halaman katalog mobil publik.</li><li>Deskripsi dan kategori akan terlihat saat pengunjung melihat detail mobil.</li></ul>')),
                                Placeholder::make('how_to')
                                    ->label('Cara Menggunakan')
                                    ->content(new HtmlString('Isi data mobil selengkapnya, pastikan status Aktif menyala jika ingin ditampilkan, lalu klik <strong>Simpan</strong>.')),
                            ])
                    ])->columnSpan(['lg' => 1]),
                ])
            ]);
    }
}
