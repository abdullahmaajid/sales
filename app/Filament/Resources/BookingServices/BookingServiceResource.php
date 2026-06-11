<?php

namespace App\Filament\Resources\BookingServices;

use App\Models\BookingService;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BookingServiceResource extends Resource
{
    protected static ?string $model = BookingService::class;

    public static function getNavigationIcon(): string
    {
        return 'heroicon-o-wrench-screwdriver';
    }

    public static function form(Schema $form): Schema
    {
        return $form->schema([
            \Filament\Schemas\Components\Grid::make(3)->schema([
                \Filament\Schemas\Components\Grid::make(1)->schema([
                    \Filament\Schemas\Components\Section::make('Informasi Booking Service')->schema([
                        Forms\Components\TextInput::make('customer_name')->required()->label('Nama'),
                        Forms\Components\TextInput::make('phone_number')->required()->label('No. HP'),
                        Forms\Components\TextInput::make('email')->email(),
                        Forms\Components\Textarea::make('address')->label('Alamat'),
                        Forms\Components\TextInput::make('vehicle_type')->required()->label('Tipe Kendaraan'),
                        Forms\Components\TextInput::make('police_number')->required()->label('No. Polisi'),
                        Forms\Components\TextInput::make('mileage')->numeric()->suffix('km')->label('Kilometer'),
                        Forms\Components\Textarea::make('complaint')->label('Keluhan'),
                        Forms\Components\DateTimePicker::make('booking_date')->required()->label('Tanggal Booking'),
                        Forms\Components\Select::make('status')
                            ->options(['pending' => 'Pending', 'confirmed' => 'Dikonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'])
                            ->default('pending'),
                    ])->columns(2)
                ])->columnSpan(['lg' => 2]),

                \Filament\Schemas\Components\Grid::make(1)->schema([
                    \Filament\Schemas\Components\Section::make('Panduan Penggunaan')
                        ->description('Informasi halaman Booking Service')
                        ->schema([
                            \Filament\Schemas\Components\Placeholder::make('about')
                                ->label('Fungsi Halaman')
                                ->content(new \Illuminate\Support\HtmlString('Halaman ini berisi <strong>data pengajuan servis kendaraan</strong> dari pelanggan yang mengisi form di website publik.')),
                            \Filament\Schemas\Components\Placeholder::make('impact')
                                ->label('Pengaruh di Website')
                                ->content(new \Illuminate\Support\HtmlString('<ul class="list-disc pl-4 text-sm text-gray-500">
                                    <li>Data di sini umumnya masuk secara otomatis dari website publik, namun Anda juga bisa menambahkannya secara manual jika ada pelanggan yang menelpon langsung.</li>
                                </ul>')),
                            \Filament\Schemas\Components\Placeholder::make('how_to')
                                ->label('Cara Menggunakan')
                                ->content(new \Illuminate\Support\HtmlString('Anda bisa mengubah status dari <strong>Pending</strong> menjadi <strong>Dikonfirmasi</strong> jika sudah menghubungi pelanggan, lalu klik <strong>Simpan</strong>.')),
                        ])
                ])->columnSpan(['lg' => 1]),
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer_name')->searchable()->sortable()->label('Nama'),
                Tables\Columns\TextColumn::make('phone_number')->label('No. HP'),
                Tables\Columns\TextColumn::make('vehicle_type')->label('Kendaraan'),
                Tables\Columns\TextColumn::make('police_number')->label('No. Polisi'),
                Tables\Columns\TextColumn::make('booking_date')->dateTime('d M Y H:i')->sortable(),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning', 'confirmed' => 'info', 'completed' => 'success', 'cancelled' => 'danger', default => 'gray',
                    }),
            ])
            ->defaultSort('booking_date', 'desc')
            ->recordActions([\Filament\Actions\EditAction::make(), \Filament\Actions\DeleteAction::make()])
            ->toolbarActions([\Filament\Actions\BulkActionGroup::make([\Filament\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookingServices::route('/'),
            'create' => Pages\CreateBookingService::route('/create'),
            'edit' => Pages\EditBookingService::route('/{record}/edit'),
        ];
    }
}
