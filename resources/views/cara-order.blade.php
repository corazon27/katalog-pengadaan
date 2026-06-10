@extends('layouts.frontend')

@section('seo_title', 'Cara Pemesanan & Mekanisme Pengadaan | PT. Mitra Pengadaan Nusantara')
@section('seo_description', 'Panduan lengkap cara pemesanan dan mekanisme pengadaan barang di PT. Mitra Pengadaan
Nusantara. Proses akuntabel dari pemilihan SKU, konsultasi, penerbitan SPH, hingga pengiriman dengan dokumen resmi
lengkap.')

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
            <span class="text-slate-600 font-medium">Cara Pemesanan</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-end">
            <div>
                <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-3">Mekanisme Pengadaan</p>
                <h1 class="text-3xl lg:text-4xl font-medium text-slate-900 tracking-tight leading-snug mb-4">
                    Prosedur pemesanan yang akuntabel
                </h1>
                <p class="text-[15px] text-slate-500 leading-relaxed max-w-lg">
                    Alur pengadaan kami dirancang sesuai standar dokumentasi B2B instansi — transparan, terdokumentasi,
                    dan dapat dipertanggungjawabkan secara administratif dari awal hingga serah terima barang.
                </p>
            </div>
            <div class="lg:text-right">
                <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20memulai%20proses%20pengadaan%20dan%20meminta%20Surat%20Penawaran%20Harga."
                    target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-[13px] font-medium bg-brand-600 text-white rounded-lg hover:bg-brand-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    Mulai Konsultasi Sekarang
                </a>
            </div>
        </div>
    </div>
</section>


{{-- ============================================================
     ALUR PEMESANAN — TIMELINE VERTIKAL (DETAIL)
============================================================ --}}
<section class="bg-white border-b border-slate-200 py-16 lg:py-20">
    <div class="max-w-5xl mx-auto px-6 lg:px-8">

        <div class="mb-12">
            <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-2">Alur Pemesanan</p>
            <h2 class="text-2xl font-medium text-slate-900 tracking-tight mb-3">4 tahap dari kebutuhan hingga penerimaan
                barang</h2>
            <p class="text-[14px] text-slate-500 leading-relaxed max-w-xl">Setiap tahap menghasilkan dokumen resmi yang
                dapat digunakan sebagai bukti administrasi pengadaan instansi Anda.</p>
        </div>

        {{-- Timeline --}}
        <div class="relative">

            {{-- Garis vertikal penghubung --}}
            <div class="absolute left-[19px] top-8 bottom-8 w-px bg-slate-200 hidden sm:block"></div>

            <div class="space-y-0">

                {{-- TAHAP 1 --}}
                <div class="relative grid grid-cols-1 sm:grid-cols-[40px_1fr] gap-0 sm:gap-8">
                    <div class="hidden sm:flex flex-col items-center">
                        <div
                            class="w-10 h-10 rounded-full bg-brand-600 text-white flex items-center justify-center text-[13px] font-medium flex-shrink-0 relative z-10">
                            1
                        </div>
                    </div>
                    <div class="pb-12">
                        <div
                            class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all">
                            {{-- Header kartu --}}
                            <div class="px-6 py-5 border-b border-slate-100 flex items-start gap-4">
                                <div
                                    class="sm:hidden w-8 h-8 rounded-full bg-brand-600 text-white flex items-center justify-center text-[12px] font-medium flex-shrink-0">
                                    1</div>
                                <div class="flex-grow">
                                    <div class="flex items-center gap-3 flex-wrap">
                                        <h3 class="text-[16px] font-medium text-slate-900">Identifikasi Kebutuhan &amp;
                                            Pilih SKU</h3>
                                        <span
                                            class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                                            Inisiasi oleh instansi
                                        </span>
                                    </div>
                                    <p class="text-[13px] text-slate-500 mt-1">Estimasi waktu: <span
                                            class="font-medium text-slate-700">Sesuai kebutuhan Anda</span></p>
                                </div>
                            </div>
                            {{-- Body kartu --}}
                            <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="md:col-span-2">
                                    <p class="text-[14px] text-slate-600 leading-relaxed mb-4">
                                        Tentukan daftar barang yang dibutuhkan oleh instansi atau organisasi Anda.
                                        Telusuri halaman <a href="{{ route('katalog.index') }}"
                                            class="text-brand-600 hover:underline font-medium">Katalog Produk</a> kami
                                        untuk menemukan barang sesuai spesifikasi, lalu catat kode SKU dan jumlah yang
                                        diperlukan.
                                    </p>
                                    <p class="text-[14px] text-slate-600 leading-relaxed">
                                        Jika spesifikasi teknis belum tersedia di katalog, Anda dapat menyampaikan
                                        kebutuhan teknis secara langsung kepada tim kami untuk dicarikan alternatif
                                        produk yang sesuai.
                                    </p>
                                </div>
                                <div class="space-y-3">
                                    <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider">Yang
                                        perlu disiapkan</p>
                                    <ul class="space-y-2">
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Daftar kebutuhan barang
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Spesifikasi teknis (jika ada)
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Estimasi volume / kuantitas
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Target waktu penerimaan
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            {{-- Footer kartu: dokumen output --}}
                            <div
                                class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center gap-3 flex-wrap">
                                <span class="text-[11px] text-slate-400 font-medium uppercase tracking-wider">Output
                                    tahap ini:</span>
                                <span
                                    class="inline-flex items-center gap-1.5 text-[12px] font-medium text-slate-600 bg-white border border-slate-200 px-3 py-1 rounded-lg">
                                    <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                    Daftar Permintaan Barang (DPB)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAHAP 2 --}}
                <div class="relative grid grid-cols-1 sm:grid-cols-[40px_1fr] gap-0 sm:gap-8">
                    <div class="hidden sm:flex flex-col items-center">
                        <div
                            class="w-10 h-10 rounded-full bg-brand-600 text-white flex items-center justify-center text-[13px] font-medium flex-shrink-0 relative z-10">
                            2
                        </div>
                    </div>
                    <div class="pb-12">
                        <div
                            class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all">
                            <div class="px-6 py-5 border-b border-slate-100 flex items-start gap-4">
                                <div
                                    class="sm:hidden w-8 h-8 rounded-full bg-brand-600 text-white flex items-center justify-center text-[12px] font-medium flex-shrink-0">
                                    2</div>
                                <div class="flex-grow">
                                    <div class="flex items-center gap-3 flex-wrap">
                                        <h3 class="text-[16px] font-medium text-slate-900">Konsultasi, Klarifikasi &amp;
                                            Negosiasi Harga</h3>
                                        <span
                                            class="inline-flex items-center gap-1 text-[11px] font-medium text-brand-700 bg-brand-50 px-2 py-0.5 rounded">
                                            Tim sales kami menghubungi Anda
                                        </span>
                                    </div>
                                    <p class="text-[13px] text-slate-500 mt-1">Estimasi waktu: <span
                                            class="font-medium text-slate-700">1 × 24 jam kerja</span></p>
                                </div>
                            </div>
                            <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="md:col-span-2">
                                    <p class="text-[14px] text-slate-600 leading-relaxed mb-4">
                                        Tim sales kami akan menghubungi Anda untuk mendiskusikan detail kebutuhan secara
                                        lebih mendalam — termasuk verifikasi spesifikasi teknis, ketersediaan stok,
                                        negosiasi harga satuan untuk volume besar, dan penyesuaian jadwal pengiriman.
                                    </p>
                                    <p class="text-[14px] text-slate-600 leading-relaxed">
                                        Pada tahap ini pula dibahas metode pembayaran dan Term of Payment (ToP) yang
                                        disesuaikan dengan siklus pencairan anggaran instansi Anda.
                                    </p>
                                </div>
                                <div class="space-y-3">
                                    <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider">Topik
                                        yang dibahas</p>
                                    <ul class="space-y-2">
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Verifikasi spesifikasi &amp; ketersediaan
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Negosiasi harga &amp; diskon volume
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Term of Payment (ToP)
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Jadwal &amp; alamat pengiriman
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div
                                class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center gap-3 flex-wrap">
                                <span class="text-[11px] text-slate-400 font-medium uppercase tracking-wider">Output
                                    tahap ini:</span>
                                <span
                                    class="inline-flex items-center gap-1.5 text-[12px] font-medium text-slate-600 bg-white border border-slate-200 px-3 py-1 rounded-lg">
                                    <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Berita Acara Negosiasi (opsional)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAHAP 3 --}}
                <div class="relative grid grid-cols-1 sm:grid-cols-[40px_1fr] gap-0 sm:gap-8">
                    <div class="hidden sm:flex flex-col items-center">
                        <div
                            class="w-10 h-10 rounded-full bg-brand-600 text-white flex items-center justify-center text-[13px] font-medium flex-shrink-0 relative z-10">
                            3
                        </div>
                    </div>
                    <div class="pb-12">
                        <div
                            class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all">
                            <div class="px-6 py-5 border-b border-slate-100 flex items-start gap-4">
                                <div
                                    class="sm:hidden w-8 h-8 rounded-full bg-brand-600 text-white flex items-center justify-center text-[12px] font-medium flex-shrink-0">
                                    3</div>
                                <div class="flex-grow">
                                    <div class="flex items-center gap-3 flex-wrap">
                                        <h3 class="text-[16px] font-medium text-slate-900">Penerbitan Surat Penawaran
                                            Harga (SPH) Resmi</h3>
                                        <span
                                            class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                                            Diterbitkan oleh kami
                                        </span>
                                    </div>
                                    <p class="text-[13px] text-slate-500 mt-1">Estimasi waktu: <span
                                            class="font-medium text-slate-700">1 × 24 jam kerja setelah negosiasi</span>
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="md:col-span-2">
                                    <p class="text-[14px] text-slate-600 leading-relaxed mb-4">
                                        Kami menerbitkan Surat Penawaran Harga (SPH) resmi berkop perusahaan yang memuat
                                        rincian barang, jumlah, harga satuan, total nilai, syarat pembayaran, dan
                                        estimasi jadwal pengiriman. SPH ditandatangani oleh pejabat yang berwenang dan
                                        dilengkapi stempel perusahaan.
                                    </p>
                                    <p class="text-[14px] text-slate-600 leading-relaxed">
                                        Bersama SPH, kami turut melampirkan dokumen legalitas perusahaan yang dibutuhkan
                                        untuk proses administrasi internal instansi Anda.
                                    </p>
                                </div>
                                <div class="space-y-3">
                                    <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider">Lampiran
                                        yang disertakan</p>
                                    <ul class="space-y-2">
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Fotokopi NIB (OSS terverifikasi)
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Fotokopi NPWP Perusahaan
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Akta Pendirian Perusahaan
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Rekening Koran / Referensi Bank
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div
                                class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center gap-3 flex-wrap">
                                <span class="text-[11px] text-slate-400 font-medium uppercase tracking-wider">Output
                                    tahap ini:</span>
                                <span
                                    class="inline-flex items-center gap-1.5 text-[12px] font-medium text-slate-600 bg-white border border-slate-200 px-3 py-1 rounded-lg">
                                    <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    SPH Resmi Berkop &amp; Lampiran Legalitas
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAHAP 4 --}}
                <div class="relative grid grid-cols-1 sm:grid-cols-[40px_1fr] gap-0 sm:gap-8">
                    <div class="hidden sm:flex flex-col items-center">
                        <div
                            class="w-10 h-10 rounded-full bg-brand-600 text-white flex items-center justify-center text-[13px] font-medium flex-shrink-0 relative z-10">
                            4
                        </div>
                    </div>
                    <div class="pb-12">
                        <div
                            class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all">
                            <div class="px-6 py-5 border-b border-slate-100 flex items-start gap-4">
                                <div
                                    class="sm:hidden w-8 h-8 rounded-full bg-brand-600 text-white flex items-center justify-center text-[12px] font-medium flex-shrink-0">
                                    4</div>
                                <div class="flex-grow">
                                    <div class="flex items-center gap-3 flex-wrap">
                                        <h3 class="text-[16px] font-medium text-slate-900">Penandatanganan Purchase
                                            Order (PO) &amp; Kontrak</h3>
                                        <span
                                            class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                                            Ditandatangani kedua pihak
                                        </span>
                                    </div>
                                    <p class="text-[13px] text-slate-500 mt-1">Estimasi waktu: <span
                                            class="font-medium text-slate-700">Sesuai proses internal instansi</span>
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="md:col-span-2">
                                    <p class="text-[14px] text-slate-600 leading-relaxed mb-4">
                                        Setelah SPH disetujui, instansi Anda menerbitkan Purchase Order (PO) resmi yang
                                        mencantumkan persetujuan atas rincian barang, harga, dan syarat pembayaran. PO
                                        yang telah ditandatangani menjadi dasar hukum dimulainya proses penyiapan barang
                                        dari pihak kami.
                                    </p>
                                    <p class="text-[14px] text-slate-600 leading-relaxed">
                                        Untuk pengadaan dengan nilai signifikan, dapat pula dibuat Perjanjian Kontrak
                                        Pengadaan yang memuat klausul garansi, penalti keterlambatan, dan hak serta
                                        kewajiban kedua pihak.
                                    </p>
                                </div>
                                <div class="space-y-3">
                                    <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider">Dokumen
                                        yang diterima</p>
                                    <ul class="space-y-2">
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Purchase Order (PO) dari instansi
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Kontrak pengadaan (untuk nilai besar)
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Down payment / DP (jika berlaku)
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div
                                class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center gap-3 flex-wrap">
                                <span class="text-[11px] text-slate-400 font-medium uppercase tracking-wider">Output
                                    tahap ini:</span>
                                <span
                                    class="inline-flex items-center gap-1.5 text-[12px] font-medium text-slate-600 bg-white border border-slate-200 px-3 py-1 rounded-lg">
                                    <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                    </svg>
                                    PO Resmi &amp; Kontrak Pengadaan (opsional)
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAHAP 5 --}}
                <div class="relative grid grid-cols-1 sm:grid-cols-[40px_1fr] gap-0 sm:gap-8">
                    <div class="hidden sm:flex flex-col items-center">
                        <div
                            class="w-10 h-10 rounded-full bg-brand-600 text-white flex items-center justify-center text-[13px] font-medium flex-shrink-0 relative z-10">
                            5
                        </div>
                    </div>
                    <div class="pb-12">
                        <div
                            class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all">
                            <div class="px-6 py-5 border-b border-slate-100 flex items-start gap-4">
                                <div
                                    class="sm:hidden w-8 h-8 rounded-full bg-brand-600 text-white flex items-center justify-center text-[12px] font-medium flex-shrink-0">
                                    5</div>
                                <div class="flex-grow">
                                    <div class="flex items-center gap-3 flex-wrap">
                                        <h3 class="text-[16px] font-medium text-slate-900">Penyiapan, Pengemasan &amp;
                                            Pengiriman Barang</h3>
                                        <span
                                            class="inline-flex items-center gap-1 text-[11px] font-medium text-brand-700 bg-brand-50 px-2 py-0.5 rounded">
                                            Diproses oleh tim logistik kami
                                        </span>
                                    </div>
                                    <p class="text-[13px] text-slate-500 mt-1">Estimasi waktu: <span
                                            class="font-medium text-slate-700">2—7 hari kerja (tergantung jenis
                                            barang)</span></p>
                                </div>
                            </div>
                            <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="md:col-span-2">
                                    <p class="text-[14px] text-slate-600 leading-relaxed mb-4">
                                        Setelah PO diterima, tim gudang dan logistik kami menyiapkan barang sesuai
                                        spesifikasi yang disepakati. Setiap barang diperiksa kualitas dan keasliannya
                                        sebelum dikemas. Pengiriman dilakukan menggunakan armada kami atau jasa
                                        ekspedisi rekanan dengan asuransi penuh.
                                    </p>
                                    <p class="text-[14px] text-slate-600 leading-relaxed">
                                        Nomor resi dan informasi tracking dikirimkan kepada Anda segera setelah barang
                                        berangkat dari gudang.
                                    </p>
                                </div>
                                <div class="space-y-3">
                                    <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider">Jaminan
                                        pengiriman</p>
                                    <ul class="space-y-2">
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Asuransi pengiriman penuh
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Notifikasi &amp; nomor resi real-time
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Pengemasan aman &amp; berlabel
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0 mt-0.5" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Surat jalan resmi disertakan
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div
                                class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center gap-3 flex-wrap">
                                <span class="text-[11px] text-slate-400 font-medium uppercase tracking-wider">Output
                                    tahap ini:</span>
                                <span
                                    class="inline-flex items-center gap-1.5 text-[12px] font-medium text-slate-600 bg-white border border-slate-200 px-3 py-1 rounded-lg">
                                    <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                    </svg>
                                    Surat Jalan &amp; Nomor Resi Pengiriman
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAHAP 6 --}}
                <div class="relative grid grid-cols-1 sm:grid-cols-[40px_1fr] gap-0 sm:gap-8">
                    <div class="hidden sm:flex flex-col items-center">
                        <div
                            class="w-10 h-10 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[13px] font-medium flex-shrink-0 relative z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>
                    <div class="pb-0">
                        <div class="bg-white border border-emerald-200 rounded-xl overflow-hidden">
                            <div class="px-6 py-5 border-b border-emerald-100 flex items-start gap-4">
                                <div
                                    class="sm:hidden w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[12px] font-medium flex-shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div class="flex-grow">
                                    <div class="flex items-center gap-3 flex-wrap">
                                        <h3 class="text-[16px] font-medium text-slate-900">Serah Terima &amp; Penerbitan
                                            Dokumen Akhir</h3>
                                        <span
                                            class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">
                                            Pengadaan selesai
                                        </span>
                                    </div>
                                    <p class="text-[13px] text-slate-500 mt-1">Estimasi waktu: <span
                                            class="font-medium text-slate-700">Hari yang sama dengan penerimaan
                                            barang</span></p>
                                </div>
                            </div>
                            <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="md:col-span-2">
                                    <p class="text-[14px] text-slate-600 leading-relaxed mb-4">
                                        Setelah barang diterima dan diperiksa oleh pihak instansi, kami menerbitkan
                                        seluruh dokumen penyelesaian transaksi. Dokumen-dokumen ini dapat langsung
                                        digunakan untuk keperluan laporan keuangan, pencatatan aset, dan pelaporan
                                        perpajakan instansi.
                                    </p>
                                    <p class="text-[14px] text-slate-600 leading-relaxed">
                                        Jika terdapat ketidaksesuaian barang dengan spesifikasi yang disepakati, kami
                                        berkomitmen untuk menyelesaikannya sesuai ketentuan dalam kontrak atau PO yang
                                        telah ditandatangani.
                                    </p>
                                </div>
                                <div class="space-y-3">
                                    <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider">Dokumen
                                        yang diterbitkan</p>
                                    <ul class="space-y-2">
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-emerald-500 flex-shrink-0 mt-0.5"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Berita Acara Serah Terima (BAST)
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-emerald-500 flex-shrink-0 mt-0.5"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Invoice resmi perusahaan
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-emerald-500 flex-shrink-0 mt-0.5"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            e-Faktur pajak (PPN)
                                        </li>
                                        <li class="flex items-start gap-2 text-[13px] text-slate-600">
                                            <svg class="w-4 h-4 text-emerald-500 flex-shrink-0 mt-0.5"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Sertifikat garansi barang
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div
                                class="px-6 py-4 bg-emerald-50 border-t border-emerald-100 flex items-center gap-3 flex-wrap">
                                <span
                                    class="text-[11px] text-emerald-700 font-medium uppercase tracking-wider">Pengadaan
                                    selesai:</span>
                                <span
                                    class="inline-flex items-center gap-1.5 text-[12px] font-medium text-emerald-700 bg-white border border-emerald-200 px-3 py-1 rounded-lg">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    BAST · Invoice · e-Faktur · Garansi
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


