<x-app-layout>
    @section('header_title', 'Ringkasan Utama')

    <div class="space-y-6">
        <div
            class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Selamat Datang Kembali, {{ Auth::user()->name }}!</h1>
                <p class="text-sm text-gray-500 mt-1">Berikut adalah status ringkas katalog produk dan permintaan
                    pengadaan barang usaha Anda hari ini.</p>
            </div>
            <div
                class="mt-4 md:mt-0 px-4 py-2 bg-blue-50 text-blue-700 font-semibold rounded-xl text-sm border border-blue-100">
                Log Terakhir: {{ now()->format('d M Y') }}
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Total Produk</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-1">1,240</h3>
                    <p class="text-xs text-green-600 font-medium mt-1">▲ 12 item baru minggu ini</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Kategori Barang</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-1">18</h3>
                    <p class="text-xs text-gray-500 font-medium mt-1">Tersedia di halaman publik</p>
                </div>
                <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">Permintaan Baru (RFQ)</p>
                    <h3 class="text-3xl font-bold text-gray-900 mt-1">5</h3>
                    <p class="text-xs text-amber-600 font-medium mt-1">● Perlu tindak lanjut segera</p>
                </div>
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-slate-900 text-slate-300 p-6 rounded-2xl shadow-sm border border-slate-800">
            <h4 class="text-white font-bold text-base mb-2">Panduan Cepat Kelola Katalog:</h4>
            <ul class="list-disc list-inside space-y-1 text-sm text-slate-400">
                <li>Gunakan format SKU yang konsisten (contoh: <code
                        class="text-blue-400 font-mono">MECH-PUMP-01</code>) untuk memudahkan pencarian instansi
                    pembeli.</li>
                <li>Pastikan file spesifikasi PDF yang diunggah berukuran di bawah 5MB agar mudah diunduh oleh klien.
                </li>
                <li>Periksa menu 'Minta Penawaran' secara berkala untuk merespons prospek email/WhatsApp masuk.</li>
            </ul>
        </div>
    </div>
</x-app-layout>