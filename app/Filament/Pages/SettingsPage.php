<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Placeholder;
use Illuminate\Support\HtmlString;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class SettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-cog-6-tooth';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Sistem';
    }

    public static function getNavigationSort(): ?int
    {
        return 100;
    }

    public function getTitle(): string|\Illuminate\Contracts\Support\Htmlable
    {
        return 'Pengaturan Website';
    }

    public static function getNavigationLabel(): string
    {
        return 'Pengaturan Utama';
    }

    protected string $view = 'filament.pages.settings-page';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        $this->form->fill($settings);
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->components([
                Grid::make(3)->schema([
                    Grid::make(1)->schema([
                        Section::make('1. Identitas Website & Tampilan Depan')
                            ->description('Sesuaikan teks sambutan dan tampilan paling atas di website Anda.')
                            ->schema([
                                TextInput::make('site_title')
                                    ->label('Nama Website / Brand')
                                    ->required()
                                    ->helperText('Contoh: Daihatsu Wonosobo'),
                                TextInput::make('hero_image')
                                    ->label('URL Gambar Banner Atas (Hero)')
                                    ->helperText('Gunakan link gambar untuk background (misal: link imgur)'),
                                RichEditor::make('hero_title')
                                    ->label('Judul Utama (Tagline Besar)')
                                    ->toolbarButtons(['bold', 'italic']),
                                RichEditor::make('hero_subtitle')
                                    ->label('Kalimat Ajakan (Sub-Title)')
                                    ->toolbarButtons(['bold', 'italic']),
                            ])->columns(2),

                        Section::make('2. Profil & Kontak Sales')
                            ->description('Data ini yang akan dihubungi oleh pengunjung website Anda.')
                            ->schema([
                                TextInput::make('sales_name')
                                    ->label('Nama Lengkap Anda')
                                    ->required(),
                                TextInput::make('sales_title')
                                    ->label('Jabatan')
                                    ->helperText('Contoh: Senior Sales Executive'),
                                TextInput::make('sales_phone')
                                    ->label('Nomor Telepon Standar')
                                    ->helperText('Format lokal, misal: 085227888956'),
                                TextInput::make('sales_wa_number')
                                    ->label('Nomor WhatsApp (Wajib Kode 62)')
                                    ->helperText('Sangat penting! Gunakan kode negara 62 tanpa spasi, misal: 6285227888956'),
                                TextInput::make('sales_email')
                                    ->label('Alamat Email')
                                    ->email(),
                                Textarea::make('sales_description')
                                    ->label('Pesan Singkat Profil Diri')
                                    ->helperText('Teks ini akan muncul di samping foto/inisial Anda.')
                                    ->columnSpanFull(),
                            ])->columns(2),

                        Section::make('3. Pengaturan Lanjutan (SEO)')
                            ->description('Teks untuk membantu website Anda mudah dicari di Google.')
                            ->schema([
                                Textarea::make('footer_description')
                                    ->label('Teks Footer'),
                                Textarea::make('seo_coverage')
                                    ->label('Daftar Kota Layanan (Kata Kunci Google)'),
                                Textarea::make('seo_network')
                                    ->label('Target Mesin Pencari Lainnya'),
                                TextInput::make('leasing_partners')
                                    ->label('Daftar Nama Leasing (Pisahkan dengan koma)')
                                    ->helperText('Contoh: BCA Finance, Adira Finance, ACC')
                                    ->columnSpanFull(),
                            ])->columns(2),
                    ])->columnSpan(['lg' => 2]),

                    Grid::make(1)->schema([
                        Section::make('Panduan Penggunaan')
                            ->description('Informasi halaman Pengaturan Utama')
                            ->schema([
                                Placeholder::make('about')
                                    ->label('Fungsi Halaman')
                                    ->content(new HtmlString('Halaman ini digunakan untuk <strong>mengatur teks dan profil utama</strong> yang muncul di website publik.')),
                                Placeholder::make('impact')
                                    ->label('Pengaruh di Website')
                                    ->content(new HtmlString('<ul class="list-disc pl-4 text-sm text-gray-500">
                                        <li><strong>Identitas:</strong> Mengubah nama dealer, banner hero, dan tagline di halaman depan.</li>
                                        <li><strong>Profil:</strong> Menampilkan detail kontak (WA/Telp) agar pelanggan mudah menghubungi.</li>
                                        <li><strong>SEO:</strong> Membantu website Anda mudah ditemukan di pencarian Google.</li>
                                    </ul>')),
                                Placeholder::make('how_to')
                                    ->label('Cara Menggunakan')
                                    ->content(new HtmlString('Lengkapi form di sebelah kiri sesuai dengan data Anda. Jika sudah, klik tombol <strong>Simpan Perubahan</strong>.')),
                            ])
                    ])->columnSpan(['lg' => 1]),
                ])
            ])
            ->statePath('data');
    }

    public function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Perubahan')
                ->color('primary')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Notification::make()
            ->title('Berhasil Disimpan')
            ->body('Semua teks dan data profil di website telah diperbarui.')
            ->success()
            ->send();
    }
}