{{-- ============================================================
     RINGKASAN DOKUMEN
============================================================ --}}
<section class="bg-slate-50 border-b border-slate-200 py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="mb-10">
            <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-2">Kelengkapan Dokumen</p>
            <h2 class="text-2xl font-medium text-slate-900 tracking-tight mb-3">Semua dokumen pengadaan dalam satu
                proses</h2>
            <p class="text-[14px] text-slate-500 leading-relaxed max-w-xl">Setiap dokumen yang dihasilkan dari proses
                pengadaan kami dapat langsung digunakan untuk keperluan administrasi, audit, dan pelaporan instansi.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

            <div class="bg-white border border-slate-200 rounded-xl p-5 flex items-start gap-4">
                <div class="flex-shrink-0 w-9 h-9 bg-brand-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-[13px] font-medium text-slate-800 mb-1">Surat Penawaran Harga (SPH)</h3>
                    <p class="text-[12px] text-slate-500 leading-relaxed">Berkop perusahaan, ditandatangani pejabat
                        berwenang, dilengkapi stempel resmi.</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5 flex items-start gap-4">
                <div class="flex-shrink-0 w-9 h-9 bg-brand-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-[13px] font-medium text-slate-800 mb-1">Dokumen Legalitas Perusahaan</h3>
                    <p class="text-[12px] text-slate-500 leading-relaxed">NIB, NPWP, Akta Pendirian, dan dokumen
                        pendukung untuk proses administrasi.</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5 flex items-start gap-4">
                <div class="flex-shrink-0 w-9 h-9 bg-brand-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-[13px] font-medium text-slate-800 mb-1">Purchase Order &amp; Kontrak</h3>
                    <p class="text-[12px] text-slate-500 leading-relaxed">PO dari instansi dan kontrak pengadaan sebagai
                        dasar hukum transaksi kedua pihak.</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5 flex items-start gap-4">
                <div class="flex-shrink-0 w-9 h-9 bg-brand-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-[13px] font-medium text-slate-800 mb-1">Surat Jalan &amp; Bukti Kirim</h3>
                    <p class="text-[12px] text-slate-500 leading-relaxed">Surat jalan resmi dan nomor resi pengiriman
                        sebagai bukti barang telah dikirimkan.</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5 flex items-start gap-4">
                <div class="flex-shrink-0 w-9 h-9 bg-brand-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-[13px] font-medium text-slate-800 mb-1">Berita Acara Serah Terima (BAST)</h3>
                    <p class="text-[12px] text-slate-500 leading-relaxed">Dokumen serah terima resmi yang ditandatangani
                        kedua pihak saat barang diterima.</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5 flex items-start gap-4">
                <div class="flex-shrink-0 w-9 h-9 bg-brand-50 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-[13px] font-medium text-slate-800 mb-1">Invoice &amp; e-Faktur Pajak</h3>
                    <p class="text-[12px] text-slate-500 leading-relaxed">Invoice resmi dan faktur pajak elektronik
                        (PPN) untuk keperluan pelaporan perpajakan instansi.</p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ============================================================
     FAQ PENGADAAN
