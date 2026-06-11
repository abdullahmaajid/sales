<?php

namespace App\Filament\Resources\CoverageAreas;

use App\Models\CoverageArea;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CoverageAreaResource extends Resource
{
    protected static ?string $model = CoverageArea::class;

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-map-pin';
    }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            \Filament\Schemas\Components\Grid::make(3)->schema([
                \Filament\Schemas\Components\Grid::make(1)->schema([
                    \Filament\Schemas\Components\Section::make('Informasi Area')->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()->maxLength(255)->label('Nama Area'),
                    ])
                ])->columnSpan(['lg' => 2]),

                \Filament\Schemas\Components\Grid::make(1)->schema([
                    \Filament\Schemas\Components\Section::make('Panduan Penggunaan')
                        ->description('Informasi halaman Area Layanan')
                        ->schema([
                            \Filament\Schemas\Components\Placeholder::make('about')
                                ->label('Fungsi Halaman')
                                ->content(new \Illuminate\Support\HtmlString('Halaman ini digunakan untuk <strong>menambahkan kota atau area layanan</strong> penjualan dealer Anda.')),
                            \Filament\Schemas\Components\Placeholder::make('impact')
                                ->label('Pengaruh di Website')
                                ->content(new \Illuminate\Support\HtmlString('<ul class="list-disc pl-4 text-sm text-gray-500">
                                    <li><strong>SEO Wilayah:</strong> Area yang Anda masukkan akan membantu Google menampilkan website Anda jika ada calon pembeli mencari "Kredit Daihatsu [Nama Area]".</li>
                                </ul>')),
                            \Filament\Schemas\Components\Placeholder::make('how_to')
                                ->label('Cara Menggunakan')
                                ->content(new \Illuminate\Support\HtmlString('Ketik nama wilayah (misal: "Purwokerto"), lalu klik <strong>Simpan</strong>.')),
                        ])
                ])->columnSpan(['lg' => 1]),
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('slug'),
            ])
            ->recordActions([\Filament\Actions\EditAction::make(), \Filament\Actions\DeleteAction::make()])
            ->toolbarActions([\Filament\Actions\BulkActionGroup::make([\Filament\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCoverageAreas::route('/'),
            'create' => Pages\CreateCoverageArea::route('/create'),
            'edit' => Pages\EditCoverageArea::route('/{record}/edit'),
        ];
    }
}
