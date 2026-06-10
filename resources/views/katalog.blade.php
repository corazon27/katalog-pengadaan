@extends('layouts.frontend')

@section('seo_title', 'Katalog Produk Pengadaan | PT. Mitra Pengadaan Nusantara')
@section('seo_description', 'Telusuri katalog lengkap komoditas pengadaan PT. Mitra Pengadaan Nusantara — perangkat IT,
furnitur kantor, ATK, dan logistik operasional. Tersedia kode SKU, spesifikasi teknis, dan fitur cetak SPH untuk
keperluan instansi.')

@section('content')

{{-- ============================================================
     PAGE HEADER
============================================================ --}}
<section class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-10">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-[12px] text-slate-400 mb-6" aria-label="Breadcrumb">
            <a href="/" class="hover:text-slate-600 transition-colors">Beranda</a>
            <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-slate-600 font-medium">Katalog Produk</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-end">
            <div>
                <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-3">Katalog Komoditas</p>
                <h1 class="text-3xl lg:text-4xl font-medium text-slate-900 tracking-tight leading-snug mb-4">
                    Telusuri produk &amp; komoditas pengadaan
                </h1>
                <p class="text-[15px] text-slate-500 leading-relaxed max-w-lg">
                    Pencarian produk terintegrasi dengan kode SKU resmi. Setiap produk dilengkapi spesifikasi teknis dan
                    fitur cetak Surat Penawaran Harga (SPH) langsung dari halaman ini.
                </p>
            </div>
            <div class="lg:text-right">
                <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20produk%20yang%20tidak%20tersedia%20di%20katalog%20online."
                    target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-[13px] font-medium bg-brand-600 text-white rounded-lg hover:bg-brand-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    Produk Tidak Ada di Katalog?
                </a>
            </div>
        </div>
    </div>
</section>


{{-- ============================================================
     KONTEN UTAMA: SIDEBAR + GRID PRODUK
============================================================ --}}
<section class="bg-slate-50 py-10">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">


            {{-- ========================================
                 SIDEBAR: SEARCH + FILTER
            ======================================== --}}
            <aside class="space-y-4 lg:sticky lg:top-20 h-fit" aria-label="Filter Produk">
                <form action="{{ route('katalog.index') }}" method="GET" class="space-y-4">

                    {{-- Live Search --}}
                    <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-3 relative"
                        x-data="meiliSearchEngine()">

                        <label for="search"
                            class="text-[11px] font-medium text-slate-500 uppercase tracking-widest block">
                            Cari Produk / SKU
                        </label>

                        <div class="relative">
                            <div class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" name="search" id="search" x-model="query"
                                @input.debounce.200ms="performSearch()" @keydown.escape="clearSearch()"
                                value="{{ request('search') }}" placeholder="Nama produk atau kode SKU..."
                                class="w-full pl-10 pr-9 py-2.5 text-[13px] bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:border-brand-400 focus:bg-white text-slate-800 transition-colors placeholder:text-slate-400"
                                autocomplete="off">

                            {{-- Loading spinner --}}
                            <div x-show="isLoading" class="absolute right-3 top-2.5" style="display:none;">
                                <svg class="animate-spin h-4 w-4 text-brand-600" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4" />
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                                </svg>
                            </div>

                            {{-- Clear button --}}
                            <button type="button" x-show="query.length > 0 && !isLoading" @click="clearSearch()"
                                class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 transition"
                                title="Hapus pencarian" style="display:none;">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        {{-- Dropdown hasil live search --}}
                        <div x-show="query.length >= 2 && results.length > 0" @click.away="clearSearch()"
                            class="absolute left-0 right-0 top-full z-50 mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-72 overflow-y-auto divide-y divide-slate-100"
                            style="display:none;">
                            <template x-for="(product, index) in results" :key="index">
                                <a :href="product.url"
                                    class="flex items-center gap-3 px-4 py-3 hover:bg-slate-50 transition-colors">
                                    <img :src="product.image ? (product.image.startsWith('http') ? product.image : '/storage/' + product.image) : '/images/no-image.jpg'"
                                        class="w-9 h-9 object-cover rounded-lg bg-slate-100 flex-shrink-0 border border-slate-100"
                                        alt="" loading="lazy">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-[13px] font-medium text-slate-900 truncate" Richmond
                                            x-text="product.name"></p>
                                        <p class="text-[11px] text-slate-400 mt-0.5 font-mono truncate">
                                            <span x-text="'SKU: ' + product.sku"></span>
                                            <span x-show="product.brand"> &middot; <span
                                                    x-text="product.brand"></span></span>
                                        </p>
                                    </div>
                                </a>
                            </template>
                        </div>

                        {{-- Empty state live search --}}
                        <div x-show="query.length >= 2 && results.length === 0 && !isLoading"
                            class="absolute left-0 right-0 top-full z-50 mt-1 bg-white border border-slate-200 rounded-xl shadow-lg px-4 py-4 text-center"
                            style="display:none;">
                            <p class="text-[12px] text-slate-500">Produk tidak ditemukan.</p>
                            <p class="text-[11px] text-slate-400 mt-1">Tekan Enter untuk pencarian lengkap.</p>
                        </div>
                    </div>

                    {{-- Filter Kategori --}}
                    <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-3">
                        <span class="text-[11px] font-medium text-slate-500 uppercase tracking-widest block">
                            Kategori Komoditas
                        </span>
                        <div class="space-y-1 max-h-60 overflow-y-auto hide-scrollbar">
                            <label
                                class="flex items-center gap-3 py-1.5 px-2 rounded-lg hover:bg-slate-50 cursor-pointer group transition-colors">
                                <input type="radio" name="category" value="" @checked(request('category')=='' )
                                    onchange="this.form.submit()"
                                    class="text-brand-600 focus:ring-brand-400 border-slate-300 flex-shrink-0">
                                <span
                                    class="text-[13px] text-slate-600 group-hover:text-slate-900 transition-colors">Semua
                                    Komoditas</span>
                            </label>
                            @foreach($categories as $cat)
                            <label
                                class="flex items-center gap-3 py-1.5 px-2 rounded-lg hover:bg-slate-50 cursor-pointer group transition-colors">
                                <input type="radio" name="category" value="{{ $cat->id }}"
                                    @checked(request('category')==$cat->id)
                                onchange="this.form.submit()"
                                class="text-brand-600 focus:ring-brand-400 border-slate-300 flex-shrink-0">
                                <span
                                    class="text-[13px] text-slate-600 group-hover:text-slate-900 transition-colors">{{ $cat->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Tombol cari --}}
                    <button type="submit"
                        class="w-full py-2.5 text-[13px] font-medium bg-brand-600 text-white rounded-lg hover:bg-brand-800 transition-colors">
                        Terapkan Filter
                    </button>

                    {{-- Reset filter --}}
                    @if(request('search') || request('category'))
                    <a href="{{ route('katalog.index') }}"
                        class="block w-full py-2.5 text-[13px] font-medium text-slate-600 text-center border border-slate-200 bg-white rounded-lg hover:bg-slate-50 transition-colors">
                        Reset Filter
                    </a>
                    @endif

                </form>

                {{-- Info box --}}
                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <p class="text-[11px] font-medium text-slate-500 uppercase tracking-widest mb-3">Butuh Bantuan?</p>
                    <p class="text-[12px] text-slate-500 leading-relaxed mb-3">Tidak menemukan produk yang Anda cari?
                        Sampaikan kebutuhan spesifikasi teknis kepada tim kami.</p>
                    <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20produk%20di%20luar%20katalog."
                        target="_blank" rel="noopener noreferrer"
                        class="flex items-center gap-2 text-[12px] font-medium text-brand-600 hover:text-brand-800 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                        Konsultasikan via WhatsApp
                    </a>
                </div>
            </aside>


            {{-- ========================================
                 MAIN CONTENT: PRODUCT GRID
            ======================================== --}}
            <main id="main-content" class="lg:col-span-3 space-y-6" aria-label="Daftar Produk">

                {{-- Status bar --}}
                <div class="flex items-center justify-between bg-white border border-slate-200 rounded-xl px-5 py-3">
                    <p class="text-[13px] text-slate-500">
                        Menampilkan
                        <span
                            class="font-medium text-slate-800">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</span>
                        dari
                        <span class="font-medium text-slate-800">{{ $products->total() }}</span>
                        produk
                    </p>
                    @if(request('search') || request('category'))
                    <span
                        class="inline-flex items-center gap-1.5 text-[11px] font-medium text-brand-700 bg-brand-50 border border-brand-100 px-2.5 py-1 rounded-lg">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L13 10.414V15a1 1 0 01-.553.894l-4 2A1 1 0 017 17v-6.586L3.293 6.707A1 1 0 013 6V3z"
                                clip-rule="evenodd" />
                        </svg>
                        Filter aktif
                    </span>
                    @endif
                </div>

                {{-- Empty state --}}
                @if($products->isEmpty())
                <div class="bg-white border border-slate-200 rounded-xl p-14 text-center">
                    <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="text-[15px] font-medium text-slate-800 mb-2">Produk tidak ditemukan</h3>
                    <p class="text-[13px] text-slate-500 max-w-sm mx-auto leading-relaxed mb-5">Kata kunci atau kategori
                        yang Anda pilih belum tersedia di katalog. Coba ubah filter atau hubungi tim kami untuk
                        pengecekan stok.</p>
                    <div class="flex items-center justify-center gap-3 flex-wrap">
                        <a href="{{ route('katalog.index') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 text-[13px] font-medium border border-slate-200 text-slate-700 rounded-lg hover:bg-slate-50 transition-colors">
                            Reset semua filter
                        </a>
                        <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20tidak%20menemukan%20produk%20yang%20saya%20cari%20di%20katalog."
                            target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-4 py-2 text-[13px] font-medium bg-brand-600 text-white rounded-lg hover:bg-brand-800 transition-colors">
                            Tanya via WhatsApp
                        </a>
                    </div>
                </div>

                @else

                {{-- Product Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach($products as $product)
                    @php
                    $coverImage = $product->images->where('is_primary', true)->first()
                    ?? $product->images->first();
                    @endphp
                    <article aria-labelledby="product-{{ $product->id }}"
                        class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all flex flex-col group">

                        {{-- Gambar --}}
                        <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden border-b border-slate-100">
                            @if($coverImage)
                            <picture>
                                @if($coverImage->image_path_avif)
                                <source srcset="{{ asset('storage/' . $coverImage->image_path_avif) }}"
                                    type="image/avif">
                                @endif
                                <source srcset="{{ asset('storage/' . $coverImage->image_path) }}" type="image/webp">
                                <img src="{{ asset('storage/' . $coverImage->image_path) }}"
                                    alt="Foto produk {{ $product->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                    loading="lazy">
                            </picture>
                            @else
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span
                                    class="text-[11px] font-medium text-slate-400 uppercase tracking-widest text-center px-4">
                                    {{ $product->brand ?? 'Foto Belum Tersedia' }}
                                </span>
                            </div>
                            @endif

                            {{-- Badge SKU --}}
                            <span
                                class="absolute top-3 left-3 text-[10px] font-mono font-medium text-slate-700 bg-white/90 backdrop-blur-sm border border-slate-200 px-2 py-0.5 rounded">
                                SKU: {{ $product->sku }}
                            </span>

                            {{-- Badge tersedia --}}
                            <span
                                class="absolute top-3 right-3 text-[10px] font-medium text-emerald-700 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded">
                                Tersedia
                            </span>
                        </div>

                        {{-- Konten kartu --}}
                        <div class="p-5 flex flex-col flex-grow">
                            <p class="text-[10px] font-medium text-brand-600 uppercase tracking-widest mb-1.5">
                                {{ $product->category->name ?? 'Umum' }}
                            </p>
                            <h2 id="product-{{ $product->id }}"
                                class="text-[14px] font-medium text-slate-900 leading-snug line-clamp-2 mb-2 group-hover:text-brand-600 transition-colors">
                                <a href="{{ route('katalog.show', $product->slug) }}"
                                    class="focus:outline-none focus:underline">
                                    {{ $product->name }}
                                </a>
                            </h2>
                            <p class="text-[12px] text-slate-500 leading-relaxed line-clamp-2 flex-grow">
                                {{ $product->short_description }}
                            </p>

                            {{-- Action buttons --}}
                            <div class="mt-5 pt-4 border-t border-slate-100 grid grid-cols-3 gap-2">

                                {{-- Lihat detail --}}
                                <a href="{{ route('katalog.show', $product->slug) }}"
                                    class="flex items-center justify-center gap-1.5 py-2 text-[12px] font-medium text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50 hover:border-slate-300 transition-colors"
                                    title="Lihat detail produk">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Detail
                                </a>

                                {{-- Cetak SPH --}}
                                <a href="{{ route('katalog.download-sph', $product->slug) }}" target="_blank"
                                    rel="noopener" onclick="event.stopPropagation();"
                                    class="flex items-center justify-center gap-1.5 py-2 text-[12px] font-medium text-slate-700 bg-slate-100 border border-slate-200 rounded-lg hover:bg-slate-200 transition-colors"
                                    title="Unduh SPH produk ini">
                                    <svg class="w-3.5 h-3.5 text-brand-600" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    SPH
                                </a>

                                {{-- Minta penawaran WA --}}
                                <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20meminta%20Surat%20Penawaran%20Harga%20untuk%20produk%20berikut%3A%0A%0ANama%3A%20{{ urlencode($product->name) }}%0ASKU%3A%20{{ $product->sku }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="flex items-center justify-center gap-1.5 py-2 text-[12px] font-medium text-white bg-brand-600 rounded-lg hover:bg-brand-800 transition-colors"
                                    aria-label="Minta penawaran untuk {{ $product->name }}">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                                        <path
                                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371 0-.57 0-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-4.255.949L3 3l1.395 4.126A9.869 9.869 0 003 12c0 5.514 4.486 10 10 10s10-4.486 10-10S17.514 2 12 2h-.004z" />
                                    </svg>
                                    Minta SPH
                                </a>

                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="pt-2">
                    {{ $products->links() }}
                </div>

                @endif
            </main>

        </div>
    </div>
</section>


{{-- ============================================================
     SCHEMA.ORG STRUCTURED DATA
============================================================ --}}
@php
$schemaProducts = $products->take(5)->map(function($product, $index) {
return [
'@type' => 'ListItem',
'position' => $index + 1,
'item' => [
'@type' => 'Product',
'name' => $product->name,
'identifier' => $product->sku,
'url' => route('katalog.show', $product->slug),
],
];
})->toArray();
@endphp

<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "ItemList",
    "name": "Katalog Komoditas Pengadaan Resmi — PT. Mitra Pengadaan Nusantara",
    "description": "Daftar produk pengadaan perangkat IT, furnitur kantor, ATK, dan logistik operasional resmi PT. Mitra Pengadaan Nusantara.",
    "url": "{{ url()->current() }}",
    "numberOfItems": {
        {
            $products - > total()
        }
    },
    "itemListElement": {
        !!json_encode($schemaProducts, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!
    }
}
</script>


{{-- ============================================================
     ALPINE.JS — LIVE SEARCH ENGINE (DATABASE ADAPTIVE)
============================================================ --}}
@push('scripts')
<script>
function meiliSearchEngine() {
    return {
        query: '{{ request("search") }}',
        results: [],
        isLoading: false,

        performSearch() {
            if (this.query.length < 2) {
                this.results = [];
                return;
            }
            this.isLoading = true;

            // Mengarah ke API internal pencarian database
            fetch(`/api/products/search?q=${encodeURIComponent(this.query)}`)
                .then(r => r.json())
                .then(data => {
                    // PERBAIKAN: Meilisearch mengembalikan format .hits, sedangkan Database mengembalikan array langsung atau .data (jika paginated)
                    this.results = data.hits ?? data.data ?? data;
                    this.isLoading = false;
                })
                .catch(() => {
                    this.isLoading = false;
                });
        },

        clearSearch() {
            this.query = '';
            this.results = [];
        }
    };
}
</script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endpush

@endsection