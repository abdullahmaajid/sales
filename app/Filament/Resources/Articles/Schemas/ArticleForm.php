<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Placeholder;
use Illuminate\Support\HtmlString;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    Grid::make(1)->schema([
                        Section::make('Informasi Artikel')->schema([
                            TextInput::make('title')
                                ->required(),
                            TextInput::make('slug')
                                ->required(),
                            Textarea::make('content')
                                ->required()
                                ->columnSpanFull(),
                            DateTimePicker::make('published_at'),
                            TextInput::make('views_count')
                                ->required()
                                ->numeric()
                                ->default(0),
                        ])
                    ])->columnSpan(['lg' => 2]),
                    
                    Grid::make(1)->schema([
                        Section::make('Panduan Penggunaan')
                            ->description('Informasi halaman Artikel')
                            ->schema([
                                Placeholder::make('about')
                                    ->label('Fungsi Halaman')
                                    ->content(new HtmlString('Halaman ini digunakan untuk <strong>menulis berita, tips, atau informasi terbaru</strong> seputar dealer atau dunia otomotif.')),
                                Placeholder::make('impact')
                                    ->label('Pengaruh di Website')
                                    ->content(new HtmlString('<ul class="list-disc pl-4 text-sm text-gray-500">
                                        <li><strong>Berita Publik:</strong> Artikel akan tayang di halaman Blog / Berita pada website.</li>
                                        <li><strong>SEO:</strong> Menulis artikel yang menarik dapat meningkatkan posisi website Anda di Google.</li>
                                    </ul>')),
                                Placeholder::make('how_to')
                                    ->label('Cara Menggunakan')
                                    ->content(new HtmlString('Isi judul, konten, dan tentukan waktu terbit. Klik <strong>Simpan</strong> untuk mempublikasikan.')),
                            ])
                    ])->columnSpan(['lg' => 1]),
                ])
            ]);
    }
}
