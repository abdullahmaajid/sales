<?php

namespace App\Filament\Resources\Promos\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Placeholder;
use Illuminate\Support\HtmlString;

class PromoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    Grid::make(1)->schema([
                        Section::make('Informasi Promo')->schema([
                            TextInput::make('title')
                                ->required(),
                            TextInput::make('slug')
                                ->required(),
                            DatePicker::make('start_date'),
                            DatePicker::make('end_date'),
                            Toggle::make('is_active')
                                ->required(),
                        ])
                    ])->columnSpan(['lg' => 2]),
                    
                    Grid::make(1)->schema([
                        Section::make('Panduan Penggunaan')
                            ->description('Informasi halaman Promo')
                            ->schema([
                                Placeholder::make('about')
                                    ->label('Fungsi Halaman')
                                    ->content(new HtmlString('Halaman ini digunakan untuk <strong>menambahkan informasi promo, diskon, atau event</strong> terbaru.')),
                                Placeholder::make('impact')
                                    ->label('Pengaruh di Website')
                                    ->content(new HtmlString('<ul class="list-disc pl-4 text-sm text-gray-500">
                                        <li>Promo yang statusnya <strong>Aktif</strong> akan ditampilkan di halaman Promo pada website.</li>
                                        <li>Pengunjung bisa melihat periode promo untuk memicu ketertarikan (FOMO).</li>
                                    </ul>')),
                                Placeholder::make('how_to')
                                    ->label('Cara Menggunakan')
                                    ->content(new HtmlString('Isi judul promo, tentukan tanggal mulai dan selesai. Pastikan toggle <strong>Aktif</strong> menyala, lalu klik <strong>Simpan</strong>.')),
                            ])
                    ])->columnSpan(['lg' => 1]),
                ])
            ]);
    }
}
