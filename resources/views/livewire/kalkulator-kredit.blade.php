<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-breadcrumb :items="[
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Simulasi Kredit', 'url' => null]
    ]" />

    <div class="text-center mb-10">
        <h1 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
            Simulasi Kredit Daihatsu
        </h1>
        <p class="mt-4 text-xl text-gray-500">
            Dapatkan penawaran terbaik untuk pembiayaan mobil impian Anda hari ini.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Form Section -->
        <div class="lg:col-span-7 bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
            <h2 class="text-xl font-bold text-gray-800 mb-6 border-b pb-4">Data Kendaraan & Pribadi</h2>

            <form wire:submit="submit" class="space-y-6">
                <!-- Data Mobil -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pilih Mobil</label>
                        <select wire:model.live="selectedCarId"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm p-3 border">
                            <option value="">-- Pilih Tipe Mobil --</option>
                            @foreach($cars as $car)
                                <option value="{{ $car->id }}">{{ $car->name }}</option>
                            @endforeach
                        </select>
                        @error('selectedCarId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Varian Mobil</label>
                        <select wire:model.live="selectedVariantId"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm p-3 border bg-gray-50"
                            {{ empty($variants) ? 'disabled' : '' }}>
                            <option value="">-- Pilih Varian --</option>
                            @foreach($variants as $variant)
                                <option value="{{ $variant->id }}">{{ $variant->name }} - Rp
                                    {{ number_format($variant->price, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                        @error('selectedVariantId') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- DP & Tenor -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Rencana DP (%)</label>
                        <div class="flex items-center space-x-4 mt-2">
                            <input type="range" wire:model.live="dpPercentage" min="10" max="80" step="5"
                                class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-primary">
                            <span class="text-lg font-bold text-primary">{{ $dpPercentage }}%</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pilih Tenor</label>
                        <select wire:model.live="tenor"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm p-3 border">
                            <option value="12">12 Bulan (1 Tahun)</option>
                            <option value="24">24 Bulan (2 Tahun)</option>
                            <option value="36">36 Bulan (3 Tahun)</option>
                            <option value="48">48 Bulan (4 Tahun)</option>
                            <option value="60">60 Bulan (5 Tahun)</option>
                            <option value="72">72 Bulan (6 Tahun)</option>
                        </select>
                    </div>
                </div>

                <!-- Personal Data -->
                <div class="space-y-4 pt-6 border-t">
                    <h3 class="text-lg font-medium text-gray-900">Informasi Kontak</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                            <input type="text" wire:model="name"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm p-3 border"
                                placeholder="Nama Anda">
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nomor WhatsApp</label>
                            <input type="text" wire:model="phone_number"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm p-3 border"
                                placeholder="0812...">
                            @error('phone_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
                        <textarea wire:model="address" rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary sm:text-sm p-3 border"
                            placeholder="Domisili saat ini"></textarea>
                        @error('address') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center pt-2">
                        <input id="home_visit" wire:model="request_home_visit" type="checkbox"
                            class="h-5 w-5 text-primary focus:ring-primary border-gray-300 rounded">
                        <label for="home_visit" class="ml-3 block text-sm text-gray-700 cursor-pointer">
                            Saya ingin Sales berkunjung ke rumah untuk penjelasan lebih lanjut.
                        </label>
                    </div>
                </div>

                <!-- Mobile Only Submit -->
                <div class="block lg:hidden mt-6">
                    <button type="submit"
                        class="w-full flex justify-center py-4 px-4 border border-transparent rounded-xl shadow-md text-lg font-bold text-white bg-primary hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-all">
                        Hitung & Hubungi WhatsApp
                    </button>
                </div>
            </form>
        </div>

        <!-- Result Section (Sticky) -->
        <div class="lg:col-span-5 relative">
            <div class="sticky top-8 bg-gradient-to-br from-gray-900 to-black rounded-3xl shadow-2xl overflow-hidden text-white border border-gray-800 transition-all duration-300"
                wire:loading.class="opacity-50 scale-[0.98] filter blur-[2px]"
                wire:target="selectedCarId, selectedVariantId, dpPercentage, tenor">
                <!-- Loading Overlay -->
                <div wire:loading wire:target="selectedCarId, selectedVariantId, dpPercentage, tenor"
                    class="absolute inset-0 z-50 flex items-center justify-center">
                    <svg class="w-12 h-12 text-primary animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                        </circle>
                        <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                        </path>
                    </svg>
                </div>

                <div class="p-8 relative z-10">
                    <h3 class="text-xl font-bold text-gray-100 mb-6 border-b border-gray-700 pb-4">Ringkasan Hitungan
                    </h3>

                    <div class="space-y-6">
                        <div class="flex justify-between items-end border-b border-gray-800 pb-4">
                            <span class="text-gray-400 text-sm">Harga OTR</span>
                            <span class="text-2xl font-bold">Rp {{ number_format($otrPrice, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex justify-between items-end border-b border-gray-800 pb-4">
                            <div>
                                <span class="text-gray-400 text-sm block mb-1">Uang Muka (DP)</span>
                                <span
                                    class="text-xs bg-primary/20 text-red-400 font-semibold border border-primary/30 px-2 py-1 rounded-full">{{ $dpPercentage }}%</span>
                            </div>
                            <span class="text-xl font-semibold">Rp {{ number_format($dpAmount, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex justify-between items-end border-b border-gray-800 pb-4">
                            <span class="text-gray-400 text-sm">Tenor Pembiayaan</span>
                            <span class="text-xl font-semibold">{{ $tenor }} Bulan</span>
                        </div>

                        <div class="pt-4 bg-gray-800/50 -mx-8 px-8 py-6 border-t border-gray-800">
                            <span
                                class="text-gray-400 text-sm block mb-2 uppercase tracking-wider font-semibold">Estimasi
                                Angsuran</span>
                            <div class="flex items-baseline">
                                <span class="text-4xl font-extrabold text-white tracking-tight">Rp
                                    {{ number_format($monthlyInstallment, 0, ',', '.') }}</span>
                                <span class="text-gray-400 ml-2">/bln</span>
                            </div>
                        </div>
                    </div>

                    <!-- Desktop Only Submit -->
                    <div class="hidden lg:block mt-8">
                        <button type="button" wire:click="submit"
                            class="w-full flex justify-center py-4 px-4 border border-transparent rounded-xl shadow-[0_0_20px_rgba(230,0,18,0.3)] text-lg font-bold text-white bg-primary hover:bg-red-700 focus:outline-none transition-all transform hover:scale-[1.02]">
                            Ajukan via WhatsApp
                        </button>
                    </div>

                    <p class="mt-6 text-xs text-gray-500 text-center leading-relaxed">
                        * Simulasi ini bersifat estimasi. Harga & suku bunga aktual dapat menyesuaikan kebijakan leasing
                        yang berlaku di bulan ini.
                    </p>
                </div>

                <!-- Background Decoration -->
                <div
                    class="absolute -top-32 -right-32 w-64 h-64 bg-primary rounded-full mix-blend-screen filter blur-[80px] opacity-30 pointer-events-none">
                </div>
            </div>
        </div>
    </div>
</div>