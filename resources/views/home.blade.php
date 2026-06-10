@extends('layouts.frontend')

{{-- OPTIMASI SEO ADVANCED PER HALAMAN --}}
@section('seo_title', 'PT. Mitra Pengadaan Nusantara | Vendor Pengadaan Barang & Komoditas Instansi Resmi')
@section('seo_description', 'Vendor Pengadaan Barang terpercaya dengan legalitas NIB resmi OSS-RBA. Melayani pengadaan
sarana prasarana, teknologi IT, furnitur kantor, dan logistik untuk instansi pemerintah dan swasta dengan transparansi
penuh.')

@section('content')

<!-- ============================================================
       HERO
  ============================================================ -->
<section class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            <div>
                <div
                    class="inline-flex items-center gap-2 px-3 py-1.5 bg-brand-50 rounded text-[11px] font-medium text-brand-800 tracking-wide uppercase mb-6">
                    <svg class="w-3.5 h-3.5 text-brand-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    Terdaftar OSS-RBA &middot; NIB Aktif &middot; NPWP Perusahaan
                </div>

                <h1
                    class="text-3xl sm:text-4xl lg:text-[2.6rem] font-medium text-slate-900 leading-tight tracking-tight mb-5">
                    Vendor pengadaan <span class="text-brand-600">barang &amp; komoditas</span> untuk instansi
                    pemerintah dan swasta
                </h1>

                <p class="text-[15px] text-slate-600 leading-relaxed mb-8 max-w-lg">
                    Kami melayani pengadaan perangkat IT, furnitur kantor, dan logistik operasional — skala besar maupun
                    berkala. Setiap transaksi dilengkapi SPH resmi, e-Faktur pajak, dan dokumen administrasi yang siap
                    digunakan untuk proses internal instansi Anda.
                </p>

                <div class="flex flex-col sm:flex-row gap-3 mb-8">
                    <a href="/katalog"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-[14px] font-medium bg-brand-600 text-white rounded-lg hover:bg-brand-800 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                        Jelajahi Katalog Produk
                    </a>
                    <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20meminta%20Surat%20Penawaran%20Harga%20untuk%20kebutuhan%20pengadaan%20kami."
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-[14px] font-medium text-slate-700 border border-slate-300 rounded-lg hover:bg-slate-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Minta Surat Penawaran
                    </a>
                </div>

                <div class="flex flex-wrap gap-x-5 gap-y-2">
                    <span class="flex items-center gap-1.5 text-[12px] text-slate-500">
                        <svg class="w-3.5 h-3.5 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                        </svg>
                        e-Faktur pajak tersedia
                    </span>
                    <span class="flex items-center gap-1.5 text-[12px] text-slate-500">
                        <svg class="w-3.5 h-3.5 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Term of Payment fleksibel
                    </span>
                    <span class="flex items-center gap-1.5 text-[12px] text-slate-500">
                        <svg class="w-3.5 h-3.5 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        Produk bergaransi resmi
                    </span>
                </div>
            </div>

            <div class="lg:ml-auto w-full max-w-sm mx-auto lg:mx-0">
                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white shadow-sm">
                    <div class="bg-brand-600 px-5 py-4">
                        <p class="text-[10px] font-medium text-brand-200 tracking-widest uppercase mb-1">Dokumen
                            Legalitas Perusahaan</p>
                        <h2 class="text-[15px] font-medium text-white">PT. Mitra Pengadaan Nusantara</h2>
                    </div>

                    <div class="divide-y divide-slate-100">

                        <div class="flex justify-between items-center px-5 py-3.5">
                            <span class="text-[12px] text-slate-500">Nomor Induk Berusaha (NIB)</span>
                            <div class="flex items-center gap-1.5">
                                <span id="card-nib"
                                    class="text-[12px] font-medium text-slate-800 font-mono">0101000012345</span>
                                <button onclick="copyDocNumber('card-nib', this)"
                                    class="text-slate-400 hover:text-brand-600 hover:bg-brand-50 p-1 rounded transition-colors focus:outline-none"
                                    title="Salin NIB">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex justify-between items-center px-5 py-3.5">
                            <span class="text-[12px] text-slate-500">NPWP Perusahaan</span>
                            <div class="flex items-center gap-1.5">
                                <span id="card-npwp"
                                    class="text-[12px] font-medium text-slate-800 font-mono">00.000.000.0-000.000</span>
                                <button onclick="copyDocNumber('card-npwp', this)"
                                    class="text-slate-400 hover:text-brand-600 hover:bg-brand-50 p-1 rounded transition-colors focus:outline-none"
                                    title="Salin NPWP">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex justify-between items-center px-5 py-3.5">
                            <span class="text-[12px] text-slate-500">Jenis Usaha</span>
                            <span class="text-[12px] font-medium text-slate-800 text-right">Perdagangan Besar &amp;
                                Pengadaan</span>
                        </div>

                        <div class="flex justify-between items-center px-5 py-3.5">
                            <span class="text-[12px] text-slate-500">Skala Usaha</span>
                            <span class="text-[12px] font-medium text-slate-800 text-right">Menengah — Partai &amp;
                                Eceran</span>
                        </div>

                        <div class="flex justify-between items-center px-5 py-3.5">
                            <span class="text-[12px] text-slate-500">Status Legalitas</span>
                            <span
                                class="inline-flex items-center gap-1.5 text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                Aktif &amp; Terverifikasi
                            </span>
                        </div>
                    </div>

                    <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100">
                        <p class="text-[11px] text-slate-500 leading-relaxed">Dokumen legalitas lengkap tersedia untuk
                            dilampirkan pada proses pengadaan, tender, atau keperluan administrasi instansi.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ============================================================
       TRUST BAR
  ============================================================ -->
<section class="bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-x divide-slate-200">

            <div class="flex items-start gap-3 py-5 px-4 lg:px-6">
                <div
                    class="flex-shrink-0 w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[12px] font-medium text-slate-800">NIB &amp; OSS terverifikasi</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Terdaftar resmi Kemenko BUMN</p>
                </div>
            </div>

            <div class="flex items-start gap-3 py-5 px-4 lg:px-6">
                <div
                    class="flex-shrink-0 w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[12px] font-medium text-slate-800">e-Faktur pajak lengkap</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Siap untuk pelaporan instansi</p>
                </div>
            </div>

            <div class="flex items-start gap-3 py-5 px-4 lg:px-6">
                <div
                    class="flex-shrink-0 w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[12px] font-medium text-slate-800">SPH &amp; dokumen resmi</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Berkop perusahaan, siap pakai</p>
                </div>
            </div>

            <div class="flex items-start gap-3 py-5 px-4 lg:px-6">
                <div
                    class="flex-shrink-0 w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-brand-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[12px] font-medium text-slate-800">Term of Payment</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Menyesuaikan siklus anggaran</p>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ============================================================
       KOMODITAS
  ============================================================ -->
<section class="bg-slate-50 border-b border-slate-200 py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="mb-10">
            <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-2">Kategori Komoditas</p>
            <h2 class="text-2xl font-medium text-slate-900 tracking-tight mb-3">Apa yang kami sediakan</h2>
            <p class="text-[14px] text-slate-600 leading-relaxed max-w-xl">Tiga kluster komoditas utama yang melayani
                kebutuhan pengadaan instansi — dari perangkat teknologi hingga perlengkapan operasional harian.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <!-- Kartu 1 -->
            <div
                class="bg-white border border-slate-200 rounded-xl p-6 hover:border-slate-300 hover:shadow-sm transition-all">
                <div class="w-9 h-9 bg-brand-50 rounded-lg flex items-center justify-center mb-5">
                    <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
                    </svg>
                </div>
                <h3 class="text-[14px] font-medium text-slate-900 mb-2">Perangkat keras &amp; teknologi IT</h3>
                <p class="text-[13px] text-slate-500 leading-relaxed mb-5">Komputer desktop, laptop enterprise,
                    proyektor ruang rapat, printer jaringan, scanner dokumen, dan suku cadang perangkat teknologi
                    informasi.</p>
                <ul class="space-y-2 pt-5 border-t border-slate-100">
                    <li class="flex items-center gap-2 text-[12px] text-slate-500">
                        <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        Spesifikasi teknis sesuai permintaan
                    </li>
                    <li class="flex items-center gap-2 text-[12px] text-slate-500">
                        <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        Garansi resmi distributor / pabrikan
                    </li>
                    <li class="flex items-center gap-2 text-[12px] text-slate-500">
                        <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        Pengiriman diasuransikan
                    </li>
                </ul>
            </div>

            <!-- Kartu 2 -->
            <div
                class="bg-white border border-slate-200 rounded-xl p-6 hover:border-slate-300 hover:shadow-sm transition-all">
                <div class="w-9 h-9 bg-brand-50 rounded-lg flex items-center justify-center mb-5">
                    <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h3 class="text-[14px] font-medium text-slate-900 mb-2">Furnitur &amp; perabot kantor</h3>
                <p class="text-[13px] text-slate-500 leading-relaxed mb-5">Meja rapat, kursi kerja ergonomis
                    bersertifikasi, lemari arsip baja, partisi ruangan modular, dan perlengkapan tata ruang kantor
                    modern.</p>
                <ul class="space-y-2 pt-5 border-t border-slate-100">
                    <li class="flex items-center gap-2 text-[12px] text-slate-500">
                        <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        Material dan dimensi dapat dikustomisasi
                    </li>
                    <li class="flex items-center gap-2 text-[12px] text-slate-500">
                        <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        Layanan instalasi di lokasi termasuk
                    </li>
                    <li class="flex items-center gap-2 text-[12px] text-slate-500">
                        <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        Harga kontrak untuk pengadaan rutin
                    </li>
                </ul>
            </div>

            <!-- Kartu 3 -->
            <div
                class="bg-white border border-slate-200 rounded-xl p-6 hover:border-slate-300 hover:shadow-sm transition-all">
                <div class="w-9 h-9 bg-brand-50 rounded-lg flex items-center justify-center mb-5">
                    <svg class="w-5 h-5 text-brand-600" fill="none" stroke="currentColor" stroke-width="1.5"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <h3 class="text-[14px] font-medium text-slate-900 mb-2">ATK &amp; logistik operasional</h3>
                <p class="text-[13px] text-slate-500 leading-relaxed mb-5">Kertas HVS partai besar, tinta printer
                    original bergaransi, alat tulis kantor, dan perlengkapan operasional harian untuk lembaga.</p>
                <ul class="space-y-2 pt-5 border-t border-slate-100">
                    <li class="flex items-center gap-2 text-[12px] text-slate-500">
                        <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        Pengiriman berkala terjadwal
                    </li>
                    <li class="flex items-center gap-2 text-[12px] text-slate-500">
                        <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        Harga grosir untuk volume besar
                    </li>
                    <li class="flex items-center gap-2 text-[12px] text-slate-500">
                        <svg class="w-3.5 h-3.5 text-brand-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        Kontrak suplai tahunan tersedia
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>


<!-- ============================================================
       MEKANISME PEMESANAN
  ============================================================ -->
<section class="bg-white border-b border-slate-200 py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="mb-10">
            <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-2">Mekanisme Pemesanan</p>
            <h2 class="text-2xl font-medium text-slate-900 tracking-tight mb-3">Prosedur pengadaan yang akuntabel</h2>
            <p class="text-[14px] text-slate-600 leading-relaxed max-w-xl">Alur kerja yang dirancang sesuai standar
                dokumentasi B2B instansi — dari pemilihan barang hingga serah terima resmi.</p>
        </div>

        <div
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-px bg-slate-200 border border-slate-200 rounded-xl overflow-hidden">

            <!-- Step 1 -->
            <div class="bg-white p-6">
                <div
                    class="w-7 h-7 bg-brand-600 text-white rounded-full flex items-center justify-center text-[12px] font-medium mb-4">
                    1</div>
                <h3 class="text-[13px] font-medium text-slate-900 mb-2">Pilih &amp; catat SKU</h3>
                <p class="text-[12px] text-slate-500 leading-relaxed mb-3">Telusuri katalog digital, catat kode SKU dan
                    spesifikasi teknis yang dibutuhkan oleh instansi Anda.</p>
                <span
                    class="inline-flex items-center gap-1.5 text-[11px] font-medium text-brand-700 bg-brand-50 px-2 py-1 rounded">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Daftar Kebutuhan
                </span>
            </div>

            <!-- Step 2 -->
            <div class="bg-white p-6">
                <div
                    class="w-7 h-7 bg-brand-600 text-white rounded-full flex items-center justify-center text-[12px] font-medium mb-4">
                    2</div>
                <h3 class="text-[13px] font-medium text-slate-900 mb-2">Konsultasi &amp; negosiasi</h3>
                <p class="text-[12px] text-slate-500 leading-relaxed mb-3">Diskusikan volume, harga satuan, jadwal
                    pengiriman, dan metode pembayaran bersama tim sales kami.</p>
                <span
                    class="inline-flex items-center gap-1.5 text-[11px] font-medium text-brand-700 bg-brand-50 px-2 py-1 rounded">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    Konsultasi Gratis
                </span>
            </div>

            <!-- Step 3 -->
            <div class="bg-white p-6">
                <div
                    class="w-7 h-7 bg-brand-600 text-white rounded-full flex items-center justify-center text-[12px] font-medium mb-4">
                    3</div>
                <h3 class="text-[13px] font-medium text-slate-900 mb-2">Terima SPH resmi</h3>
                <p class="text-[12px] text-slate-500 leading-relaxed mb-3">Kami menerbitkan Surat Penawaran Harga berkop
                    perusahaan, dilengkapi dokumen legalitas dan NPWP.</p>
                <span
                    class="inline-flex items-center gap-1.5 text-[11px] font-medium text-brand-700 bg-brand-50 px-2 py-1 rounded">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    Dokumen Resmi
                </span>
            </div>

            <!-- Step 4 -->
            <div class="bg-white p-6">
                <div
                    class="w-7 h-7 bg-brand-600 text-white rounded-full flex items-center justify-center text-[12px] font-medium mb-4">
                    4</div>
                <h3 class="text-[13px] font-medium text-slate-900 mb-2">PO ditandatangani &amp; pengiriman</h3>
                <p class="text-[12px] text-slate-500 leading-relaxed mb-3">Setelah Purchase Order disepakati, barang
                    dikemas dan dikirim dengan asuransi penuh disertai Berita Acara.</p>
                <span
                    class="inline-flex items-center gap-1.5 text-[11px] font-medium text-brand-700 bg-brand-50 px-2 py-1 rounded">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                    Berita Acara Terima
                </span>
            </div>

        </div>
    </div>
</section>


<!-- ============================================================
       KEUNGGULAN + DOKUMEN
  ============================================================ -->
<section class="bg-slate-50 border-b border-slate-200 py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16">

            <!-- Kiri: Keunggulan -->
            <div>
                <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-2">Keunggulan Layanan</p>
                <h2 class="text-2xl font-medium text-slate-900 tracking-tight mb-3">Yang membedakan kami</h2>
                <p class="text-[14px] text-slate-600 leading-relaxed mb-7">Standar pelayanan yang memudahkan proses
                    administrasi pengadaan dari sisi instansi Anda.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div class="flex gap-3 p-4 bg-white border border-slate-200 rounded-xl">
                        <div class="flex-shrink-0 w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-[13px] font-medium text-slate-800 mb-1">e-Faktur pajak</h4>
                            <p class="text-[12px] text-slate-500 leading-relaxed">Siap menerbitkan faktur pajak
                                elektronik untuk kebutuhan pelaporan instansi.</p>
                        </div>
                    </div>

                    <div class="flex gap-3 p-4 bg-white border border-slate-200 rounded-xl">
                        <div class="flex-shrink-0 w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-[13px] font-medium text-slate-800 mb-1">Produk original bergaransi</h4>
                            <p class="text-[12px] text-slate-500 leading-relaxed">Keaslian barang dijamin dengan dokumen
                                garansi resmi dari distributor.</p>
                        </div>
                    </div>

                    <div class="flex gap-3 p-4 bg-white border border-slate-200 rounded-xl">
                        <div class="flex-shrink-0 w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-[13px] font-medium text-slate-800 mb-1">Term of Payment fleksibel</h4>
                            <p class="text-[12px] text-slate-500 leading-relaxed">Jadwal pembayaran menyesuaikan siklus
                                pencairan anggaran instansi.</p>
                        </div>
                    </div>

                    <div class="flex gap-3 p-4 bg-white border border-slate-200 rounded-xl">
                        <div class="flex-shrink-0 w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-[13px] font-medium text-slate-800 mb-1">Pengiriman diasuransikan</h4>
                            <p class="text-[12px] text-slate-500 leading-relaxed">Armada terpantau langsung, asuransi
                                penuh hingga tiba di lokasi tujuan.</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Kanan: Dokumen -->
            <div>
                <p class="text-[11px] font-medium text-brand-600 tracking-widest uppercase mb-2">Kelengkapan Dokumen</p>
                <h2 class="text-2xl font-medium text-slate-900 tracking-tight mb-3">Dokumen yang tersedia</h2>
                <p class="text-[14px] text-slate-600 leading-relaxed mb-7">Semua dokumen administrasi disiapkan dan
                    dapat dilampirkan sesuai kebutuhan proses pengadaan Anda.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                    <div class="flex items-center gap-3 p-4 bg-white border border-slate-200 rounded-xl">
                        <svg class="w-5 h-5 text-brand-600 flex-shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                        </svg>
                        <div>
                            <p class="text-[13px] font-medium text-slate-800">e-Faktur Pajak</p>
                            <p class="text-[11px] text-slate-500">Siap diterbitkan</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-4 bg-white border border-slate-200 rounded-xl">
                        <svg class="w-5 h-5 text-brand-600 flex-shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <div>
                            <p class="text-[13px] font-medium text-slate-800">SPH Resmi</p>
                            <p class="text-[11px] text-slate-500">Berkop perusahaan</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-4 bg-white border border-slate-200 rounded-xl">
                        <svg class="w-5 h-5 text-brand-600 flex-shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <div>
                            <p class="text-[13px] font-medium text-slate-800">NPWP &amp; NIB</p>
                            <p class="text-[11px] text-slate-500">Terdaftar aktif</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-4 bg-white border border-slate-200 rounded-xl">
                        <svg class="w-5 h-5 text-brand-600 flex-shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <div>
                            <p class="text-[13px] font-medium text-slate-800">Berita Acara</p>
                            <p class="text-[11px] text-slate-500">Serah terima resmi</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-4 bg-white border border-slate-200 rounded-xl">
                        <svg class="w-5 h-5 text-brand-600 flex-shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                        </svg>
                        <div>
                            <p class="text-[13px] font-medium text-slate-800">Sertifikat Garansi</p>
                            <p class="text-[11px] text-slate-500">Dari distributor resmi</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 p-4 bg-white border border-slate-200 rounded-xl">
                        <svg class="w-5 h-5 text-brand-600 flex-shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                        <div>
                            <p class="text-[13px] font-medium text-slate-800">Laporan Pengiriman</p>
                            <p class="text-[11px] text-slate-500">Tracking &amp; bukti kirim</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- ============================================================
       CTA STRIP
  ============================================================ -->
<section class="bg-brand-600 py-14">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
            <div class="max-w-xl">
                <h2 class="text-[22px] font-medium text-white leading-snug mb-2">Butuh vendor pengadaan yang siap secara
                    administrasi?</h2>
                <p class="text-[14px] text-brand-200 leading-relaxed">Hubungi tim kami untuk konsultasi kebutuhan,
                    permintaan Surat Penawaran Harga, atau informasi teknis mengenai komoditas yang diperlukan instansi
                    Anda.</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 flex-shrink-0">
                <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20berdiskusi%20mengenai%20rencana%20pengadaan%20instansi%20kami."
                    target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-[14px] font-medium bg-white text-brand-800 rounded-lg hover:bg-brand-50 transition-colors">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.67-.51-.173-.008-.371 0-.57 0-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421-7.403h-.004a9.87 9.87 0 00-4.255.949L3 3l1.395 4.126A9.869 9.869 0 003 12c0 5.514 4.486 10 10 10s10-4.486 10-10S17.514 2 12 2h-.004z" />
                    </svg>
                    WhatsApp Sekarang
                </a>
                <a href="tel:+62218998123"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-[14px] font-medium text-white border border-brand-400 rounded-lg hover:bg-brand-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    Telepon Kantor
                </a>
            </div>
        </div>
    </div>
</section>



<style>
/* Pengaturan area galeri */
.galeri-statis {
    padding: 40px 20px;
    text-align: center;
    font-family: sans-serif;
}

.galeri-statis h2 {
    margin-bottom: 30px;
    color: #333;
}

/* Mengatur susunan 10 foto (Responsif) */
.grid-10-foto {
    display: grid;
    /* Otomatis membuat kolom dengan lebar minimal 200px */
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    /* Jarak antar foto */
    max-width: 1200px;
    margin: 0 auto;
}

/* Wadah untuk masing-masing foto */
.foto-item {
    width: 100%;
    aspect-ratio: 1 / 1;
    /* Memaksa kotak sempurna (persegi panjang akan di-crop otomatis) */
    border-radius: 8px;
    /* Sudut agak membulat */
    overflow: hidden;
    background-color: #f4f4f4;
    /* Warna abu-abu sebelum gambar muncul */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    /* Sedikit bayangan statis */
}

/* Memastikan gambar memenuhi wadahnya tanpa gepeng */
.foto-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
</style>

<script>
function copyDocNumber(elementId, btnElement) {
    const textToCopy = document.getElementById(elementId).innerText;

    navigator.clipboard.writeText(textToCopy).then(() => {
        const originalIcon = btnElement.innerHTML;

        // Ubah menjadi icon centang dengan transisi warna ke hijau
        btnElement.innerHTML =
            `<svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>`;

        setTimeout(() => {
            btnElement.innerHTML = originalIcon;
        }, 2000);
    }).catch(err => {
        console.error('Gagal menyalin:', err);
    });
}
</script>
@endsection