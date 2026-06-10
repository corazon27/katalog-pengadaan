<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-6">

        {{-- NAVIGASI KEMBALI --}}
        <div class="mb-6">
            <a href="{{ route('products.index') }}"
                class="inline-flex items-center text-sm font-semibold text-gray-600 hover:text-gray-900 transition gap-1">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Katalog
            </a>
        </div>

        {{-- KARTU FORM UTAMA --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-lg font-bold text-gray-900">Formulir Tambah Komoditas Barang</h3>
                <p class="text-xs text-gray-500 mt-0.5">Sistem disesuaikan khusus tanpa komponen harga & stok fisik
                    untuk kebutuhan negosiasi tender partai besar.</p>
            </div>

            {{-- WAJIB ENCTYPE UNTUK MULTI-UPLOAD FOTO --}}
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data"
                class="p-6 space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- INPUT 1: NAMA PRODUK --}}
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-semibold text-gray-800">Nama Produk / Barang</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            placeholder="Contoh: Meja Rapat Kayu Jati Oval"
                            class="w-full px-4 py-2.5 rounded-xl border @error('name') border-rose-500 bg-rose-50/30 @else border-gray-200 @enderror focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-sm font-medium"
                            required autofocus>
                        @error('name')
                        <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- INPUT 2: KODE SKU (INTERNAL IDENTIFIER) --}}
                    <div class="space-y-2">
                        <label for="sku" class="block text-sm font-semibold text-gray-800">Kode Unik SKU</label>
                        <input type="text" name="sku" id="sku" value="{{ old('sku') }}"
                            placeholder="Contoh: FUR-MJA-JATIOVL"
                            class="w-full px-4 py-2.5 rounded-xl border @error('sku') border-rose-500 bg-rose-50/30 @else border-gray-200 @enderror focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-sm font-mono font-medium uppercase"
                            required>
                        @error('sku')
                        <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- INPUT 3: SLUG URL (OTOMATIS) --}}
                    <div class="space-y-2">
                        <label for="slug" class="block text-sm font-semibold text-gray-800">Mekanisme Tautan Slug <span
                                class="text-xs font-normal text-gray-400">(Otomatis)</span></label>
                        <div
                            class="flex items-center w-full rounded-xl border border-gray-200 bg-gray-50 overflow-hidden focus-within:ring-2 focus-within:ring-blue-100 focus-within:border-blue-500 transition">
                            <span class="pl-4 pr-1 py-2.5 text-sm font-mono text-gray-400 select-none">produk/</span>
                            <input type="text" id="slug" name="slug" value="{{ old('slug') }}"
                                placeholder="terisi-otomatis"
                                class="flex-1 w-full border-none bg-transparent py-2.5 pl-0 pr-4 text-sm font-mono text-gray-500 cursor-not-allowed focus:ring-0"
                                readonly>
                        </div>
                    </div>

                    {{-- INPUT 4: PILIHAN KATEGORI SEKTOR --}}
                    <div class="space-y-2">
                        <label for="category_id" class="block text-sm font-semibold text-gray-800">Kategori Sektor
                            KBLI</label>
                        <select name="category_id" id="category_id"
                            class="w-full px-4 py-2.5 rounded-xl border @error('category_id') border-rose-500 @else border-gray-200 @enderror focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-sm font-medium bg-white"
                            required>
                            <option value="" disabled selected>-- Pilih Sektor Klasifikasi --</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id')
                        <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- INPUT 5: MERK / BRAND --}}
                    <div class="space-y-2">
                        <label for="brand" class="block text-sm font-semibold text-gray-800">Merk / Pabrikan <span
                                class="text-xs font-normal text-gray-400">(Opsional)</span></label>
                        <input type="text" name="brand" id="brand" value="{{ old('brand') }}"
                            placeholder="Contoh: Chitose, Epson, Custom, dll."
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-sm font-medium">
                    </div>

                    {{-- INPUT 6: STATUS TAYANG KATALOG --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-800">Status Publikasi</label>
                        <div class="pt-2">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" class="sr-only peer" checked>
                                <div
                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-100 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600 relative">
                                </div>
                                <span class="ml-3 text-sm font-medium text-gray-700">Langsung tayangkan di katalog
                                    depan</span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- INPUT 7: DESKRIPSI SINGKAT RINGKASAN --}}
                <div class="space-y-2">
                    <label for="short_description" class="block text-sm font-semibold text-gray-800">Deskripsi Singkat /
                        Ringkasan Produk</label>
                    <input type="text" name="short_description" id="short_description"
                        value="{{ old('short_description') }}"
                        placeholder="Masukkan ringkasan 1 baris untuk penayangan cepat di halaman list depan website..."
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-sm font-medium">
                </div>

                {{-- INPUT 8: SPESIFIKASI TEKNIS DETAIL --}}
                <div class="space-y-2">
                    <label for="specification" class="block text-sm font-semibold text-gray-800">Spesifikasi Teknis
                        Detail</label>
                    <textarea name="specification" id="specification" rows="5"
                        placeholder="Masukkan detail teknis penawaran, misalnya:&#10;- Dimensi: 240cm x 120cm x 75cm&#10;- Material Utama: Kayu Jati Perhutani Grade A&#10;- Lapisan Akhir: Melamine Doff Premium&#10;- Kapasitas Beban: Up to 150 Kg&#10;- Garansi Kerusakan Lapisan: 1 Bulan"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-sm font-medium resize-none">{{ old('specification') }}</textarea>
                </div>

                {{-- INPUT 9: MULTI-IMAGE UPLOAD AREA --}}
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-800">Galeri Foto Produk <span
                            class="text-xs font-normal text-rose-500">(Wajib, Minimal 1 Foto)</span></label>
                    <div class="border-2 border-dashed border-gray-200 hover:border-blue-400 rounded-2xl p-6 text-center transition bg-gray-50/50 relative"
                        id="dropzone">
                        <input type="file" id="image-input" name="images[]" multiple accept="image/*"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required>
                        <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        <p class="text-sm font-semibold text-gray-700">Pilih berkas foto katalog barang Anda</p>
                        <p class="text-xs text-gray-400 mt-1">Mendukung format PNG, JPG, JPEG, atau WEBP (Maksimal 2MB
                            per file). Gambar urutan pertama otomatis menjadi cover utama.</p>
                    </div>
                    @error('images')
                    <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p>
                    @enderror

                    {{-- AREA CONTAINER UNTUK LIVE PREVIEW GAMBAR JAVASCRIPT --}}
                    <div id="preview-container" class="grid grid-cols-3 sm:grid-cols-5 gap-4 pt-3"></div>
                </div>

                {{-- TOMBOL SUBMIT BERDAMPINGAN AMAN --}}
                <div class="flex items-center justify-end pt-5 border-t border-gray-100">
                    <a href="{{ route('products.index') }}"
                        class="inline-flex items-center justify-center px-5 py-2.5 mr-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition duration-150">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm transition duration-150">
                        Simpan ke Katalog
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- SCRIPT INTERAKTIF FRONTEND --}}
    <script>
    // 1. LOGIKA GENERATE SLUG OTOMATIS DARI NAMA BARANG
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');

    nameInput.addEventListener('input', function() {
        let text = this.value;
        let slug = text.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
        slugInput.value = slug;
    });
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const imageInput = document.getElementById('image-input');
        const previewContainer = document.getElementById('preview-container');

        // Objek global untuk menyimpan antrean file aktif
        let selectedFiles = new DataTransfer();

        // Tangani event saat file dipilih lewat file explorer
        imageInput.addEventListener('change', function(e) {
            handleFiles(this.files);
        });

        function handleFiles(files) {
            // Ambil file yang baru dipilih, masukkan ke dalam objek DataTransfer global
            for (let i = 0; i < files.length; i++) {
                selectedFiles.items.add(files[i]);
            }

            // Sinkronisasikan kembali input file asli dengan data terbaru kita
            imageInput.files = selectedFiles.files;

            // Render ulang tampilan kotak preview di layar
            renderPreviews();
        }

        function renderPreviews() {
            // Bersihkan kontainer preview terlebih dahulu agar tidak menumpuk ganda
            previewContainer.innerHTML = '';

            const filesArray = Array.from(selectedFiles.files);

            filesArray.forEach((file, index) => {
                const reader = new FileReader();

                reader.onload = function(e) {
                    // Membuat elemen wrapper kotak preview
                    const wrapper = document.createElement('div');
                    wrapper.className =
                        'relative group aspect-square border rounded-lg overflow-hidden bg-gray-100 shadow-sm';

                    // Isi template kotak preview beserta tombol hapus bertanda silang (X)
                    wrapper.innerHTML = `
                    <img src="${e.target.result}" class="w-full h-full object-cover" alt="Preview">
                    
                    ${index === 0 ? '<span class="absolute top-2 left-2 bg-blue-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded shadow">COVER</span>' : ''}
                    
                    <button type="button" data-index="${index}" class="btn-remove-preview absolute top-2 right-2 bg-red-600 hover:bg-red-700 text-white rounded-full p-1 shadow transition opacity-90 group-hover:opacity-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                `;

                    previewContainer.appendChild(wrapper);
                };

                reader.readAsDataURL(file);
            });
        }

        // Tangani aksi klik tombol hapus menggunakan Event Delegation
        previewContainer.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.btn-remove-preview');
            if (!removeBtn) return;

            // Ambil indeks file yang ingin dibuang
            const indexToRemove = parseInt(removeBtn.getAttribute('data-index'));

            // Buat penampung baru untuk menyaring file yang tersisa
            const updatedDataTransfer = new DataTransfer();
            const currentFiles = selectedFiles.files;

            for (let i = 0; i < currentFiles.length; i++) {
                if (i !== indexToRemove) {
                    updatedDataTransfer.items.add(currentFiles[i]);
                }
            }

            // Terapkan data baru yang sudah bersih ke objek utama dan input HTML
            selectedFiles = updatedDataTransfer;
            imageInput.files = selectedFiles.files;

            // Render ulang tampilan galeri preview agar posisinya bergeser naik
            renderPreviews();
        });
    });
    </script>
</x-app-layout>