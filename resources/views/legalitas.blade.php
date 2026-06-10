@extends('layouts.frontend')

@section('seo_title', 'Legalitas Perusahaan | PT. Mitra Pengadaan Nusantara')
@section('seo_description', 'Dokumen legalitas lengkap PT. Mitra Pengadaan Nusantara — NIB aktif terdaftar OSS-RBA, NPWP
perusahaan, Akta Pendirian, dan seluruh izin usaha yang diperlukan untuk proses pengadaan instansi pemerintah dan
swasta.')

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
            <span class="text-slate-600 font-medium">Legalitas</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-end">
            <div>
                <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-3">Legalitas Perusahaan
                </p>
                <h1 class="text-3xl lg:text-4xl font-medium text-slate-900 tracking-tight leading-snug mb-4">
                    Dokumen izin usaha yang aktif dan terverifikasi
                </h1>
                <p class="text-[15px] text-slate-500 leading-relaxed max-w-lg">
                    Seluruh dokumen legalitas PT. Mitra Pengadaan Nusantara terdaftar secara resmi dan dapat dilampirkan
                    untuk keperluan proses pengadaan, tender, maupun verifikasi administrasi instansi Anda.
                </p>
            </div>
            <div class="lg:text-right flex flex-col sm:flex-row lg:justify-end items-start sm:items-center gap-3">
                <span
                    class="inline-flex items-center gap-2 px-4 py-2 text-[12px] font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-lg">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    Semua dokumen aktif &amp; valid
                </span>
                <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20meminta%20salinan%20dokumen%20legalitas%20PT.%20Mitra%20Pengadaan%20Nusantara%20untuk%20keperluan%20pengadaan."
                    target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 px-5 py-2.5 text-[13px] font-medium bg-brand-600 text-white rounded-lg hover:bg-brand-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Minta Salinan Dokumen
                </a>
            </div>
        </div>
    </div>
</section>


{{-- ============================================================
     IDENTITAS PERUSAHAAN
============================================================ --}}
<section class="bg-slate-50 border-b border-slate-200 py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="mb-10">
            <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-2">Profil Perusahaan</p>
            <h2 class="text-2xl font-medium text-slate-900 tracking-tight mb-3">Identitas badan hukum</h2>
            <p class="text-[14px] text-slate-500 leading-relaxed max-w-xl">Data identitas resmi perusahaan sebagaimana
                tercatat dalam sistem pemerintah dan dokumen hukum yang berlaku.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Kartu utama identitas --}}
            <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl overflow-hidden">
                <div class="bg-brand-600 px-6 py-5">
                    <p class="text-[10px] font-medium text-brand-200 tracking-widest uppercase mb-1">Badan Hukum
                        Terdaftar</p>
                    <h3 class="text-[18px] font-medium text-white">PT. Mitra Pengadaan Nusantara</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    <div class="grid grid-cols-1 sm:grid-cols-2">
                        <div class="px-6 py-4 border-r-0 sm:border-r border-slate-100">
                            <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Bentuk Badan Hukum</p>
                            <p class="text-[14px] font-medium text-slate-800">Perseroan Terbatas (PT)</p>
                        </div>
                        <div class="px-6 py-4 border-t sm:border-t-0 border-slate-100">
                            <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Tanggal Pendirian</p>
                            <p class="text-[14px] font-medium text-slate-800">DD Bulan YYYY</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2">
                        <div class="px-6 py-4 border-r-0 sm:border-r border-slate-100">
                            <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Bidang Usaha Utama</p>
                            <p class="text-[14px] font-medium text-slate-800">Perdagangan Besar &amp; Pengadaan Barang
                            </p>
                        </div>
                        <div class="px-6 py-4 border-t sm:border-t-0 border-slate-100">
                            <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Skala Usaha</p>
                            <p class="text-[14px] font-medium text-slate-800">Menengah — Partai &amp; Eceran</p>
                        </div>
                    </div>
                    <div class="px-6 py-4">
                        <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Alamat Kantor Terdaftar</p>
                        <p class="text-[14px] font-medium text-slate-800">Jl. Contoh No. 123, Kelurahan, Kecamatan,
                            Kota/Kabupaten, Provinsi, Kode Pos</p>
                    </div>
                    <div class="px-6 py-4">
                        <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Akta Pendirian</p>
                        <p class="text-[14px] font-medium text-slate-800">Akta No. XX, Notaris [Nama Notaris], S.H.,
                            M.Kn. — tertanggal DD Bulan YYYY</p>
                    </div>
                </div>
            </div>

            {{-- Kartu status --}}
            <div class="space-y-4">
                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-9 h-9 bg-emerald-50 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <span
                            class="text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200">Aktif</span>
                    </div>
                    <h4 class="text-[13px] font-medium text-slate-800 mb-1">Status Badan Hukum</h4>
                    <p class="text-[12px] text-slate-500 leading-relaxed">Perusahaan terdaftar aktif sebagai badan hukum
                        Perseroan Terbatas sesuai ketentuan hukum yang berlaku di Indonesia.</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-9 h-9 bg-brand-50 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                            </svg>
                        </div>
                        <span
                            class="text-[11px] font-medium text-brand-700 bg-brand-50 px-2.5 py-1 rounded-lg border border-brand-100">Terverifikasi</span>
                    </div>
                    <h4 class="text-[13px] font-medium text-slate-800 mb-1">Terdaftar OSS-RBA</h4>
                    <p class="text-[12px] text-slate-500 leading-relaxed">NIB diterbitkan melalui sistem Online Single
                        Submission Risk-Based Approach (OSS-RBA) Kementerian Koordinator Bidang Perekonomian.</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-5">
                    <div class="flex items-start justify-between mb-4">
                        <div class="w-9 h-9 bg-brand-50 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                            </svg>
                        </div>
                        <span
                            class="text-[11px] font-medium text-brand-700 bg-brand-50 px-2.5 py-1 rounded-lg border border-brand-100">Aktif</span>
                    </div>
                    <h4 class="text-[13px] font-medium text-slate-800 mb-1">Wajib Pajak Terdaftar</h4>
                    <p class="text-[12px] text-slate-500 leading-relaxed">Terdaftar sebagai Wajib Pajak aktif di
                        Direktorat Jenderal Pajak dan dapat menerbitkan e-Faktur pajak untuk setiap transaksi.</p>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ============================================================
     DOKUMEN LEGALITAS DETAIL
