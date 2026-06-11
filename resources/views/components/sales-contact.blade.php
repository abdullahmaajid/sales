<div class="bg-gray-900 rounded-2xl p-6 text-white text-center mt-12 mb-8 shadow-xl">
    <div class="w-20 h-20 bg-gradient-to-br from-primary to-red-400 rounded-full flex items-center justify-center text-white font-bold text-3xl mx-auto shadow-lg shadow-red-500/30 mb-4">
        {{ strtoupper(substr($siteSettings['sales_name'] ?? 'S', 0, 1)) }}
    </div>
    <h3 class="text-xl font-bold">{{ $siteSettings['sales_name'] ?? 'Sales Executive' }}</h3>
    <p class="text-primary font-medium text-sm">{{ $siteSettings['sales_title'] ?? 'Senior Sales Executive' }}</p>
    <p class="text-gray-400 text-sm mt-3 mb-6">{{ $siteSettings['sales_description'] ?? 'Saya siap membantu untuk menemukan pilihan mobil Daihatsu yang paling tepat sesuai kebutuhan Anda.' }}</p>
    
    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <a href="https://wa.me/{{ $siteSettings['sales_wa_number'] ?? '6285227888956' }}?text={{ urlencode('Halo ' . ($siteSettings['sales_name'] ?? 'Sales') . ', saya ingin bertanya tentang mobil Daihatsu') }}" target="_blank" class="bg-[#25D366] hover:bg-[#128C7E] text-white px-6 py-3 rounded-lg font-bold flex items-center justify-center gap-2 transition-all shadow-lg hover:shadow-green-500/30">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.082 21.166h-.012c-1.802 0-3.568-.484-5.115-1.401l-5.694 1.494 1.521-5.55c-1.006-1.571-1.536-3.407-1.536-5.289 0-5.513 4.488-10.003 10.005-10.003 2.67 0 5.179 1.04 7.066 2.93 1.886 1.889 2.926 4.398 2.926 7.07.001 5.515-4.487 10.006-10.001 10.006h-.001l-.153.003z"/></svg>
            WhatsApp Sekarang
        </a>
        <a href="{{ route('simulasi') }}" class="bg-white text-gray-900 px-6 py-3 rounded-lg font-bold flex items-center justify-center gap-2 hover:bg-gray-100 transition-all">
            Simulasi Kredit
        </a>
    </div>
</div>
