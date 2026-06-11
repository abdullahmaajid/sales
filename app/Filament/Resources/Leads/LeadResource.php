<?php

namespace App\Filament\Resources\Leads;

use App\Models\Lead;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-user-group';
    }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            \Filament\Schemas\Components\Grid::make(3)->schema([
                \Filament\Schemas\Components\Grid::make(1)->schema([
                    \Filament\Schemas\Components\Section::make('Informasi Leads / Prospek')->schema([
                        Forms\Components\TextInput::make('name')->required()->label('Nama'),
                        Forms\Components\TextInput::make('phone_number')->required()->label('No. HP'),
                        Forms\Components\TextInput::make('email')->email(),
                        Forms\Components\Textarea::make('address')->label('Alamat'),
                        Forms\Components\Select::make('car_variant_id')
                            ->relationship('carVariant', 'name')->label('Varian Mobil'),
                        Forms\Components\TextInput::make('tenor')->numeric()->suffix('bulan'),
                        Forms\Components\TextInput::make('dp_amount')->numeric()->prefix('Rp')->label('DP'),
                        Forms\Components\Toggle::make('request_home_visit')->label('Home Visit?'),
                        Forms\Components\Textarea::make('message')->label('Pesan'),
                        Forms\Components\Select::make('status')
                            ->options(['new' => 'Baru', 'contacted' => 'Dihubungi', 'closed_won' => 'Deal', 'closed_lost' => 'Batal'])
                            ->default('new'),
                    ])->columns(2)
                ])->columnSpan(['lg' => 2]),

                \Filament\Schemas\Components\Grid::make(1)->schema([
                    \Filament\Schemas\Components\Section::make('Panduan Penggunaan')
                        ->description('Informasi halaman Leads')
                        ->schema([
                            \Filament\Schemas\Components\Placeholder::make('about')
                                ->label('Fungsi Halaman')
                                ->content(new \Illuminate\Support\HtmlString('Halaman ini menyimpan <strong>semua data calon pembeli (Leads)</strong> yang menghubungi Anda melalui website publik atau mengisi form kredit.')),
                            \Filament\Schemas\Components\Placeholder::make('impact')
                                ->label('Pengaruh di Website')
                                ->content(new \Illuminate\Support\HtmlString('<ul class="list-disc pl-4 text-sm text-gray-500">
                                    <li>Data di halaman ini sebagian besar masuk secara otomatis dari interaksi pengunjung di website.</li>
                                </ul>')),
                            \Filament\Schemas\Components\Placeholder::make('how_to')
                                ->label('Cara Menggunakan')
                                ->content(new \Illuminate\Support\HtmlString('Segera hubungi prospek yang berstatus <strong>Baru</strong>. Setelah itu ubah statusnya menjadi <strong>Dihubungi</strong> atau <strong>Deal</strong> lalu klik <strong>Simpan</strong>.')),
                        ])
                ])->columnSpan(['lg' => 1]),
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable()->label('Nama'),
                Tables\Columns\TextColumn::make('phone_number')->label('No. HP'),
                Tables\Columns\TextColumn::make('carVariant.name')->label('Varian'),
                Tables\Columns\TextColumn::make('dp_amount')->money('idr')->label('DP'),
                Tables\Columns\TextColumn::make('tenor')->suffix(' bln'),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'warning', 'contacted' => 'info', 'closed_won' => 'success', 'closed_lost' => 'danger', default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d M Y H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([\Filament\Actions\EditAction::make(), \Filament\Actions\DeleteAction::make()])
            ->toolbarActions([\Filament\Actions\BulkActionGroup::make([\Filament\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeads::route('/'),
            'create' => Pages\CreateLead::route('/create'),
            'edit' => Pages\EditLead::route('/{record}/edit'),
        ];
    }
}
