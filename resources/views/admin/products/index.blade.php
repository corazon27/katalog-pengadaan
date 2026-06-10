<x-app-layout>
    <div class="container mx-auto px-4 py-6">

        {{-- HEADER & TOMBOL TAMBAH --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Katalog Produk Pengadaan</h1>
                <p class="text-sm text-gray-600">Manajemen daftar komoditas barang dan spesifikasi teknik untuk
                    kebutuhan
                    tender/order.</p>
            </div>
            <div>
                <a href="{{ route('products.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm transition duration-150 ease-in-out">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Produk Baru
                </a>
            </div>
        </div>

        {{-- NOTIFIKASI SUKSES / ERROR --}}
        @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-lg shadow-sm">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z">
                    </path>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
        @endif

        {{-- FILTER PENCARIAN (SKU & NAMA) --}}
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
            <form action="{{ route('products.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
                <div class="flex-1 w-full">
                    <label for="search"
                        class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-2">Cari
                        Produk</label>
                    <div class="relative">
                        <input type="text" name="search" id="search" value="{{ request('search') }}"
                            placeholder="Masukkan nama barang atau kode SKU..."
                            class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="flex gap-2 w-full md:w-auto">
                    <button type="submit"
                        class="w-full md:w-auto px-5 py-2 bg-gray-800 hover:bg-gray-900 text-white font-medium rounded-lg text-sm transition">
                        Filter
                    </button>
                    @if(request('search'))
                    <a href="{{ route('products.index') }}"
                        class="w-full md:w-auto px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-center font-medium rounded-lg text-sm transition">
                        Reset
                    </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- TABEL DATA KATALOG --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-gray-50 border-b border-gray-100 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <th class="px-6 py-4 text-center w-24">Sampul</th>
                            <th class="px-6 py-4">Informasi Produk</th>
                            <th class="px-6 py-4">Kategori Sektor</th>
                            <th class="px-6 py-4 text-center w-32">Status Katalog</th>
                            <th class="px-6 py-4 text-center w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                        @forelse($products as $product)
                        <tr class="hover:bg-gray-50/70 transition">
                            {{-- FOTO UTAMA PRODUK --}}
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @php
                                $primaryImage = $product->images->first();
                                @endphp
                                @if($primaryImage)
                                <img src="{{ asset('storage/' . $primaryImage->image_path) }}"
                                    alt="{{ $product->name }}"
                                    class="w-14 h-14 object-cover rounded-lg border border-gray-100 shadow-sm mx-auto">
                                @else
                                <div
                                    class="w-14 h-14 bg-gray-100 rounded-lg flex items-center justify-center border border-gray-200 mx-auto">
                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 002-2H4a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                @endif
                            </td>

                            {{-- DETAIL IDENTITAS (NAMA, SKU, BRAND) --}}
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900 text-base mb-0.5">{{ $product->name }}</div>
                                <div class="flex flex-wrap gap-x-3 gap-y-1 items-center text-xs text-gray-500">
                                    <span
                                        class="font-mono bg-gray-100 text-gray-700 px-2 py-0.5 rounded border border-gray-200">
                                        SKU: {{ $product->sku }}
                                    </span>
                                    @if($product->brand)
                                    <span class="text-gray-600">
                                        Merk: <strong class="text-gray-800">{{ $product->brand }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </td>

                            {{-- RELASI KATEGORI --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="px-3 py-1 bg-blue-50 text-blue-700 font-medium rounded-full text-xs border border-blue-100">
                                    {{ $product->category->name }}
                                </span>
                            </td>

                            {{-- STATUS AKTIF (TAYANG / ARSIP) --}}
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($product->is_active)
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-green-100 text-green-800">
                                    <span class="w-1.5 h-1.5 mr-1.5 bg-green-500 rounded-full"></span>
                                    Aktif / Tayang
                                </span>
                                @else
                                <span
                                    class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-amber-100 text-amber-800">
                                    <span class="w-1.5 h-1.5 mr-1.5 bg-amber-500 rounded-full"></span>
                                    Diarsipkan
                                </span>
                                @endif
                            </td>

                            {{-- ACTION BUTTONS (EDIT & HAPUS SOFT-DELETE) --}}
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('products.edit', $product->id) }}"
                                        class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition"
                                        title="Edit Spesifikasi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                    </a>

                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin mengarsipkan produk ini dari katalog utama?');"
                                        class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition"
                                            title="Arsipkan Barang">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                    </path>
                                </svg>
                                <span class="text-base font-medium block mb-1">Belum Ada Data Produk</span>
                                @if(request('search'))
                                Tidak ada produk yang cocok dengan kata kunci "{{ request('search') }}".
                                @else
                                Silakan klik tombol "Tambah Produk Baru" untuk mengisi katalog pengadaan.
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION LINK (STANDAR BEST PRACTICE) --}}
            @if($products->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                {{ $products->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>