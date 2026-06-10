@extends('layouts.frontend')

{{-- OPTIMASI SEO DINAMIS BERDASARKAN PRODUK --}}
@section('seo_title', $product->name . ' | Spesifikasi Vendor Resmi CV Abadi Jaya Mitra')
@section('seo_description', 'Spesifikasi teknis resmi untuk ' . $product->name . ' (SKU: ' . $product->sku . '). Hubungi
CV Abadi Jaya Mitra untuk permintaan Surat Penawaran Harga (SPH).')

@section('content')

{{-- BREADCRUMB NAVIGATION --}}
<nav class="bg-slate-100 py-3 border-b border-slate-200 print:hidden">
    <div
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs font-medium text-slate-500 flex items-center gap-2 flex-wrap">
        <a href="/" class="hover:text-blue-600 transition">Beranda</a>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <a href="{{ route('katalog.index') }}" class="hover:text-blue-600 transition">Katalog</a>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span
            class="text-slate-400 font-normal max-w-xs truncate">{{ $product->category->name ?? 'Sektor Umum' }}</span>
        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-slate-800 truncate max-w-xs">{{ $product->name }}</span>
    </div>
</nav>

{{-- TAMPILAN UTAMA UNTUK BROWSER (Sembunyikan Total Saat Cetak) --}}
<section class="py-12 bg-white print:hidden" id="printable-area">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

            {{-- KOLOM KIRI: INTEGRASI GALERI --}}
            <div class="lg:col-span-5 space-y-4">
                <div
                    class="relative aspect-square w-full bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center p-4 overflow-hidden group shadow-sm">
                    <span
                        class="absolute top-4 left-4 px-2.5 py-1 bg-blue-600 text-white font-mono font-bold text-[10px] rounded shadow-sm z-20">
                        {{ $product->category->name ?? 'GENERAL COMMODITY' }}
                    </span>

                    @php
                    $defaultImage = $product->images->where('is_primary', true)->first() ?? $product->images->first();
                    @endphp

                    @if($defaultImage)
                    {{-- 1. BASE64 BLUR-UP PLACEHOLDER BACKGROUND --}}
                    <img id="placeholder-blur"
                        src="{{ $defaultImage->blur_preview_base64 ?? 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7' }}"
                        alt="Loading..."
                        class="absolute inset-0 w-full h-full object-contain scale-110 blur-xl opacity-100 transition-opacity duration-500 pointer-events-none z-0">

                    <a id="main-lightbox-trigger" href="{{ asset('storage/' . $defaultImage->image_path) }}"
                        data-fancybox="gallery" data-caption="Foto Utama: {{ $product->name }}"
                        data-webp="{{ asset('storage/' . $defaultImage->image_path) }}"
                        data-avif="{{ $defaultImage->image_path_avif ? asset('storage/' . $defaultImage->image_path_avif) : '' }}"
                        class="w-full h-full flex items-center justify-center cursor-zoom-in relative z-10">

                        <picture id="main-product-picture" class="w-full h-full flex items-center justify-center">
                            @if($defaultImage->image_path_avif)
                            <source id="main-source-avif"
                                srcset="{{ asset('storage/' . $defaultImage->image_path_avif) }}" type="image/avif">
                            @endif
                            <source id="main-source-webp" srcset="{{ asset('storage/' . $defaultImage->image_path) }}"
                                type="image/webp">
                            <img id="main-product-image" src="{{ asset('storage/' . $defaultImage->image_path) }}"
                                alt="{{ $product->generateSeoAlt('utama') }}"
                                class="max-w-full max-h-full object-contain opacity-0 transition-opacity duration-500"
                                onload="revealRealImage(this)">
                        </picture>

                        <div
                            class="absolute inset-0 bg-blue-600/60 flex flex-col items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition rounded-2xl text-white">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span class="text-xs font-bold uppercase tracking-wider">Perbesar Foto</span>
                        </div>
                    </a>
                    @else
                    <div class="text-center space-y-2">
                        <span class="text-slate-300 text-6xl block">📦</span>
                        <span class="text-xs font-bold text-slate-400 tracking-widest uppercase block">
                            {{ $product->brand ?? 'No Brand' }}
                        </span>
                    </div>
                    @endif
                </div>

                {{-- BARISAN THUMBNAIL --}}
                @if($product->images->count() > 1)
                <div class="flex items-center gap-2.5 overflow-x-auto py-1 scrollbar-none snap-x snap-mandatory">
                    @foreach($product->images as $index => $img)
                    @php
                    $isCurrentMain = ($defaultImage && $defaultImage->id === $img->id);
                    @endphp

                    <a href="{{ asset('storage/' . $img->image_path) }}" @if(!$isCurrentMain) data-fancybox="gallery"
                        @endif true-main-id="{{ $img->id }}"
                        data-caption="Foto Pendukung {{ $index + 1 }}: {{ $product->name }}"
                        data-webp="{{ asset('storage/' . $img->image_path) }}"
                        data-avif="{{ $img->image_path_avif ? asset('storage/' . $img->image_path_avif) : '' }}"
                        data-blur="{{ $img->blur_preview_base64 }}"
                        class="thumb-button snap-start shrink-0 w-20 h-20 bg-white border-2 @if($img->is_primary || ($product->images->where('is_primary', true)->isEmpty() && $index === 0)) border-blue-600 @else border-slate-200 @endif rounded-xl overflow-hidden hover:border-blue-500 transition p-1 cursor-pointer block"
                        onclick="event.preventDefault();">

                        <picture class="w-full h-full block pointer-events-none">
                            @if($img->image_path_avif)
                            <source srcset="{{ asset('storage/' . $img->image_path_avif) }}" type="image/avif">
                            @endif
                            <source srcset="{{ asset('storage/' . $img->image_path) }}" type="image/webp">
                            <img src="{{ asset('storage/' . $img->image_path) }}"
                                alt="{{ $product->generateSeoAlt('pendukung', $index + 1) }}"
                                class="w-full h-full object-cover rounded-lg">
                        </picture>
                    </a>
                    @endforeach
                </div>
                @endif

                <a href="{{ route('katalog.cetak-spesifikasi', $product->id) }}" target="_blank"
                    class="w-full py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition flex items-center justify-center gap-2 border border-slate-200 mt-2">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Spesifikasi HPS (PDF)
                </a>
            </div>

            {{-- KOLOM KANAN: SPESIFIKASI TEKNIS & FORM SPH --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="space-y-2 border-b border-slate-100 pb-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <span
                            class="px-2.5 py-0.5 bg-slate-900 text-blue-400 font-mono text-xs font-bold rounded tracking-wider">
                            SKU: {{ $product->sku }}
                        </span>
                        <span
                            class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                            Ready Stock Vendor
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        {{ $product->name }}
                    </h1>
                </div>

                <div class="space-y-1">
                    <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Ringkasan Produk</h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                        {{ $product->short_description ?? 'Belum ada deskripsi singkat untuk produk ini.' }}
                    </p>
                </div>

                <div class="space-y-3 pt-2">
                    <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Lembar Spesifikasi Teknis</h2>
                    <div class="border border-slate-200 rounded-xl overflow-hidden shadow-sm bg-slate-50/50">
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <tbody>
                                <tr class="border-b border-slate-200/60">
                                    <td class="p-3.5 font-bold text-slate-500 w-1/3 bg-slate-100/60">Merk / Brand</td>
                                    <td class="p-3.5 text-slate-800 font-medium uppercase tracking-wide">
                                        {{ $product->brand ?? 'General Brand' }}
                                    </td>
                                </tr>
                                <tr class="border-b border-slate-200/60">
                                    <td class="p-3.5 font-bold text-slate-500 bg-slate-100/60">Kode SKU Otentik</td>
                                    <td class="p-3.5 text-slate-800 font-mono font-bold text-blue-600">
                                        {{ $product->sku }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="p-3.5 font-bold text-slate-500 bg-slate-100/60">Detail Spesifikasi</td>
                                    <td class="p-3.5 text-slate-700 whitespace-pre-line leading-relaxed">
                                        {{ $product->specification ?? 'Hubungi admin untuk rincian spesifikasi fisik.' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200/80 space-y-4 pt-5">
                    <div class="text-xs text-slate-500 leading-relaxed">
                        <span class="font-bold text-slate-800 block mb-0.5">Metode Pengadaan Khusus Swasta/Dinas:</span>
                        Mendukung Faktur Pajak resmi, Surat Penawaran Harga (SPH), Dokumen Tingkat Komponen Dalam Negeri
                        (TKDN), dan penyesuaian kuantitas volume tender.
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="https://wa.me/6281234567890?text=Halo%20CV.%20Abadi%20Jaya%20Mitra%2C%20saya%20perwakilan%20instansi%20ingin%20meminta%20Surat%20Penawaran%20Harga%20%28SPH%29%20resmi%20untuk%3A%0A%0A-%20Nama%20Produk%3A%20{{ urlencode($product->name) }}%0A-%20SKU%3A%20{{ $product->sku }}"
                            target="_blank" rel="noopener noreferrer"
                            class="w-full sm:w-auto flex-1 inline-flex items-center justify-center px-6 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl shadow-lg shadow-emerald-600/10 transition">
                            Minta Surat Penawaran Resmi (SPH)
                        </a>
                        <a href="{{ route('katalog.index') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 bg-white hover:bg-slate-50 text-slate-700 font-bold text-sm rounded-xl border border-slate-200 transition">
                            Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STRUCTURE AREA BARU: STRUKTUR HALAMAN SURAT/DOKUMEN RESMI KHUSUS CETAK PDF --}}
<div class="hidden print:block print:p-4 font-sans text-black">
    {{-- HEADER KOP SURAT PERUSAHAAN --}}
    <div class="border-b-4 border-slate-900 pb-3 mb-6 flex justify-between items-end">
        <div>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 uppercase">CV. Abadi Jaya Mitra</h1>
            <p class="text-xs text-slate-500 font-medium">Penyedia Pengadaan Barang & Komoditas Spesifikasi Resmi</p>
        </div>
        <div class="text-right">
            <h2
                class="text-sm font-extrabold text-slate-950 tracking-wider uppercase bg-slate-100 px-3 py-1 rounded border border-slate-300">
                Lembar Spesifikasi Teknis Produk
            </h2>
            <p class="text-[10px] text-slate-400 mt-1 font-mono">Dibuat otomatis pada: {{ now()->format('d/m/Y H:i') }}
                WIB</p>
        </div>
    </div>

    {{-- KONTEN PRODUK --}}
    <div class="space-y-4">
        <div>
            <span class="text-xs font-mono font-bold px-2 py-0.5 bg-slate-900 text-white rounded">SKU:
                {{ $product->sku }}</span>
            <h3 class="text-2xl font-bold text-slate-900 mt-1.5">{{ $product->name }}</h3>
        </div>

        {{-- RINGKASAN --}}
        <div class="space-y-1">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-200 pb-0.5">
                Ringkasan Produk</h4>
            <p class="text-xs text-slate-700 leading-relaxed">
                {{ $product->short_description ?? 'Belum ada deskripsi singkat.' }}</p>
        </div>

        {{-- TABEL DATA SPESIFIKASI --}}
        <div class="space-y-1">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-200 pb-0.5">
                Spesifikasi Detail</h4>
            <table class="w-full text-left border-collapse border border-slate-300 text-xs mt-2 shadow-sm">
                <tbody>
                    <tr class="border-b border-slate-300">
                        <td class="p-2.5 font-bold text-slate-600 bg-slate-50 w-1/4 border-r border-slate-300">Merk /
                            Brand</td>
                        <td class="p-2.5 text-slate-900 font-semibold uppercase">
                            {{ $product->brand ?? 'General Brand' }}</td>
                    </tr>
                    <tr class="border-b border-slate-300">
                        <td class="p-2.5 font-bold text-slate-600 bg-slate-50 border-r border-slate-300">Kode SKU
                            Otentik</td>
                        <td class="p-2.5 text-blue-700 font-mono font-bold">{{ $product->sku }}</td>
                    </tr>
                    <tr>
                        <td class="p-2.5 font-bold text-slate-600 bg-slate-50 border-r border-slate-300">Rincian Fisik
                            Teknis</td>
                        <td class="p-2.5 text-slate-800 whitespace-pre-line leading-relaxed">
                            {{ $product->specification ?? 'Hubungi admin untuk rincian spesifikasi fisik.' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- GRID UNTUK MENCETAK SEMUA GAMBAR GALERI DARI DATABASE --}}
        <div class="space-y-2 pt-2 page-break-before">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest border-b border-slate-200 pb-0.5">
                Lampiran Dokumen Dokumentasi Visual / Galeri Foto</h4>
            <div class="grid grid-cols-3 gap-3 mt-3">
                @foreach($product->images as $img)
                <div
                    class="border border-slate-300 p-1.5 rounded-xl bg-white flex flex-col items-center justify-center shadow-sm">
                    <img src="{{ asset('storage/' . $img->image_path) }}"
                        class="max-w-full h-36 object-contain rounded-lg">
                    <span class="text-[9px] text-slate-400 font-mono mt-1 block">
                        {{ $img->is_primary ? 'Foto Utama' : 'Foto Lampiran Pendukung' }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- FOOTER KHUSUS DOKUMEN CETAK --}}
        <div class="mt-8 pt-4 border-t border-dashed border-slate-300 text-center text-[10px] text-slate-400">
            <p>Dokumen ini diterbitkan secara sah oleh sistem katalog digital **CV. Abadi Jaya Mitra** dan dapat
                digunakan sebagai acuan berkas Penyusunan HPS / Lembar Spesifikasi Teknis Pengadaan.</p>
        </div>
    </div>
</div>

@endsection

{{-- MEDIA PRINT CSS DIRECTIVE OPTIMIZATION --}}
@push('styles')
<style>
@media print {

    /* Konfigurasi halaman browser saat cetak */
    @page {
        size: A4;
        margin: 15mm 15mm 15mm 15mm;
    }

    body {
        background: white !important;
        color: black !important;
        -webkit-print-color-adjust: exact !important;
        /* Paksa agar warna/background css tetap muncul */
        print-color-adjust: exact !important;
    }

    /* Sembunyikan elemen layout web bawaan */
    .print\:hidden,
    nav,
    footer,
    header,
    #printable-area,
    .no-print {
        display: none !important;
    }

    /* Tampilkan container khusus cetak */
    .print\:block {
        display: block !important;
    }

    /* Mencegah gambar terpotong di tengah halaman */
    .page-break-before {
        page-break-before: auto;
    }
}

.scrollbar-none::-webkit-scrollbar {
    display: none;
}

.scrollbar-none {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
@endpush

{{-- FUNCTION JAVASCRIPT DETEKSI BLUR-UP --}}
<script>
function revealRealImage(imgElement) {
    imgElement.classList.remove('opacity-0');
    imgElement.classList.add('opacity-100');

    const placeholder = document.getElementById('placeholder-blur');
    if (placeholder) {
        placeholder.classList.remove('opacity-100');
        placeholder.classList.add('opacity-0');
    }
}
</script>

{{-- JAVASCRIPT GALERI INTERAKTIF (Bebas Duplikat & Sinkron Dinamis) --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const thumbButtons = document.querySelectorAll('.thumb-button');
    const mainImg = document.getElementById('main-product-image');
    const placeholderBlur = document.getElementById('placeholder-blur');
    const mainSourceWebp = document.getElementById('main-source-webp');
    const mainSourceAvif = document.getElementById('main-source-avif');
    const lightboxTrigger = document.getElementById('main-lightbox-trigger');

    if (!lightboxTrigger) return;

    thumbButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetWebp = this.getAttribute('data-webp');
            const targetAvif = this.getAttribute('data-avif');
            const targetCaption = this.getAttribute('data-caption');
            const targetBlur = this.getAttribute('data-blur');

            if (mainImg) {
                mainImg.classList.add('opacity-0');
                mainImg.classList.remove('opacity-100');

                if (placeholderBlur && targetBlur) {
                    placeholderBlur.src = targetBlur;
                    placeholderBlur.classList.remove('opacity-0');
                    placeholderBlur.classList.add('opacity-100');
                }

                setTimeout(() => {
                    if (mainSourceAvif && targetAvif) mainSourceAvif.srcset =
                        targetAvif;
                    if (mainSourceWebp) mainSourceWebp.srcset = targetWebp;
                    mainImg.src = targetWebp;

                    lightboxTrigger.href = targetWebp;
                    if (targetAvif) lightboxTrigger.setAttribute('data-avif',
                        targetAvif);
                    if (targetCaption) lightboxTrigger.setAttribute('data-caption',
                        targetCaption);

                    updateFancyboxRegistry(button);
                }, 150);
            }

            thumbButtons.forEach(btn => {
                btn.classList.remove('border-blue-600');
                btn.classList.add('border-slate-200');
            });
            this.classList.remove('border-slate-200');
            this.classList.add('border-blue-600');
        });
    });

    function updateFancyboxRegistry(activeButton) {
        const activeHref = activeButton.getAttribute('href');

        thumbButtons.forEach(btn => {
            if (btn.getAttribute('href') === activeHref) {
                btn.removeAttribute('data-fancybox');
            } else {
                btn.setAttribute('data-fancybox', 'gallery');
            }
        });

        Fancybox.unbind('[data-fancybox="gallery"]');
        initFancybox();
    }

    function initFancybox() {
        Fancybox.bind('[data-fancybox="gallery"]', {
            Toolbar: {
                display: {
                    left: ["infobar"],
                    middle: [],
                    right: ["download", "close"],
                },
            },
            Images: {
                src: function(fancybox, slide) {
                    const sourceAvif = slide.trigger.getAttribute('data-avif');
                    const sourceWebp = slide.trigger.getAttribute('data-webp') || slide.trigger
                        .href;
                    return sourceAvif ?
                        `${sourceAvif} type:image/avif, ${sourceWebp} type:image/webp, ${sourceWebp}` :
                        sourceWebp;
                },
            },
        });
    }

    initFancybox();
});
</script>

{{-- OPTIMASI RICH SNIPPET GOOGLE --}}
<script type="application/ld+json">
{
    "@context": "https://schema.org/",
    "@type": "Product",
    "name": "{{ $product->name }}",
    "description": "{{ $product->short_description ?? 'Spesifikasi produk pengadaan resmi dari CV Abadi Jaya Mitra' }}",
    "sku": "{{ $product->sku }}",
    "mpn": "{{ $product->sku }}",
    "brand": {
        "@type": "Brand",
        "name": "{{ $product->brand ?? 'General Brand' }}"
    },
    "offers": {
        "@type": "AggregateOffer",
        "priceCurrency": "IDR",
        "lowPrice": "0",
        "offerCount": "1",
        "priceValidUntil": "2027-12-31",
        "availability": "https://schema.org/InStock"
    }
}
</script>