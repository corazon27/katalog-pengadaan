@extends('layouts.frontend')

@section('seo_title', 'Komoditas Pengadaan | PT. Mitra Pengadaan Nusantara')
@section('seo_description', 'Katalog komoditas lengkap PT. Mitra Pengadaan Nusantara — perangkat IT & teknologi,
furnitur & perabot kantor, ATK & logistik operasional. Tersedia untuk pengadaan instansi pemerintah dan swasta dengan
dokumen resmi lengkap.')

@section('content')

{{-- ============================================================
     PAGE HEADER / BREADCRUMB
============================================================ --}}
<section class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-10">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-[12px] text-slate-400 mb-6" aria-label="Breadcrumb">
            <a href="/" class="hover:text-slate-600 transition-colors">Beranda</a>
            <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-slate-600 font-medium">Komoditas</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-end">
            <div>
                <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-3">Kluster Komoditas</p>
                <h1 class="text-3xl lg:text-4xl font-medium text-slate-900 tracking-tight leading-snug mb-4">
                    Komoditas yang kami sediakan
                </h1>
                <p class="text-[15px] text-slate-500 leading-relaxed max-w-lg">
                    Tiga kluster komoditas utama untuk memenuhi kebutuhan pengadaan instansi — dari perangkat teknologi
                    hingga perlengkapan operasional harian. Semua tersedia dalam skala partai besar maupun pengadaan
                    rutin berkala.
                </p>
            </div>
            <div class="lg:text-right">
                <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20komoditas%20yang%20tersedia%20dan%20meminta%20Surat%20Penawaran%20Harga."
                    target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-[13px] font-medium bg-brand-600 text-white rounded-lg hover:bg-brand-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Minta Surat Penawaran
                </a>
            </div>
        </div>
    </div>
</section>


{{-- ============================================================
     QUICK NAV ANCHOR (scroll ke kluster)
============================================================ --}}
<section class="bg-slate-50 border-b border-slate-200 sticky top-16 z-30">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex items-center gap-1 overflow-x-auto hide-scrollbar py-3">
            <a href="#it-teknologi"
                class="flex-shrink-0 inline-flex items-center gap-2 px-4 py-2 text-[13px] font-medium text-slate-600 hover:text-brand-600 hover:bg-brand-50 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
                </svg>
                Perangkat IT
            </a>
            <span class="text-slate-300 flex-shrink-0">|</span>
            <a href="#furnitur-kantor"
                class="flex-shrink-0 inline-flex items-center gap-2 px-4 py-2 text-[13px] font-medium text-slate-600 hover:text-brand-600 hover:bg-brand-50 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                Furnitur Kantor
            </a>
            <span class="text-slate-300 flex-shrink-0">|</span>
            <a href="#atk-logistik"
                class="flex-shrink-0 inline-flex items-center gap-2 px-4 py-2 text-[13px] font-medium text-slate-600 hover:text-brand-600 hover:bg-brand-50 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                ATK &amp; Logistik
            </a>
        </div>
    </div>
</section>


{{-- ============================================================
     KLUSTER 1: PERANGKAT IT & TEKNOLOGI
============================================================ --}}
<section id="it-teknologi" class="bg-white border-b border-slate-200 py-16 lg:py-20 scroll-mt-28">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- Header kluster --}}
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-12">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0 w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
                    </svg>
                </div>
                <div>
                    <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-1">Kluster 01</p>
                    <h2 class="text-2xl font-medium text-slate-900 tracking-tight">Perangkat Keras &amp; Teknologi IT
                    </h2>
                    <p class="text-[14px] text-slate-500 mt-1 max-w-xl leading-relaxed">Komputer, laptop enterprise, dan
                        perangkat pendukung operasional kantor dengan spesifikasi teknis yang dapat disesuaikan per
                        kebutuhan instansi.</p>
                </div>
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
                <span
                    class="inline-flex items-center gap-1.5 text-[11px] font-medium text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-lg">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    Garansi Resmi Tersedia
                </span>
                <span
                    class="inline-flex items-center gap-1.5 text-[11px] font-medium text-brand-700 bg-brand-50 px-3 py-1.5 rounded-lg">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    Spesifikasi Custom
                </span>
            </div>
        </div>

        {{-- Grid produk --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-10">

            {{-- Produk: Komputer Desktop --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all group">
                <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                    <img src="https://placehold.co/800x600/EBF1F8/4A7CB5?text=Komputer+Desktop"
                        alt="Komputer Desktop Enterprise untuk Pengadaan Instansi"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <p class="text-[11px] font-medium text-brand-600 uppercase tracking-wider mb-1.5">Komputer Desktop
                    </p>
                    <h3 class="text-[14px] font-medium text-slate-900 mb-2">Komputer Desktop Enterprise</h3>
                    <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Unit komputer berstandar instansi,
                        tersedia dalam spesifikasi entry-level hingga workstation. Dapat dikonfigurasi sesuai kebutuhan
                        teknis organisasi.</p>
                    <ul class="space-y-1.5 mb-5">
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Prosesor Intel Core / AMD Ryzen
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            RAM 8GB — 32GB, Storage SSD/HDD
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Lisensi OS resmi (OEM/Volume)
                        </li>
                    </ul>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[12px] text-slate-400">Harga sesuai spesifikasi</span>
                        <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20harga%20Komputer%20Desktop%20Enterprise."
                            target="_blank" rel="noopener noreferrer"
                            class="text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors">
                            Minta Penawaran
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Produk: Laptop Enterprise --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all group">
                <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                    <img src="https://placehold.co/800x600/EBF1F8/4A7CB5?text=Laptop+Enterprise"
                        alt="Laptop Enterprise untuk Pengadaan Kantor"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <p class="text-[11px] font-medium text-brand-600 uppercase tracking-wider mb-1.5">Laptop</p>
                    <h3 class="text-[14px] font-medium text-slate-900 mb-2">Laptop Kelas Enterprise</h3>
                    <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Laptop untuk kebutuhan operasional staf
                        dan pejabat, tersedia dalam berbagai merek dan kelas — business hingga executive.</p>
                    <ul class="space-y-1.5 mb-5">
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Layar 13" — 15.6", resolusi FHD
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Merek: Lenovo, HP, Dell, Asus
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Garansi resmi 1—3 tahun
                        </li>
                    </ul>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[12px] text-slate-400">Harga sesuai merek & spesifikasi</span>
                        <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20harga%20Laptop%20Enterprise."
                            target="_blank" rel="noopener noreferrer"
                            class="text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors">
                            Minta Penawaran
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Produk: Proyektor --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all group">
                <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                    <img src="https://placehold.co/800x600/EBF1F8/4A7CB5?text=Proyektor+Ruang+Rapat"
                        alt="Proyektor Ruang Rapat untuk Instansi"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <p class="text-[11px] font-medium text-brand-600 uppercase tracking-wider mb-1.5">Proyektor</p>
                    <h3 class="text-[14px] font-medium text-slate-900 mb-2">Proyektor Ruang Rapat</h3>
                    <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Proyektor untuk ruang rapat, aula
                        presentasi, dan ruang kelas — tersedia dalam resolusi HD hingga Full HD dengan brightness
                        tinggi.</p>
                    <ul class="space-y-1.5 mb-5">
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Brightness 3.000 — 5.000 ANSI Lumen
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Koneksi HDMI, VGA, USB, Wireless
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Merek: Epson, BenQ, Panasonic
                        </li>
                    </ul>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[12px] text-slate-400">Harga sesuai spesifikasi</span>
                        <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20harga%20Proyektor%20Ruang%20Rapat."
                            target="_blank" rel="noopener noreferrer"
                            class="text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors">
                            Minta Penawaran
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Produk: Printer Jaringan --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all group">
                <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                    <img src="https://placehold.co/800x600/EBF1F8/4A7CB5?text=Printer+Jaringan"
                        alt="Printer Jaringan untuk Kantor"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <p class="text-[11px] font-medium text-brand-600 uppercase tracking-wider mb-1.5">Printer</p>
                    <h3 class="text-[14px] font-medium text-slate-900 mb-2">Printer &amp; Mesin Fotokopi Jaringan</h3>
                    <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Printer laser dan inkjet untuk kebutuhan
                        cetak volume tinggi, termasuk mesin multifungsi (print, scan, copy) untuk kantor aktif.</p>
                    <ul class="space-y-1.5 mb-5">
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Printer laser mono & berwarna
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Koneksi LAN / WiFi jaringan kantor
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Merek: Canon, HP, Epson, Brother
                        </li>
                    </ul>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[12px] text-slate-400">Harga sesuai tipe & merek</span>
                        <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20harga%20Printer%20Jaringan."
                            target="_blank" rel="noopener noreferrer"
                            class="text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors">
                            Minta Penawaran
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Produk: Scanner Dokumen --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all group">
                <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                    <img src="https://placehold.co/800x600/EBF1F8/4A7CB5?text=Scanner+Dokumen"
                        alt="Scanner Dokumen Berkecepatan Tinggi"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <p class="text-[11px] font-medium text-brand-600 uppercase tracking-wider mb-1.5">Scanner</p>
                    <h3 class="text-[14px] font-medium text-slate-900 mb-2">Scanner Dokumen</h3>
                    <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Scanner flatbed dan ADF untuk
                        digitalisasi arsip, tersedia dalam kapasitas halaman rendah hingga scanner produksi untuk volume
                        arsip besar.</p>
                    <ul class="space-y-1.5 mb-5">
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Resolusi 600 — 1200 dpi
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Duplex (bolak-balik otomatis)
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Output: PDF/A, JPEG, TIFF
                        </li>
                    </ul>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[12px] text-slate-400">Harga sesuai kapasitas</span>
                        <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20harga%20Scanner%20Dokumen."
                            target="_blank" rel="noopener noreferrer"
                            class="text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors">
                            Minta Penawaran
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Produk: UPS & Aksesoris Jaringan --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all group">
                <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                    <img src="https://placehold.co/800x600/EBF1F8/4A7CB5?text=UPS+%26+Aksesoris"
                        alt="UPS dan Aksesoris Jaringan Kantor"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <p class="text-[11px] font-medium text-brand-600 uppercase tracking-wider mb-1.5">Aksesoris IT</p>
                    <h3 class="text-[14px] font-medium text-slate-900 mb-2">UPS, Switch &amp; Aksesoris Jaringan</h3>
                    <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Perangkat pendukung infrastruktur IT
                        kantor — UPS backup daya, switch jaringan, router, kabel LAN, dan aksesori workstation.</p>
                    <ul class="space-y-1.5 mb-5">
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            UPS 650VA — 3000VA (APC, Eaton)
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Switch managed & unmanaged
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Kabel Cat5e / Cat6 per rol / set
                        </li>
                    </ul>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[12px] text-slate-400">Harga sesuai tipe</span>
                        <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20harga%20UPS%20dan%20Aksesoris%20Jaringan."
                            target="_blank" rel="noopener noreferrer"
                            class="text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors">
                            Minta Penawaran
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        {{-- Info box kluster --}}
        <div
            class="bg-slate-50 border border-slate-200 rounded-xl p-5 flex flex-col sm:flex-row items-start sm:items-center gap-4">
            <div
                class="flex-shrink-0 w-9 h-9 bg-white border border-slate-200 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-[13px] text-slate-500 leading-relaxed flex-grow">
                Seluruh perangkat IT tersedia dalam kondisi baru, bergaransi resmi, dan dapat disertai dokumen
                Sertifikat Keaslian dari distributor resmi. Spesifikasi dapat disesuaikan dengan anggaran dan kebutuhan
                teknis instansi Anda.
            </p>
            <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20komoditas%20Perangkat%20IT%20lebih%20detail."
                target="_blank" rel="noopener noreferrer"
                class="flex-shrink-0 text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors whitespace-nowrap">
                Diskusikan kebutuhan
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>

    </div>
</section>


{{-- ============================================================
     KLUSTER 2: FURNITUR & PERABOT KANTOR
============================================================ --}}
<section id="furnitur-kantor" class="bg-slate-50 border-b border-slate-200 py-16 lg:py-20 scroll-mt-28">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-12">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0 w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-1">Kluster 02</p>
                    <h2 class="text-2xl font-medium text-slate-900 tracking-tight">Furnitur &amp; Perabot Kantor</h2>
                    <p class="text-[14px] text-slate-500 mt-1 max-w-xl leading-relaxed">Meja, kursi, lemari, dan
                        perlengkapan interior kantor dengan pilihan material dan dimensi sesuai kebutuhan ruangan
                        instansi.</p>
                </div>
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
                <span
                    class="inline-flex items-center gap-1.5 text-[11px] font-medium text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-lg">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    Instalasi di Lokasi
                </span>
                <span
                    class="inline-flex items-center gap-1.5 text-[11px] font-medium text-brand-700 bg-brand-50 px-3 py-1.5 rounded-lg">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    Dimensi &amp; Warna Custom
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-10">

            {{-- Meja Rapat --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all group">
                <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                    <img src="https://placehold.co/800x600/EBF1F8/4A7CB5?text=Meja+Rapat"
                        alt="Meja Rapat Kantor Instansi"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <p class="text-[11px] font-medium text-brand-600 uppercase tracking-wider mb-1.5">Meja</p>
                    <h3 class="text-[14px] font-medium text-slate-900 mb-2">Meja Rapat &amp; Meja Kerja</h3>
                    <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Meja rapat kapasitas 6 — 20 orang, meja
                        kerja staf, dan meja pimpinan. Tersedia dalam material kayu solid, HPL, dan MDF laminasi.</p>
                    <ul class="space-y-1.5 mb-5">
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Dimensi sesuai ukuran ruangan
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Pilihan finisih: kayu natural, hitam, putih
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Pengiriman &amp; instalasi termasuk
                        </li>
                    </ul>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[12px] text-slate-400">Harga sesuai ukuran & material</span>
                        <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20harga%20Meja%20Rapat."
                            target="_blank" rel="noopener noreferrer"
                            class="text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors">
                            Minta Penawaran
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Kursi Kerja --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all group">
                <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                    <img src="https://placehold.co/800x600/EBF1F8/4A7CB5?text=Kursi+Kerja+Ergonomis"
                        alt="Kursi Kerja Ergonomis untuk Kantor"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <p class="text-[11px] font-medium text-brand-600 uppercase tracking-wider mb-1.5">Kursi</p>
                    <h3 class="text-[14px] font-medium text-slate-900 mb-2">Kursi Kerja Ergonomis &amp; Kursi Tamu</h3>
                    <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Kursi kerja staf, kursi pimpinan, dan
                        kursi tamu. Tersedia dalam berbagai kelas — ekonomis, medium, hingga eksekutif.</p>
                    <ul class="space-y-1.5 mb-5">
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Sandaran punggung adjustable
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Bahan: mesh, fabric, atau kulit sintetis
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Tersedia untuk pembelian massal
                        </li>
                    </ul>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[12px] text-slate-400">Harga sesuai kelas & material</span>
                        <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20harga%20Kursi%20Kerja%20Ergonomis."
                            target="_blank" rel="noopener noreferrer"
                            class="text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors">
                            Minta Penawaran
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Lemari Arsip --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all group">
                <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                    <img src="https://placehold.co/800x600/EBF1F8/4A7CB5?text=Lemari+Arsip"
                        alt="Lemari Arsip Baja untuk Kantor"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <p class="text-[11px] font-medium text-brand-600 uppercase tracking-wider mb-1.5">Lemari &amp; Rak
                    </p>
                    <h3 class="text-[14px] font-medium text-slate-900 mb-2">Lemari Arsip &amp; Rak Penyimpanan</h3>
                    <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Lemari arsip baja untuk penyimpanan
                        dokumen penting, rak susun, dan loker staf. Tersedia dalam ukuran standar maupun custom.</p>
                    <ul class="space-y-1.5 mb-5">
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Material baja SPCC anti karat
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Kunci silinder / kombinasi
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            2 pintu, 3 pintu, atau sesuai pesanan
                        </li>
                    </ul>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[12px] text-slate-400">Harga sesuai ukuran & tipe</span>
                        <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20harga%20Lemari%20Arsip."
                            target="_blank" rel="noopener noreferrer"
                            class="text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors">
                            Minta Penawaran
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <div
            class="bg-white border border-slate-200 rounded-xl p-5 flex flex-col sm:flex-row items-start sm:items-center gap-4">
            <div
                class="flex-shrink-0 w-9 h-9 bg-slate-50 border border-slate-200 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-[13px] text-slate-500 leading-relaxed flex-grow">
                Seluruh furnitur dapat dikustomisasi ukuran, warna, dan finishing sesuai kebutuhan ruangan instansi.
                Layanan pengukuran dan instalasi di lokasi tersedia tanpa biaya tambahan untuk pembelian di atas minimum
                volume.
            </p>
            <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20berdiskusi%20kebutuhan%20furnitur%20kantor%20kami."
                target="_blank" rel="noopener noreferrer"
                class="flex-shrink-0 text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors whitespace-nowrap">
                Diskusikan kebutuhan
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>

    </div>
</section>


{{-- ============================================================
     KLUSTER 3: ATK & LOGISTIK OPERASIONAL
============================================================ --}}
<section id="atk-logistik" class="bg-white border-b border-slate-200 py-16 lg:py-20 scroll-mt-28">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-12">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0 w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <div>
                    <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-1">Kluster 03</p>
                    <h2 class="text-2xl font-medium text-slate-900 tracking-tight">ATK &amp; Logistik Operasional</h2>
                    <p class="text-[14px] text-slate-500 mt-1 max-w-xl leading-relaxed">Alat tulis kantor dan
                        perlengkapan operasional harian dalam skala partai besar, tersedia dengan harga grosir dan
                        kontrak pengiriman berkala.</p>
                </div>
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
                <span
                    class="inline-flex items-center gap-1.5 text-[11px] font-medium text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-lg">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    Kontrak Tahunan Tersedia
                </span>
                <span
                    class="inline-flex items-center gap-1.5 text-[11px] font-medium text-brand-700 bg-brand-50 px-3 py-1.5 rounded-lg">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Pengiriman Berkala
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-10">

            {{-- Kertas HVS --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all group">
                <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                    <img src="https://placehold.co/800x600/EBF1F8/4A7CB5?text=Kertas+HVS+Partai"
                        alt="Kertas HVS Partai Besar untuk Kantor"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <p class="text-[11px] font-medium text-brand-600 uppercase tracking-wider mb-1.5">Kertas</p>
                    <h3 class="text-[14px] font-medium text-slate-900 mb-2">Kertas HVS &amp; Kertas Khusus</h3>
                    <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Kertas HVS A4 dan F4 dalam pembelian per
                        rim, per karton, maupun per pallet. Tersedia berbagai merek dan gramasi sesuai kebutuhan.</p>
                    <ul class="space-y-1.5 mb-5">
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Gramasi 70gsm, 80gsm, 100gsm
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Merek: Sinar Dunia, Paperline, IK
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Harga grosir mulai 5 karton
                        </li>
                    </ul>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[12px] text-slate-400">Harga sesuai merek & volume</span>
                        <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20harga%20Kertas%20HVS%20partai%20besar."
                            target="_blank" rel="noopener noreferrer"
                            class="text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors">
                            Minta Penawaran
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Tinta Printer --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all group">
                <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                    <img src="https://placehold.co/800x600/EBF1F8/4A7CB5?text=Tinta+%26+Toner"
                        alt="Tinta dan Toner Printer Original"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <p class="text-[11px] font-medium text-brand-600 uppercase tracking-wider mb-1.5">Tinta &amp; Toner
                    </p>
                    <h3 class="text-[14px] font-medium text-slate-900 mb-2">Tinta &amp; Toner Printer Original</h3>
                    <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Tinta inkjet dan toner laser original
                        untuk semua merek printer kantor. Tersedia satuan dan paket bundling volume besar.</p>
                    <ul class="space-y-1.5 mb-5">
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Canon, Epson, HP, Brother
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            100% original — bersegel resmi
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Tersedia program suplai berkala
                        </li>
                    </ul>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[12px] text-slate-400">Harga sesuai merek & tipe</span>
                        <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20harga%20Tinta%20Printer%20Original."
                            target="_blank" rel="noopener noreferrer"
                            class="text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors">
                            Minta Penawaran
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Perlengkapan ATK --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all group">
                <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                    <img src="https://placehold.co/800x600/EBF1F8/4A7CB5?text=Perlengkapan+ATK"
                        alt="Perlengkapan Alat Tulis Kantor Lengkap"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-5">
                    <p class="text-[11px] font-medium text-brand-600 uppercase tracking-wider mb-1.5">Alat Tulis Kantor
                    </p>
                    <h3 class="text-[14px] font-medium text-slate-900 mb-2">Perlengkapan ATK Lengkap</h3>
                    <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Pena, pensil, spidol, map, amplop,
                        stapler, perforator, dan seluruh perlengkapan operasional kantor harian dalam paket atau satuan.
                    </p>
                    <ul class="space-y-1.5 mb-5">
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Paket bulanan / triwulan tersedia
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Merek: Joyko, Kenko, Staedtler
                        </li>
                        <li class="flex items-center gap-2 text-[12px] text-slate-500">
                            <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                            Faktur rinci per item tersedia
                        </li>
                    </ul>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[12px] text-slate-400">Harga sesuai paket & volume</span>
                        <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20menanyakan%20paket%20ATK%20untuk%20kantor%20kami."
                            target="_blank" rel="noopener noreferrer"
                            class="text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors">
                            Minta Penawaran
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <div
            class="bg-slate-50 border border-slate-200 rounded-xl p-5 flex flex-col sm:flex-row items-start sm:items-center gap-4">
            <div
                class="flex-shrink-0 w-9 h-9 bg-white border border-slate-200 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <p class="text-[13px] text-slate-500 leading-relaxed flex-grow">
                ATK dan logistik operasional tersedia dalam program suplai berkala — harian, mingguan, atau bulanan.
                Cocok untuk instansi dengan kebutuhan rutin yang memerlukan kepastian stok dan faktur rinci per
                pengiriman.
            </p>
            <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20berdiskusi%20program%20suplai%20ATK%20berkala%20untuk%20instansi%20kami."
                target="_blank" rel="noopener noreferrer"
                class="flex-shrink-0 text-[12px] font-medium text-brand-600 hover:text-brand-800 flex items-center gap-1 transition-colors whitespace-nowrap">
                Diskusikan kebutuhan
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>

    </div>
</section>


{{-- ============================================================
     CTA STRIP
============================================================ --}}
<section class="bg-brand-600 py-14">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
            <div class="max-w-xl">
                <h2 class="text-[22px] font-medium text-white leading-snug mb-2">Tidak menemukan komoditas yang Anda
                    cari?</h2>
                <p class="text-[14px] text-brand-200 leading-relaxed">Kami melayani permintaan pengadaan di luar tiga
                    kluster utama di atas. Hubungi tim kami untuk mendiskusikan kebutuhan spesifik instansi Anda.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 flex-shrink-0">
                <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20mendiskusikan%20kebutuhan%20pengadaan%20di%20luar%20katalog%20yang%20ada."
                    target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-[14px] font-medium bg-white text-brand-800 rounded-lg hover:bg-brand-50 transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371 0-.57 0-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-4.255.949L3 3l1.395 4.126A9.869 9.869 0 003 12c0 5.514 4.486 10 10 10s10-4.486 10-10S17.514 2 12 2h-.004z" />
                    </svg>
                    Diskusikan via WhatsApp
                </a>
                <a href="{{ route('katalog.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-[14px] font-medium text-white border border-brand-400 rounded-lg hover:bg-brand-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    Lihat Katalog Produk
                </a>
            </div>
        </div>
    </div>
</section>

@endsection