============================================================ --}}
<section class="bg-white border-b border-slate-200 py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="mb-10">
            <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-2">Dokumen Resmi</p>
            <h2 class="text-2xl font-medium text-slate-900 tracking-tight mb-3">Kelengkapan dokumen izin usaha</h2>
            <p class="text-[14px] text-slate-500 leading-relaxed max-w-xl">Seluruh dokumen di bawah dapat diminta
                salinannya untuk dilampirkan dalam proses pengadaan, verifikasi vendor, atau keperluan administrasi
                lainnya.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- NIB --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all">
                <div class="px-6 py-5 flex items-start gap-4">
                    <div class="flex-shrink-0 w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                    <div class="flex-grow">
                        <div class="flex items-start justify-between gap-3 mb-1">
                            <h3 class="text-[14px] font-medium text-slate-900">Nomor Induk Berusaha (NIB)</h3>
                            <span
                                class="flex-shrink-0 inline-flex items-center gap-1 text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                Aktif
                            </span>
                        </div>
                        <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Nomor Induk Berusaha merupakan
                            identitas tunggal pengganti TDP, API, dan izin-izin lainnya, diterbitkan oleh sistem OSS-RBA
                            sebagai tanda terdaftarnya perusahaan secara resmi.</p>
                        <div class="grid grid-cols-2 gap-3 pt-4 border-t border-slate-100">
                            <div>
                                <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Nomor NIB</p>
                                <p class="text-[13px] font-medium text-slate-700">0101000012345</p>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Diterbitkan oleh</p>
                                <p class="text-[13px] font-medium text-slate-700">OSS Kemenko Perekonomian</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- NPWP --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all">
                <div class="px-6 py-5 flex items-start gap-4">
                    <div class="flex-shrink-0 w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                        </svg>
                    </div>
                    <div class="flex-grow">
                        <div class="flex items-start justify-between gap-3 mb-1">
                            <h3 class="text-[14px] font-medium text-slate-900">Nomor Pokok Wajib Pajak (NPWP)</h3>
                            <span
                                class="flex-shrink-0 inline-flex items-center gap-1 text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                Aktif
                            </span>
                        </div>
                        <p class="text-[13px] text-slate-500 leading-relaxed mb-4">NPWP Badan terdaftar aktif di Kantor
                            Pelayanan Pajak (KPP). Perusahaan memenuhi kewajiban perpajakan dan dapat menerbitkan Faktur
                            Pajak Masukan (e-Faktur) untuk setiap transaksi pengadaan.</p>
                        <div class="grid grid-cols-2 gap-3 pt-4 border-t border-slate-100">
                            <div>
                                <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Nomor NPWP</p>
                                <p class="text-[13px] font-medium text-slate-700">00.000.000.0-000.000</p>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Terdaftar di</p>
                                <p class="text-[13px] font-medium text-slate-700">KPP Pratama [Nama KPP]</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Akta Pendirian --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all">
                <div class="px-6 py-5 flex items-start gap-4">
                    <div class="flex-shrink-0 w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="flex-grow">
                        <div class="flex items-start justify-between gap-3 mb-1">
                            <h3 class="text-[14px] font-medium text-slate-900">Akta Pendirian &amp; Perubahannya</h3>
                            <span
                                class="flex-shrink-0 inline-flex items-center gap-1 text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                Berlaku
                            </span>
                        </div>
                        <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Akta Pendirian PT yang dibuat di
                            hadapan Notaris berwenang dan telah mendapat pengesahan dari Kementerian Hukum dan HAM
                            Republik Indonesia sebagai dasar hukum keberadaan badan usaha.</p>
                        <div class="grid grid-cols-2 gap-3 pt-4 border-t border-slate-100">
                            <div>
                                <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Nomor Akta</p>
                                <p class="text-[13px] font-medium text-slate-700">No. XX Tgl. DD/MM/YYYY</p>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Disahkan oleh</p>
                                <p class="text-[13px] font-medium text-slate-700">Kemenkumham RI</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KBLI --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all">
                <div class="px-6 py-5 flex items-start gap-4">
                    <div class="flex-shrink-0 w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div class="flex-grow">
                        <div class="flex items-start justify-between gap-3 mb-1">
                            <h3 class="text-[14px] font-medium text-slate-900">Klasifikasi Baku Lapangan Usaha (KBLI)
                            </h3>
                            <span
                                class="flex-shrink-0 inline-flex items-center gap-1 text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                Terdaftar
                            </span>
                        </div>
                        <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Kode KBLI yang terdaftar dalam NIB
                            mencakup ruang lingkup kegiatan usaha perdagangan besar dan pengadaan barang untuk instansi.
                        </p>
                        <div class="pt-4 border-t border-slate-100 space-y-2">
                            <div class="flex items-start gap-3">
                                <span
                                    class="flex-shrink-0 text-[12px] font-mono font-medium text-brand-700 bg-brand-50 border border-brand-100 px-2 py-0.5 rounded">46900</span>
                                <span class="text-[12px] text-slate-600">Perdagangan besar berbagai macam barang</span>
                            </div>
                            <div class="flex items-start gap-3">
                                <span
                                    class="flex-shrink-0 text-[12px] font-mono font-medium text-brand-700 bg-brand-50 border border-brand-100 px-2 py-0.5 rounded">46510</span>
                                <span class="text-[12px] text-slate-600">Perdagangan besar komputer, perlengkapan
                                    komputer, dan piranti lunak</span>
                            </div>
                            <div class="flex items-start gap-3">
                                <span
                                    class="flex-shrink-0 text-[12px] font-mono font-medium text-brand-700 bg-brand-50 border border-brand-100 px-2 py-0.5 rounded">46659</span>
                                <span class="text-[12px] text-slate-600">Perdagangan besar mesin kantor dan industri
                                    lainnya</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PKP / e-Faktur --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all">
                <div class="px-6 py-5 flex items-start gap-4">
                    <div class="flex-shrink-0 w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                        </svg>
                    </div>
                    <div class="flex-grow">
                        <div class="flex items-start justify-between gap-3 mb-1">
                            <h3 class="text-[14px] font-medium text-slate-900">Pengusaha Kena Pajak (PKP) &amp; e-Faktur
                            </h3>
                            <span
                                class="flex-shrink-0 inline-flex items-center gap-1 text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                Terdaftar PKP
                            </span>
                        </div>
                        <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Perusahaan berstatus Pengusaha Kena
                            Pajak (PKP) yang terdaftar resmi di DJP. Kami dapat menerbitkan e-Faktur pajak elektronik
                            yang sah untuk setiap transaksi pengadaan, sesuai ketentuan perpajakan yang berlaku.</p>
                        <div class="grid grid-cols-2 gap-3 pt-4 border-t border-slate-100">
                            <div>
                                <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Status PKP</p>
                                <p class="text-[13px] font-medium text-slate-700">Dikukuhkan PKP</p>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Dapat menerbitkan
                                </p>
                                <p class="text-[13px] font-medium text-slate-700">e-Faktur (Faktur Pajak Masukan)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rekening Perusahaan --}}
            <div
                class="bg-white border border-slate-200 rounded-xl overflow-hidden hover:border-slate-300 hover:shadow-sm transition-all">
                <div class="px-6 py-5 flex items-start gap-4">
                    <div class="flex-shrink-0 w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <div class="flex-grow">
                        <div class="flex items-start justify-between gap-3 mb-1">
                            <h3 class="text-[14px] font-medium text-slate-900">Rekening Perusahaan &amp; Referensi Bank
                            </h3>
                            <span
                                class="flex-shrink-0 inline-flex items-center gap-1 text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                Aktif
                            </span>
                        </div>
                        <p class="text-[13px] text-slate-500 leading-relaxed mb-4">Rekening perusahaan atas nama badan
                            hukum PT. Mitra Pengadaan Nusantara. Referensi bank dan Koran rekening 3 bulan terakhir
                            tersedia atas permintaan untuk keperluan verifikasi instansi.</p>
                        <div class="grid grid-cols-2 gap-3 pt-4 border-t border-slate-100">
                            <div>
                                <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Nama Bank</p>
                                <p class="text-[13px] font-medium text-slate-700">[Nama Bank]</p>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-400 uppercase tracking-wider mb-1">Atas Nama</p>
                                <p class="text-[13px] font-medium text-slate-700">PT. Mitra Pengadaan Nusantara</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


