<x-app-layout>
    @section('header_title', 'Ubah Kategori KBLI')

    <div class="max-w-3xl mx-auto space-y-6">

        <div class="flex items-center justify-between">
            <a href="{{ route('categories.index') }}"
                class="inline-flex items-center text-sm font-semibold text-gray-600 hover:text-gray-900 transition gap-1">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-lg font-bold text-gray-900">Formulir Ubah Klasifikasi KBLI / Sektor Barang</h3>
                <p class="text-xs text-gray-500 mt-0.5">Pastikan nama kategori tetap unik untuk menghindari tumpang
                    tindih kelompok produk pengadaan.</p>
            </div>

            <form action="{{ route('categories.update', $category->id) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <div class="space-y-2">
                    <label for="name" class="block text-sm font-semibold text-gray-800">Nama Kategori Sektor</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}"
                        placeholder="Contoh: Perdagangan Besar Alat Tulis dan Gambar"
                        class="w-full px-4 py-2.5 rounded-xl border @error('name') border-rose-500 bg-rose-50/30 @else border-gray-200 @enderror focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-sm text-gray-900 placeholder-gray-400 font-medium"
                        required autofocus>
                    @error('name')
                    <p class="text-xs font-medium text-rose-600 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="slug" class="block text-sm font-semibold text-gray-800">Mekanisme Slug URL <span
                            class="text-xs font-normal text-gray-400">(Dihasilkan Otomatis)</span></label>
                    <div
                        class="flex items-center w-full rounded-xl border border-gray-200 bg-gray-50 overflow-hidden focus-within:ring-2 focus-within:ring-blue-100 focus-within:border-blue-500 transition">
                        <span class="pl-4 pr-1 py-2.5 text-sm font-mono text-gray-400 select-none">katalog/</span>
                        <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug) }}"
                            placeholder="akan-terisi-otomatis"
                            class="flex-1 w-full border-none bg-transparent py-2.5 pl-0 pr-4 text-sm font-mono text-gray-500 cursor-not-allowed focus:ring-0"
                            readonly>
                    </div>
                    <p class="text-xs text-gray-400">Jalur tautan ramah mesin pencari (SEO) untuk mengelompokkan produk
                        di halaman depan website.</p>
                </div>

                <div class="space-y-2">
                    <label for="description" class="block text-sm font-semibold text-gray-800">Deskripsi / Catatan
                        Lingkup KBLI <span class="text-xs font-normal text-gray-400">(Opsional)</span></label>
                    <textarea name="description" id="description" rows="4"
                        placeholder="Masukkan catatan cakupan komoditas barang, misalnya: Mencakup bidang usaha perdagangan pena, kertas, buku gambar, penggaris, dan perlengkapan kantor lainnya..."
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-sm text-gray-900 placeholder-gray-400 font-medium resize-none">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="flex items-center justify-end pt-5 border-t border-gray-100">
                    <a href="{{ route('categories.index') }}"
                        class="inline-flex items-center justify-center px-5 py-2.5 mr-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition duration-150">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition duration-150">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');

    nameInput.addEventListener('input', function() {
        let text = this.value;

        // Konversi otomatis teks nama input menjadi slug format
        let slug = text.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');

        slugInput.value = slug;
    });
    </script>
</x-app-layout>