============================================================ --}}
<section class="bg-white border-b border-slate-200 py-16 lg:py-20">
    <div class="max-w-4xl mx-auto px-6 lg:px-8">

        <div class="mb-10">
            <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-2">FAQ</p>
            <h2 class="text-2xl font-medium text-slate-900 tracking-tight mb-3">Pertanyaan yang sering diajukan</h2>
            <p class="text-[14px] text-slate-500 leading-relaxed max-w-xl">Pertanyaan umum seputar prosedur dan
                mekanisme pengadaan di PT. Mitra Pengadaan Nusantara.</p>
        </div>

        <div class="space-y-3" x-data="{ open: null }">

            @php
            $faqs = [
            [
            'q' => 'Apakah bisa memesan barang yang tidak ada di katalog?',
            'a' => 'Ya. Kami melayani permintaan pengadaan di luar katalog yang tersedia. Sampaikan spesifikasi teknis
            dan kebutuhan Anda kepada tim kami, dan kami akan mencarikan produk yang sesuai beserta penawaran harganya.'
            ],
            [
            'q' => 'Berapa minimal pembelian untuk mendapatkan harga grosir?',
            'a' => 'Minimum pembelian untuk harga grosir berbeda-beda tergantung jenis komoditas. Untuk ATK dan logistik
            operasional, harga grosir berlaku mulai pembelian 5 karton atau lebih. Untuk perangkat IT dan furnitur,
            harga negosiasi berlaku mulai pembelian 5 unit atau lebih. Tim sales kami akan menyampaikan detail harga
            pada tahap konsultasi.'
            ],
            [
            'q' => 'Apakah tersedia layanan Term of Payment (ToP)?',
            'a' => 'Ya. Kami menyediakan sistem pembayaran bertempo yang dapat disesuaikan dengan siklus pencairan
            anggaran instansi Anda — baik pembayaran di muka, 30 hari, 45 hari, maupun skema lain yang disepakati dalam
            kontrak pengadaan.'
            ],
            [
            'q' => 'Dokumen apa saja yang bisa kami minta untuk keperluan audit?',
            'a' => 'Kami dapat menyediakan: Surat Penawaran Harga (SPH), NIB dan NPWP perusahaan, Akta Pendirian PT,
            Purchase Order (PO), Surat Jalan, Berita Acara Serah Terima (BAST), Invoice resmi, e-Faktur pajak (PPN),
            serta Sertifikat Garansi barang. Semua dokumen dapat diminta sesuai kebutuhan audit internal instansi.'
            ],
            [
            'q' => 'Apakah pengiriman mencakup seluruh wilayah Indonesia?',
            'a' => 'Ya. Kami melayani pengiriman ke seluruh wilayah Indonesia. Untuk Pulau Jawa, pengiriman dapat
            dilakukan menggunakan armada internal kami. Untuk luar Jawa, kami bekerja sama dengan ekspedisi rekanan
            terpercaya dengan asuransi pengiriman penuh.'
            ],
            [
            'q' => 'Bagaimana jika barang yang diterima tidak sesuai spesifikasi?',
            'a' => 'Setiap ketidaksesuaian barang dengan spesifikasi yang tertera dalam SPH dan PO akan kami tangani
            sesuai ketentuan kontrak. Kami berkomitmen untuk melakukan penggantian atau penyesuaian dalam waktu yang
            disepakati tanpa biaya tambahan bagi instansi.'
            ],
            ];
            @endphp

            @foreach ($faqs as $index => $faq)
            <div class="border border-slate-200 rounded-xl overflow-hidden" x-data="{ open: false }">
                <button @click="open = !open"
                    class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-slate-50 transition-colors"
                    :aria-expanded="open">
                    <span class="text-[14px] font-medium text-slate-800 pr-4">{{ $faq['q'] }}</span>
                    <svg class="w-4 h-4 text-slate-400 flex-shrink-0 transition-transform duration-200"
                        :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="open" x-transition:enter="transition duration-150 ease-out"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0" x-cloak>
                    <div class="px-6 pb-5 border-t border-slate-100">
                        <p class="text-[14px] text-slate-500 leading-relaxed pt-4">{{ $faq['a'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach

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
                <h2 class="text-[22px] font-medium text-white leading-snug mb-2">Siap memulai proses pengadaan?</h2>
                <p class="text-[14px] text-brand-200 leading-relaxed">Hubungi tim kami untuk konsultasi awal, permintaan
                    Surat Penawaran Harga, atau pertanyaan seputar prosedur pengadaan instansi Anda.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 flex-shrink-0">
                <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20memulai%20proses%20pengadaan%20dan%20meminta%20Surat%20Penawaran%20Harga."
                    target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-[14px] font-medium bg-white text-brand-800 rounded-lg hover:bg-brand-50 transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371 0-.57 0-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-4.255.949L3 3l1.395 4.126A9.869 9.869 0 003 12c0 5.514 4.486 10 10 10s10-4.486 10-10S17.514 2 12 2h-.004z" />
                    </svg>
                    Hubungi via WhatsApp
                </a>
                <a href="{{ route('komoditas') }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-[14px] font-medium text-white border border-brand-400 rounded-lg hover:bg-brand-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Lihat Komoditas
                </a>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endpush

@endsection