{{-- ============================================================
     DOKUMEN YANG DAPAT DIMINTA
============================================================ --}}
<section class="bg-slate-50 border-b border-slate-200 py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">

            <div>
                <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-2">Permintaan Dokumen</p>
                <h2 class="text-2xl font-medium text-slate-900 tracking-tight mb-3">Dokumen yang dapat kami sediakan
                </h2>
                <p class="text-[14px] text-slate-500 leading-relaxed mb-8">Semua dokumen di bawah tersedia dalam bentuk
                    salinan digital (PDF scan) maupun fotokopi berlegalisir, sesuai permintaan instansi Anda.</p>

                <div class="space-y-3">
                    @php
                    $documents = [
                    ['label' => 'Salinan NIB (OSS-RBA)', 'note' => 'PDF resmi dari sistem OSS'],
                    ['label' => 'Salinan NPWP Perusahaan', 'note' => 'Kartu NPWP badan usaha'],
                    ['label' => 'Akta Pendirian PT', 'note' => 'Beserta lembar pengesahan Kemenkumham'],
                    ['label' => 'Akta Perubahan (jika ada)', 'note' => 'Dokumen perubahan terakhir yang berlaku'],
                    ['label' => 'Surat Keterangan Domisili', 'note' => 'Domisili kantor terdaftar'],
                    ['label' => 'Surat Pengukuhan PKP', 'note' => 'Dari Kantor Pelayanan Pajak'],
                    ['label' => 'Koran Rekening 3 Bulan Terakhir', 'note' => 'Atas permintaan untuk verifikasi
                    finansial'],
                    ['label' => 'Referensi Bank', 'note' => 'Surat keterangan dari bank terdaftar'],
                    ['label' => 'Profil Perusahaan (Company Profile)', 'note' => 'Dokumen presentasi resmi perusahaan'],
                    ];
                    @endphp

                    @foreach ($documents as $doc)
                    <div class="flex items-center gap-3 p-4 bg-white border border-slate-200 rounded-xl">
                        <div class="flex-shrink-0 w-7 h-7 bg-brand-50 rounded-lg flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="flex-grow">
                            <p class="text-[13px] font-medium text-slate-800">{{ $doc['label'] }}</p>
                            <p class="text-[11px] text-slate-400">{{ $doc['note'] }}</p>
                        </div>
                        <svg class="w-4 h-4 text-slate-300 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Panel cara meminta dokumen --}}
            <div class="space-y-5">
                <div>
                    <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-2">Cara Meminta
                        Dokumen</p>
                    <h2 class="text-2xl font-medium text-slate-900 tracking-tight mb-3">Prosedur permintaan salinan</h2>
                    <p class="text-[14px] text-slate-500 leading-relaxed">Permintaan salinan dokumen legalitas dapat
                        disampaikan melalui WhatsApp atau email resmi kami. Dokumen akan dikirimkan dalam 1×24 jam
                        kerja.</p>
                </div>

                {{-- Step request dokumen --}}
                <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
                    <div class="divide-y divide-slate-100">
                        <div class="p-5 flex items-start gap-4">
                            <div
                                class="flex-shrink-0 w-7 h-7 bg-brand-600 text-white rounded-full flex items-center justify-center text-[12px] font-medium">
                                1</div>
                            <div>
                                <h4 class="text-[13px] font-medium text-slate-800 mb-1">Hubungi tim kami</h4>
                                <p class="text-[12px] text-slate-500 leading-relaxed">Sampaikan permintaan dokumen via
                                    WhatsApp atau email dengan menyebutkan nama instansi dan dokumen yang dibutuhkan.
                                </p>
                            </div>
                        </div>
                        <div class="p-5 flex items-start gap-4">
                            <div
                                class="flex-shrink-0 w-7 h-7 bg-brand-600 text-white rounded-full flex items-center justify-center text-[12px] font-medium">
                                2</div>
                            <div>
                                <h4 class="text-[13px] font-medium text-slate-800 mb-1">Konfirmasi kebutuhan</h4>
                                <p class="text-[12px] text-slate-500 leading-relaxed">Tim kami akan mengkonfirmasi
                                    daftar dokumen yang diminta dan memastikan kelengkapannya sesuai keperluan instansi.
                                </p>
                            </div>
                        </div>
                        <div class="p-5 flex items-start gap-4">
                            <div
                                class="flex-shrink-0 w-7 h-7 bg-brand-600 text-white rounded-full flex items-center justify-center text-[12px] font-medium">
                                3</div>
                            <div>
                                <h4 class="text-[13px] font-medium text-slate-800 mb-1">Dokumen dikirimkan</h4>
                                <p class="text-[12px] text-slate-500 leading-relaxed">Salinan dokumen dalam format PDF
                                    dikirimkan via email atau WhatsApp dalam waktu 1×24 jam kerja setelah konfirmasi.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kontak langsung --}}
                <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-4">
                    <p class="text-[12px] font-medium text-slate-500 uppercase tracking-wider">Hubungi kami langsung</p>
                    <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20dari%20%5BNama%20Instansi%5D%20ingin%20meminta%20salinan%20dokumen%20legalitas%20PT.%20Mitra%20Pengadaan%20Nusantara%20untuk%20keperluan%20verifikasi%20vendor."
                        target="_blank" rel="noopener noreferrer"
                        class="flex items-center gap-3 p-3 bg-slate-50 border border-slate-200 rounded-lg hover:border-slate-300 hover:bg-slate-100 transition-colors">
                        <div class="w-8 h-8 bg-emerald-500 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371 0-.57 0-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-4.255.949L3 3l1.395 4.126A9.869 9.869 0 003 12c0 5.514 4.486 10 10 10s10-4.486 10-10S17.514 2 12 2h-.004z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[13px] font-medium text-slate-800">WhatsApp</p>
                            <p class="text-[12px] text-slate-500">0811-2345-6789 — Respon dalam 1×24 jam</p>
                        </div>
                        <svg class="w-4 h-4 text-slate-300 ml-auto" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    <a href="mailto:pengadaan@mitranusantara.co.id"
                        class="flex items-center gap-3 p-3 bg-slate-50 border border-slate-200 rounded-lg hover:border-slate-300 hover:bg-slate-100 transition-colors">
                        <div class="w-8 h-8 bg-brand-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[13px] font-medium text-slate-800">Email Resmi</p>
                            <p class="text-[12px] text-slate-500">pengadaan@mitranusantara.co.id</p>
                        </div>
                        <svg class="w-4 h-4 text-slate-300 ml-auto" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                {{-- Catatan keamanan --}}
                <div class="flex items-start gap-3 p-4 bg-slate-50 border border-slate-200 rounded-xl">
                    <svg class="w-4 h-4 text-slate-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-[12px] text-slate-500 leading-relaxed">Permintaan dokumen hanya dilayani untuk
                        keperluan verifikasi vendor, proses pengadaan, atau audit resmi. Seluruh dokumen yang kami
                        kirimkan adalah salinan resmi dan dapat dipertanggungjawabkan keasliannya.</p>
                </div>

            </div>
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
                <h2 class="text-[22px] font-medium text-white leading-snug mb-2">Perlu dokumen legalitas untuk proses
                    pengadaan Anda?</h2>
                <p class="text-[14px] text-brand-200 leading-relaxed">Hubungi tim kami untuk mendapatkan salinan dokumen
                    legalitas lengkap, atau mulai diskusikan kebutuhan pengadaan instansi Anda sekarang.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 flex-shrink-0">
                <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20meminta%20salinan%20dokumen%20legalitas%20untuk%20keperluan%20verifikasi%20vendor."
                    target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-[14px] font-medium bg-white text-brand-800 rounded-lg hover:bg-brand-50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Minta Salinan Dokumen
                </a>
                <a href="{{ route('cara-order') }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-[14px] font-medium text-white border border-brand-400 rounded-lg hover:bg-brand-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    Cara Pemesanan
                </a>
            </div>
        </div>
    </div>
</section>

@endsection