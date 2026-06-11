<?php

namespace App\Filament\Resources\CarVariants\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Placeholder;
use Illuminate\Support\HtmlString;

class CarVariantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    Grid::make(1)->schema([
                        Section::make('Informasi Varian Mobil')->schema([
                            Select::make('car_id')
                                ->relationship('car', 'name')
                                ->required(),
                            TextInput::make('name')
                                ->required(),
                            TextInput::make('price')
                                ->required()
                                ->numeric()
                                ->prefix('Rp'),
                            Select::make('transmission')
                                ->options(['MT' => 'Manual (MT)', 'AT' => 'Automatic (AT)', 'CVT' => 'CVT', 'EV' => 'Listrik (EV)'])
                                ->default('MT')
                                ->required(),
                        ])
                    ])->columnSpan(['lg' => 2]),
                    
                    Grid::make(1)->schema([
                        Section::make('Panduan Penggunaan')
                            ->description('Informasi halaman Varian Mobil')
                            ->schema([
                                Placeholder::make('about')
                                    ->label('Fungsi Halaman')
                                    ->content(new HtmlString('Halaman ini digunakan untuk <strong>menambahkan tipe atau varian dari suatu model mobil</strong> yang telah dibuat.')),
                                Placeholder::make('impact')
                                    ->label('Pengaruh di Website')
                                    ->content(new HtmlString('<ul class="list-disc pl-4 text-sm text-gray-500">
                                        <li><strong>Harga & Tipe:</strong> Varian yang diisi akan muncul di tabel daftar harga pada halaman detail mobil di website publik.</li>
                                    </ul>')),
                                Placeholder::make('how_to')
                                    ->label('Cara Menggunakan')
                                    ->content(new HtmlString('Pilih mobil induk, isi nama varian (contoh: 1.2 X MT), masukkan harga, pilih transmisi, lalu klik <strong>Simpan</strong>.')),
                            ])
                    ])->columnSpan(['lg' => 1]),
                ])
            ]);
    }
}
