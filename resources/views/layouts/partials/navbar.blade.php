<!-- ============================================================
       NAVBAR
  ============================================================ -->
<header class="sticky top-0 z-50 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            <!-- Brand -->
            <a href="/" class="flex flex-col leading-tight">
                <span class="text-[15px] font-medium text-slate-900 tracking-tight">PT. Mitra Pengadaan Nusantara</span>
                <span class="text-[11px] text-slate-500">Vendor Pengadaan Barang &amp; Komoditas</span>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden lg:flex items-center gap-1">
                <a href="/"
                    class="px-3 py-2 text-[13px] text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors">Beranda</a>
                <a href="/katalog"
                    class="px-3 py-2 text-[13px] text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors">Katalog
                    Produk</a>
                <a href="/komoditas"
                    class="px-3 py-2 text-[13px] text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors">Komoditas</a>
                <a href="/cara-order"
                    class="px-3 py-2 text-[13px] text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors">Cara
                    Pemesanan</a>
                <a href="/legalitas"
                    class="px-3 py-2 text-[13px] text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors">Legalitas</a>
                <a href="https://wa.me/6281123456789?text=Halo%2C%20saya%20ingin%20meminta%20Surat%20Penawaran%20Harga."
                    target="_blank" rel="noopener noreferrer"
                    class="ml-3 inline-flex items-center gap-2 px-4 py-2 text-[13px] font-medium bg-brand-600 text-white rounded-lg hover:bg-brand-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Minta Penawaran
                </a>
            </nav>

            <!-- Mobile Hamburger (fungsional dengan checkbox trick) -->
            <label for="mobile-menu-toggle"
                class="lg:hidden cursor-pointer p-2 rounded-lg hover:bg-slate-100 transition-colors"
                aria-label="Buka menu navigasi">
                <svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </label>
        </div>
    </div>

    <!-- Mobile Nav Drawer (CSS-only, no JS) -->
    <input type="checkbox" id="mobile-menu-toggle" class="hidden peer">
    <div class="hidden peer-checked:block lg:hidden border-t border-slate-200 bg-white px-6 py-4 space-y-1">
        <a href="/katalog" class="block px-3 py-2.5 text-[14px] text-slate-700 hover:bg-slate-100 rounded-lg">Katalog
            Produk</a>
        <a href="/komoditas"
            class="block px-3 py-2.5 text-[14px] text-slate-700 hover:bg-slate-100 rounded-lg">Komoditas</a>
        <a href="/cara-order" class="block px-3 py-2.5 text-[14px] text-slate-700 hover:bg-slate-100 rounded-lg">Cara
            Pemesanan</a>
        <a href="/legalitas"
            class="block px-3 py-2.5 text-[14px] text-slate-700 hover:bg-slate-100 rounded-lg">Legalitas</a>
        <a href="https://wa.me/6281123456789" target="_blank" rel="noopener noreferrer"
            class="mt-2 flex items-center gap-2 px-3 py-2.5 text-[14px] font-medium text-white bg-brand-600 rounded-lg">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Minta Penawaran
        </a>
    </div>
</header>