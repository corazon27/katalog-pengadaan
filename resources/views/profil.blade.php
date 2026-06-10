@extends('layouts.frontend')

{{-- CONFIGURASI SEO ADVANCED PER HALAMAN --}}
@section('seo_title', 'Profil CV Abadi Jaya Mitra | Supplier Pengadaan Barang & Instansi Resmi')
@section('seo_description', 'Mengenal CV Abadi Jaya Mitra, perusahaan General Supplier resmi terdaftar di OSS. Mitra
terpercaya pengadaan ATK, komputer, mesin kantor, dan alat rumah tangga.')

@section('content')

{{-- 1. HERO SECTION --}}
<section class="relative bg-slate-900 py-20 lg:py-28 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(30,58,138,0.2),transparent_50%)]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center min-w-0">
        <span
            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-400/20 text-blue-400 text-xs font-semibold uppercase tracking-wider mb-4">
            CV Abadi Jaya Mitra
        </span>
        <h1
            class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight max-w-4xl mx-auto leading-tight whitespace-normal break-words">
            Menjadi Mitra Strategis Terpercaya dalam Rantai Pasok Pengadaan Barang Nasional
        </h1>
        <p class="mt-4 text-base sm:text-lg text-slate-400 max-w-2xl mx-auto leading-relaxed">
            Hadir sebagai penyedia komoditas umum berbadan hukum resmi yang siap memenuhi kebutuhan inventaris kantor,
            peralatan industri, dan logistik instansi dengan standar transparansi tertinggi.
        </p>
    </div>
</section>

{{-- 2. RINGKASAN PROFIL (TENTANG KAMI) --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start min-w-0">
            <div class="lg:col-span-5 space-y-4">
                <span class="text-xs font-bold text-blue-600 uppercase tracking-widest block">Who We Are</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    Membangun Efisiensi, Menjaga Akuntabilitas
                </h2>
                <div class="h-1 w-20 bg-blue-600 rounded"></div>
            </div>
            <div class="lg:col-span-7 text-slate-600 space-y-6 text-sm sm:text-base leading-relaxed min-w-0">
                <p>
                    <strong>CV Abadi Jaya Mitra</strong> adalah perusahaan <em>General Supplier</em> dan mitra pengadaan
                    barang komprehensif yang berbasis di Indonesia. Didirikan dengan komitmen untuk menyederhanakan
                    rantai pasok korporasi dan birokrasi pemerintahan, kami menyediakan akses mudah terhadap
                    produk-produk berkualitas tinggi mulai dari kebutuhan logistik harian, alat tulis kantor,
                    perlengkapan rumah tangga instansi, hingga mesin dan suku cadang industri perkantoran.
                </p>
                <p>
                    Kami memahami bahwa dalam dunia pengadaan (<em>procurement</em>), ketepatan spesifikasi teknis dan
                    kepatuhan terhadap hukum adalah harga mati. Oleh karena itu, CV Abadi Jaya Mitra tidak hanya menjual
                    produk, tetapi memberikan jaminan ketenangan bertransaksi melalui pemenuhan administrasi yang
                    lengkap dan manajemen pengiriman yang presisi.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- 3. VISI, MISI, & CORE VALUES --}}
<section class="py-16 bg-slate-50 border-y border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

        {{-- Visi Misi Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-2xl border border-slate-200/60 shadow-sm space-y-4">
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"
                        focusable="false">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900">Visi Perusahaan</h3>
                <p class="text-slate-600 text-sm leading-relaxed">
                    Menjadi perusahaan penyedia pengadaan barang (General Supplier) terkemuka di Indonesia yang diakui
                    atas integritas, kelengkapan komoditas, dan kontribusi nyata dalam mendukung kelancaran operasional
                    sektor swasta serta pembangunan infrastruktur publik.
                </p>
            </div>

            <div class="bg-white p-8 rounded-2xl border border-slate-200/60 shadow-sm space-y-4">
                <div
                    class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"
                        focusable="false">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900">Misi Perusahaan</h3>
                <ul class="space-y-2.5 text-slate-600 text-sm">
                    <li class="flex items-start gap-2">
                        <span class="text-emerald-500 font-bold shrink-0">✓</span> Menyediakan berbagai kluster
                        komoditas barang berkualitas sesuai spesifikasi teknis (Spek) klien.
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-emerald-500 font-bold shrink-0">✓</span> Menjaga kepatuhan hukum secara mutlak
                        terhadap regulasi pengadaan barang korporasi dan pemerintah.
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-emerald-500 font-bold shrink-0">✓</span> Menjamin ketepatan waktu pengiriman
                        guna mendukung efisiensi harian mitra kerja.
                    </li>
                </ul>
            </div>
        </div>

        {{-- Core Values --}}
        <div class="space-y-8">
            <div class="text-center">
                <h3 class="text-2xl font-bold text-slate-900">Nilai Utama Perusahaan</h3>
                <p class="text-slate-500 text-sm mt-1">Prinsip kerja dasar yang mendasari setiap jalinan kerjasama kami.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-6 bg-white border border-slate-100 rounded-xl text-center shadow-sm">
                    <h4 class="font-bold text-slate-900 mb-2">Integritas Tanpa Kompromi</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Kami menjamin keaslian produk, kesesuaian
                        kuantitas, dan validitas seluruh dokumen finansial serta perpajakan.</p>
                </div>
                <div class="p-6 bg-white border border-slate-100 rounded-xl text-center shadow-sm">
                    <h4 class="font-bold text-slate-900 mb-2">Akuntabilitas Publik</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Sebagai mitra pengadaan resmi, setiap alur proses
                        bisnis dan draf kontrak kerja dapat dipertanggungjawabkan sesuai hukum.</p>
                </div>
                <div class="p-6 bg-white border border-slate-100 rounded-xl text-center shadow-sm">
                    <h4 class="font-bold text-slate-900 mb-2">Respon & Distribusi Tangkas</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">Memahami urgensi operasional kantor, tim kami
                        bergerak cepat dari penerbitan SPH hingga pengantaran lokasi tujuan.</p>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- 4. LEGALITAS & KLASIFIKASI KBLI (INTERACTIVE TABS & COPY) --}}
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

        <div class="text-center space-y-2">
            <span class="text-xs font-bold text-blue-600 uppercase tracking-widest block">Izin & Administrasi</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Komitmen Legalitas Resmi &
                Kepatuhan Pajak</h2>
            <p class="text-sm text-slate-500">CV Abadi Jaya Mitra terverifikasi penuh pada sistem OSS-RBA Kementerian
                Investasi RI.</p>
        </div>

        <div
            class="bg-slate-900 text-slate-300 rounded-2xl p-6 border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xl">
            <div>
                <span class="text-[10px] font-mono tracking-widest text-slate-500 uppercase block">IDENTIFIKASI BADAN
                    USAHA</span>
                <h4 class="text-white font-bold text-lg">Nomor Induk Berusaha (NIB)</h4>
                <p class="text-xs text-slate-400 mt-0.5">Salin nomor untuk keperluan verifikasi berkas kelayakan vendor.
                </p>
            </div>
            <div
                class="flex items-center gap-2 bg-slate-950 px-4 py-3 rounded-xl border border-slate-800 self-start sm:self-auto w-full sm:w-auto justify-between">
                <span id="nib-text"
                    class="font-mono text-blue-400 font-bold tracking-wider text-sm">1234567890123</span>
                <button type="button" onclick="copyNIB()" aria-label="Salin NIB"
                    class="text-slate-400 hover:text-white transition pl-3 border-l border-slate-800 flex items-center gap-1 text-xs"
                    title="Salin NIB">
                    <svg id="copy-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        aria-hidden="true" focusable="false">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                    </svg>
                    <span id="copy-toast" aria-live="polite">Salin</span>
                </button>
            </div>
        </div>

        <div class="space-y-4" x-data="{ tab: 'atk', tabs: ['atk','mesin','rt','umum'], focusIndex: 0, setTab(i){ this.tab = this.tabs[i]; this.focusIndex = i; $nextTick(()=>{ const btn = document.querySelectorAll('[data-kbli-tab]')[i]; if(btn) btn.focus(); }) } }">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Cakupan Klasifikasi Baku Lapangan
                Usaha (KBLI):</h3>

            <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-px" role="tablist" aria-label="KBLI Tabs">
                <button data-kbli-tab type="button" tabindex="0" @click="setTab(0)" @focus="focusIndex = 0" @keydown.arrow-right.prevent="setTab((focusIndex+1) % tabs.length)" @keydown.arrow-left.prevent="setTab((focusIndex-1+tabs.length) % tabs.length)" role="tab" :aria-selected="tab === 'atk'" aria-controls="panel-atk" :class="tab === 'atk' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-800'" class="px-4 py-2.5 text-sm border-b-2 transition">ATK & Gambar</button>
                <button data-kbli-tab type="button" tabindex="0" @click="setTab(1)" @focus="focusIndex = 1" @keydown.arrow-right.prevent="setTab((focusIndex+1) % tabs.length)" @keydown.arrow-left.prevent="setTab((focusIndex-1+tabs.length) % tabs.length)" role="tab" :aria-selected="tab === 'mesin'" aria-controls="panel-mesin" :class="tab === 'mesin' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-800'" class="px-4 py-2.5 text-sm border-b-2 transition">Mesin Kantor</button>
                <button data-kbli-tab type="button" tabindex="0" @click="setTab(2)" @focus="focusIndex = 2" @keydown.arrow-right.prevent="setTab((focusIndex+1) % tabs.length)" @keydown.arrow-left.prevent="setTab((focusIndex-1+tabs.length) % tabs.length)" role="tab" :aria-selected="tab === 'rt'" aria-controls="panel-rt" :class="tab === 'rt' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-800'" class="px-4 py-2.5 text-sm border-b-2 transition">Rumah Tangga</button>
                <button data-kbli-tab type="button" tabindex="0" @click="setTab(3)" @focus="focusIndex = 3" @keydown.arrow-right.prevent="setTab((focusIndex+1) % tabs.length)" @keydown.arrow-left.prevent="setTab((focusIndex-1+tabs.length) % tabs.length)" role="tab" :aria-selected="tab === 'umum'" aria-controls="panel-umum" :class="tab === 'umum' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-slate-500 hover:text-slate-800'" class="px-4 py-2.5 text-sm border-b-2 transition">Macam Barang</button>
            </div>

            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-200/60 text-sm">
                <div x-show="tab === 'atk'" id="panel-atk" role="tabpanel" class="space-y-2">
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs font-mono font-bold rounded">KBLI
                        46421</span>
                    <h4 class="font-bold text-slate-900 text-base mt-1">Perdagangan Besar Alat Tulis dan Gambar</h4>
                    <p class="text-slate-600 leading-relaxed mt-1">Mencakup pemenuhan suplai reguler logistik kertas,
                        instrumen gambar arsitektur/teknis, tinta printer server, serta alat tulis esensial untuk
                        kebutuhan operasional harian dinas maupun perkantoran swasta.</p>
                </div>
                <div x-show="tab === 'mesin'" id="panel-mesin" role="tabpanel" class="space-y-2" style="display: none;">
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs font-mono font-bold rounded">KBLI
                        46591</span>
                    <h4 class="font-bold text-slate-900 text-base mt-1">Perdagangan Besar Mesin Kantor dan Industri
                        Pengolahan</h4>
                    <p class="text-slate-600 leading-relaxed mt-1">Menangani pengadaan infrastruktur teknologi berskala
                        besar seperti unit fotokopi korporat, proyektor aula, komputer desktop terintegrasi, hancuran
                        kertas otomatis, beserta suku cadang dan instrumen pendukungnya.</p>
                </div>
                <div x-show="tab === 'rt'" id="panel-rt" role="tabpanel" class="space-y-2" style="display: none;">
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs font-mono font-bold rounded">KBLI 46499 &
                        46491</span>
                    <h4 class="font-bold text-slate-900 text-base mt-1">Perdagangan Besar Peralatan dan Perlengkapan
                        Rumah Tangga</h4>
                    <p class="text-slate-600 leading-relaxed mt-1">Menyediakan berbagai sarana kelengkapan penunjang
                        gedung instansi, peralatan kebersihan massal, alat kelistrikan domestik kantor, hingga perabot
                        pendukung kenyamanan ruang tunggu dan mess lembaga.</p>
                </div>
                <div x-show="tab === 'umum'" id="panel-umum" role="tabpanel" class="space-y-2" style="display: none;">
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs font-mono font-bold rounded">KBLI
                        46900</span>
                    <h4 class="font-bold text-slate-900 text-base mt-1">Perdagangan Besar Berbagai Macam Barang</h4>
                    <p class="text-slate-600 leading-relaxed mt-1">Sebagai payung legalitas general supplier, kode ini
                        menjamin kapabilitas CV kami untuk memproses pemenuhan barang-barang kebutuhan khusus yang tidak
                        terkategori di kluster lain sesuai spesifikasi tender Anda.</p>
                </div>
            </div>
        </div>

        <div class="border border-dashed border-slate-300 rounded-2xl p-6 text-center space-y-3 bg-slate-50/50">
            <p class="text-xs text-slate-500 font-medium">Butuh salinan cetak berkas kualifikasi kami untuk rapat
                internal komite pengadaan?</p>
            <a href="#" role="button" aria-label="Unduh Dokumen Company Profile (PDF)"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow transition">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    aria-hidden="true" focusable="false">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Unduh Dokumen Company Profile (PDF)
            </a>
        </div>

    </div>
</section>

{{-- INTERACTIVE JAVASCRIPT FOR COPY TO CLIPBOARD --}}
@push('scripts')
<script>
function copyNIB() {
    const textToCopy = document.getElementById('nib-text').innerText;
    const toast = document.getElementById('copy-toast');

    navigator.clipboard.writeText(textToCopy).then(() => {
        toast.innerText = 'Tersalin!';
        toast.className = 'text-emerald-400 transition-all font-bold';

        setTimeout(() => {
            toast.innerText = 'Salin';
            toast.className = 'text-slate-400 transition-all';
        }, 2000);
    }).catch(err => {
        console.error('Gagal menyalin teks: ', err);
    });
}
</script>
{{-- AlpineJS via CDN untuk menggerakkan komponen tab jika Anda belum mengompilasinya via Vite --}}
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endpush

{{-- SEO SCHEMA INJECTION --}}
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "CV Abadi Jaya Mitra",
    "alternateName": "Abadi Jaya Mitra General Supplier",
    "url": "{{ url()->current() }}",
    "logo": "{{ asset('images/logo-official.png') }}",
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "Kawasan Operasional Perusahaan",
        "addressLocality": "Magelang",
        "addressRegion": "Jawa Tengah",
        "addressCountry": "ID"
    },
    "knowsAbout": [
        "Procurement",
        "General Supplier",
        "KBLI 46421 Alat Tulis Kantor",
        "KBLI 46591 Mesin Kantor",
        "KBLI 46499 Perlengkapan Rumah Tangga"
    ],
    "description": "Perusahaan General Supplier dan mitra pengadaan barang resmi terdaftar di sistem OSS-RBA, melayani sektor B2B dan B2G secara nasional."
}
</script>

@endsection