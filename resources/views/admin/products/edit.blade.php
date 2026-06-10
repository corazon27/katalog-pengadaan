<x-app-layout>
    @section('header_title', 'Ubah Produk Katalog')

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
                <h3 class="text-lg font-bold text-gray-900">Perbarui Spesifikasi Komoditas</h3>
                <p class="text-xs text-gray-500 mt-0.5">ID Produk: <span
                        class="font-mono text-blue-600">#{{ $product->id }}</span> | Terdaftar pada:
                    {{ $product->created_at->format('d M Y') }}</p>
            </div>

            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
                class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- NAMA PRODUK --}}
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-semibold text-gray-800">Nama Produk / Barang</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}"
                            placeholder="Contoh: Meja Rapat Kayu Jati Oval"
                            class="w-full px-4 py-2.5 rounded-xl border @error('name') border-rose-500 bg-rose-50/30 @else border-gray-200 @enderror focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-sm font-semibold"
                            required>
                        @error('name') <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- KODE SKU --}}
                    <div class="space-y-2">
                        <label for="sku" class="block text-sm font-semibold text-gray-800">Kode Unik SKU</label>
                        <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}"
                            placeholder="KODE-BARANG-01"
                            class="w-full px-4 py-2.5 rounded-xl border @error('sku') border-rose-500 bg-rose-50/30 @else border-gray-200 @enderror focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-sm font-mono font-bold uppercase">
                        @error('sku') <p class="text-xs font-medium text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- SLUG (OTOMATIS) --}}
                    <div class="space-y-2">
                        <label for="slug" class="block text-sm font-semibold text-gray-800">Mekanisme Tautan
                            Slug</label>
                        <div
                            class="flex items-center w-full rounded-xl border border-gray-200 bg-gray-50 overflow-hidden">
                            <span class="pl-4 pr-1 py-2.5 text-sm font-mono text-gray-400 select-none">produk/</span>
                            <input type="text" id="slug" name="slug" value="{{ old('slug', $product->slug) }}"
                                class="flex-1 w-full border-none bg-transparent py-2.5 pl-0 pr-4 text-sm font-mono text-gray-500 cursor-not-allowed focus:ring-0"
                                readonly>
                        </div>
                    </div>

                    {{-- KATEGORI --}}
                    <div class="space-y-2">
                        <label for="category_id" class="block text-sm font-semibold text-gray-800">Kategori Sektor
                            KBLI</label>
                        <select name="category_id" id="category_id"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-sm font-semibold bg-white"
                            required>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ (old('category_id', $product->category_id) == $category->id) ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- BRAND --}}
                    <div class="space-y-2">
                        <label for="brand" class="block text-sm font-semibold text-gray-800">Merk / Pabrikan</label>
                        <input type="text" name="brand" id="brand" value="{{ old('brand', $product->brand) }}"
                            placeholder="Merk produk..."
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-sm font-medium">
                    </div>

                    {{-- STATUS TOGGLE --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-800">Status Publikasi</label>
                        <div class="pt-2">
                            <label class="inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                                    {{ $product->is_active ? 'checked' : '' }}>
                                <div
                                    class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-100 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600 relative">
                                </div>
                                <span class="ml-3 text-sm font-medium text-gray-700">Tampilkan di katalog publik</span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- DESKRIPSI SINGKAT --}}
                <div class="space-y-2">
                    <label for="short_description" class="block text-sm font-semibold text-gray-800">Ringkasan
                        Produk</label>
                    <input type="text" name="short_description" id="short_description"
                        value="{{ old('short_description', $product->short_description) }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-sm font-medium">
                </div>

                {{-- SPESIFIKASI DETAIL --}}
                <div class="space-y-2">
                    <label for="specification" class="block text-sm font-semibold text-gray-800">Spesifikasi Teknis
                        Detail</label>
                    <textarea name="specification" id="specification" rows="5"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition text-sm font-medium resize-none">{{ old('specification', $product->specification) }}</textarea>
                </div>

                {{-- GALERI FOTO EXISTING --}}
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Galeri Foto Saat Ini</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        @foreach($product->images as $image)
                        <div
                            class="relative group bg-gray-50 rounded-xl border border-gray-200 overflow-hidden shadow-sm aspect-square">

                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="Foto Produk"
                                class="w-full h-full object-cover">

                            @if($image->is_primary)
                            <span
                                class="absolute top-2 left-2 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded shadow z-10">
                                SAMPUL
                            </span>
                            @endif

                            <div
                                class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex flex-col items-center justify-center gap-2 p-2 z-20">

                                @if(!$image->is_primary)
                                <button type="button"
                                    onclick="document.getElementById('set-primary-form-{{ $image->id }}').submit()"
                                    class="w-full bg-white hover:bg-blue-50 text-blue-700 text-xs font-medium py-1.5 px-2 rounded-lg transition shadow-sm text-center">
                                    Jadikan Sampul
                                </button>
                                @endif

                                @if(!$image->is_primary)
                                <button type="button"
                                    onclick="if(confirm('Apakah Anda yakin ingin menghapus foto ini secara permanen dari server?')) document.getElementById('delete-image-form-{{ $image->id }}').submit()"
                                    class="w-full bg-red-600 hover:bg-red-700 text-white text-xs font-medium py-1.5 px-2 rounded-lg transition shadow-sm text-center">
                                    Hapus Foto
                                </button>
                                @endif

                            </div> {{-- PENUTUP OVERLAY AKSI --}}
                        </div> {{-- PENUTUP CARD FOTO --}}
                        @endforeach
                    </div>
                </div>

                {{-- TAMBAH FOTO BARU --}}
                <div class="space-y-2 pt-4">
                    <label class="block text-sm font-semibold text-gray-800">Tambah Foto Baru ke Galeri <span
                            class="text-xs font-normal text-gray-400">(Opsional)</span></label>
                    <div class="border-2 border-dashed border-gray-200 hover:border-blue-400 rounded-2xl p-6 text-center transition bg-gray-50/50 relative"
                        id="dropzone">
                        <input type="file" id="image-input" name="images[]" multiple accept="image/*"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                        <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        <p class="text-sm font-semibold text-gray-700">Klik atau seret foto baru di sini</p>
                    </div>

                    <div id="preview-container" class="grid grid-cols-3 sm:grid-cols-5 gap-4 pt-3 text-center">
                        {{-- Tempat Live Preview Foto Baru Muncul --}}
                    </div>
                </div>

                {{-- ACTION BUTTONS --}}
                <div class="flex items-center justify-end pt-6 border-t border-gray-100">
                    <a href="{{ route('products.index') }}"
                        class="inline-flex items-center justify-center px-6 py-2.5 mr-3 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-md transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

            @foreach($product->images as $image)
            @if(!$image->is_primary)
            <form id="set-primary-form-{{ $image->id }}" action="{{ route('products.image.set-primary', $image->id) }}"
                method="POST" class="hidden">
                @csrf
                @method('PATCH')
            </form>
            <form id="delete-image-form-{{ $image->id }}" action="{{ route('products.image.destroy', $image->id) }}"
                method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
            @endif
            @endforeach

        </div>
    </div>

    </script>

    <script>
    // SLUG GENERATOR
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
                    
                    ${index === 0 ? '<span class="absolute top-2 left-2 bg-blue-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded shadow">BARU</span>' : ''}
                    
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