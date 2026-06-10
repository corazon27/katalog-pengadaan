<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>SPH — {{ $product->sku }}</title>
    <style>
    /* ================================================================
       PAGE & RESET
    ================================================================ */
    @page {
        margin: 1.8cm 2cm 2.4cm 2cm;
        size: A4 portrait;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'DejaVu Sans', Arial, sans-serif;
        font-size: 9.5px;
        line-height: 1.55;
        color: #1e293b;
        background: #fff;
    }

    /* ================================================================
       FIXED FOOTER — tiap halaman
    ================================================================ */
    .pdf-footer {
        position: fixed;
        bottom: -1.8cm;
        left: 0;
        right: 0;
        height: 1.6cm;
        border-top: 1.5px solid #185FA5;
        padding-top: 6px;
    }

    .pdf-footer table {
        width: 100%;
        border-collapse: collapse;
    }

    .pdf-footer td {
        font-size: 7px;
        color: #94a3b8;
        vertical-align: top;
    }

    .pdf-footer .fl {
        width: 60%;
    }

    .pdf-footer .fr {
        width: 40%;
        text-align: right;
        color: #64748b;
    }

    .pdf-footer strong {
        color: #475569;
    }

    /* ================================================================
       KOP SURAT
    ================================================================ */
    .kop {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
    }

    .kop-l {
        vertical-align: top;
        width: 60%;
        padding-right: 20px;
    }

    .kop-r {
        vertical-align: top;
        width: 40%;
        text-align: right;
    }

    .co-name {
        font-size: 16px;
        font-weight: bold;
        color: #0C447C;
        letter-spacing: -0.2px;
        line-height: 1.15;
    }

    .co-tag {
        font-size: 8px;
        color: #64748b;
        margin-top: 3px;
        font-style: italic;
    }

    .co-addr {
        font-size: 7.5px;
        color: #94a3b8;
        margin-top: 7px;
        line-height: 1.7;
        border-top: 1px solid #e2e8f0;
        padding-top: 5px;
    }

    .doc-stamp {
        border: 1.5px solid #185FA5;
        border-radius: 3px;
        padding: 7px 13px 6px;
        display: inline-block;
        text-align: center;
        margin-bottom: 8px;
    }

    .doc-stamp-title {
        font-size: 9px;
        font-weight: bold;
        color: #185FA5;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .doc-stamp-sub {
        font-size: 7.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .doc-meta {
        font-size: 7.5px;
        color: #94a3b8;
        line-height: 1.85;
        text-align: right;
    }

    .doc-meta strong {
        color: #334155;
    }

    .kop-rule {
        border: none;
        border-top: 2px solid #185FA5;
        margin: 12px 0 16px;
    }

    /* ================================================================
       PRODUCT IDENTITY BLOCK
    ================================================================ */
    .pid {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 14px;
    }

    .pid-l {
        vertical-align: top;
        width: 62%;
        padding-right: 16px;
    }

    .pid-r {
        vertical-align: top;
        width: 38%;
    }

    .sku-pill {
        display: inline-block;
        background: #185FA5;
        color: #E6F1FB;
        font-size: 8px;
        font-weight: bold;
        font-family: 'Courier New', monospace;
        padding: 2px 9px 2px;
        border-radius: 2px;
        letter-spacing: 0.8px;
        margin-right: 5px;
    }

    .cat-pill {
        display: inline-block;
        background: #f1f5f9;
        color: #475569;
        font-size: 7.5px;
        font-weight: bold;
        padding: 2px 8px 2px;
        border-radius: 2px;
        border: 1px solid #e2e8f0;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .pname {
        font-size: 20px;
        font-weight: bold;
        color: #0f172a;
        line-height: 1.2;
        margin: 6px 0 6px;
        letter-spacing: -0.4px;
    }

    .pmeta {
        font-size: 8.5px;
        color: #64748b;
    }

    .pmeta strong {
        color: #334155;
    }

    /* Info card kanan */
    .icard {
        border: 1px solid #dde4ee;
        border-radius: 3px;
        overflow: hidden;
        background: #f8fafc;
    }

    .icard-row {
        width: 100%;
        border-collapse: collapse;
    }

    .icard-row td {
        padding: 6px 10px;
        border-bottom: 1px solid #e8eef5;
        vertical-align: middle;
    }

    .icard-row:last-child td {
        border-bottom: none;
    }

    .ik {
        font-size: 7px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        width: 40%;
    }

    .iv {
        font-size: 9px;
        font-weight: bold;
        color: #0f172a;
    }

    .iv.mono {
        font-family: 'Courier New', monospace;
        color: #185FA5;
        font-size: 9.5px;
    }

    .badge-ok {
        display: inline-block;
        background: #dcfce7;
        color: #166534;
        font-size: 7.5px;
        font-weight: bold;
        padding: 2px 8px;
        border-radius: 2px;
        border: 1px solid #bbf7d0;
    }

    /* ================================================================
       SECTION HEADING
    ================================================================ */
    .sh {
        font-size: 7.5px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1.1px;
        color: #fff;
        background: #185FA5;
        padding: 5px 11px 4px;
        margin: 16px 0 0;
        border-radius: 2px 2px 0 0;
    }

    .sh.mt0 {
        margin-top: 0;
    }

    /* ================================================================
       DESCRIPTION BOX
    ================================================================ */
    .desc-box {
        border: 1px solid #dde4ee;
        border-top: none;
        padding: 10px 13px;
        font-size: 9.5px;
        color: #334155;
        line-height: 1.75;
        text-align: justify;
        background: #fff;
    }

    /* ================================================================
       SPESIFIKASI TABLE
    ================================================================ */
    .stbl {
        width: 100%;
        border-collapse: collapse;
        font-size: 9.5px;
        border: 1px solid #dde4ee;
        border-top: none;
    }

    .stbl td {
        padding: 8px 12px;
        border-bottom: 1px solid #dde4ee;
        border-right: 1px solid #dde4ee;
        vertical-align: top;
    }

    .stbl tr:last-child td {
        border-bottom: none;
    }

    .stbl td:last-child {
        border-right: none;
    }

    .sl {
        width: 22%;
        background: #f4f7fb;
        font-weight: bold;
        color: #475569;
        font-size: 9px;
    }

    .sv {
        color: #1e293b;
        line-height: 1.6;
    }

    .sv.mono {
        font-family: 'Courier New', monospace;
        font-weight: bold;
        color: #185FA5;
        font-size: 10px;
    }

    .sv.up {
        font-weight: bold;
        text-transform: uppercase;
    }

    .sv.pre {
        white-space: pre-line;
        line-height: 1.7;
    }

    .sv.dots span {
        display: inline-block;
        margin-right: 10px;
        font-size: 8.5px;
        color: #475569;
    }

    .sv.dots span::before {
        content: "✓ ";
        color: #185FA5;
        font-weight: bold;
    }

    /* ================================================================
       METODE PENGADAAN
    ================================================================ */
    .mbox {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #dde4ee;
        border-top: none;
    }

    .mbox td {
        width: 33.33%;
        padding: 10px 13px;
        vertical-align: top;
        border-right: 1px solid #dde4ee;
        background: #eef4fd;
    }

    .mbox td:last-child {
        border-right: none;
    }

    .mb-title {
        font-size: 7.5px;
        font-weight: bold;
        color: #0C447C;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
        border-bottom: 1px solid #bfdbfe;
        padding-bottom: 4px;
    }

    .mb-body {
        font-size: 8.5px;
        color: #1e40af;
        line-height: 1.6;
    }

    /* ================================================================
       GALERI FOTO — grid 3 kolom
    ================================================================ */
    .gal {
        width: 100%;
        border: 1px solid #dde4ee;
        border-top: none;
        padding: 12px 12px 4px;
        background: #fff;
    }

    /* Wrapper baris galeri */
    .gal-row {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }

    .gal-row td {
        width: 33.33%;
        padding: 0 5px;
        vertical-align: top;
        border: none;
    }

    .gal-row td:first-child {
        padding-left: 0;
    }

    .gal-row td:last-child {
        padding-right: 0;
    }

    .gi {
        border: 1px solid #dde4ee;
        border-radius: 3px;
        padding: 5px;
        background: #fff;
        text-align: center;
    }

    .gi img {
        width: 100%;
        height: 110px;
        object-fit: contain;
        display: block;
        background: #f8fafc;
        border-radius: 2px;
    }

    .gi-no {
        height: 110px;
        background: #f1f5f9;
        font-size: 8px;
        color: #94a3b8;
        text-align: center;
        padding-top: 42px;
        font-style: italic;
        border-radius: 2px;
    }

    .gi-cap {
        font-size: 7px;
        color: #94a3b8;
        margin-top: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: block;
    }

    .gi-cap.primary {
        color: #185FA5;
        font-weight: bold;
    }

    .gal-empty {
        border: 1px solid #dde4ee;
        border-top: none;
        padding: 14px;
        font-size: 8.5px;
        color: #94a3b8;
        font-style: italic;
        text-align: center;
    }

    /* ================================================================
       TANDA TANGAN
    ================================================================ */
    .ttd {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #dde4ee;
        border-top: none;
    }

    .ttd td {
        width: 33.33%;
        text-align: center;
        padding: 12px 14px 12px;
        vertical-align: top;
        border-right: 1px solid #dde4ee;
        background: #fafcff;
    }

    .ttd td:last-child {
        border-right: none;
    }

    .ttd-role {
        font-size: 7.5px;
        font-weight: bold;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        padding-bottom: 7px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 0;
    }

    .ttd-space {
        height: 48px;
    }

    .ttd-line {
        border-top: 1px solid #334155;
        margin: 0 12px;
        padding-top: 5px;
    }

    .ttd-name {
        font-size: 8.5px;
        color: #0f172a;
        min-height: 14px;
    }

    .ttd-title {
        font-size: 7.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .ttd-date {
        font-size: 7px;
        color: #94a3b8;
        margin-top: 5px;
    }

    /* ================================================================
       DISCLAIMER
    ================================================================ */
    .disc {
        margin-top: 14px;
        border: 1px solid #dde4ee;
        border-left: 3px solid #185FA5;
        border-radius: 0 3px 3px 0;
        padding: 9px 13px;
        background: #f8fafc;
        font-size: 7.5px;
        color: #475569;
        line-height: 1.7;
    }

    .disc strong {
        color: #1e293b;
    }

    /* ================================================================
       UTILITY
    ================================================================ */
    .mb2 {
        margin-bottom: 2px;
    }

    .mt12 {
        margin-top: 12px;
    }

    .no-break {
        page-break-inside: avoid;
    }
    </style>
</head>

<body>

    {{-- FOOTER TETAP --}}
    <div class="pdf-footer">
        <table>
            <tr>
                <td class="fl">
                    Diterbitkan oleh sistem katalog digital <strong>PT. Mitra Pengadaan Nusantara</strong> — NIB:
                    0101000012345.
                    Dapat digunakan sebagai berkas pendukung HPS, SPH, dan proses pengadaan resmi.
                </td>
                <td class="fr">
                    No. Dok: <strong>SPH-{{ now()->format('Ymd') }}-{{ $product->sku }}</strong><br>
                    Cetak: {{ now()->format('d/m/Y H:i') }} WIB &nbsp;|&nbsp; Hal. <span class="pagenum"></span>
                </td>
            </tr>
        </table>
    </div>


    {{-- ================================================================
         KOP SURAT
    ================================================================ --}}
    <table class="kop">
        <tr>
            <td class="kop-l">
                <div class="co-name">PT. Mitra Pengadaan Nusantara</div>
                <div class="co-tag">Vendor Pengadaan Barang &amp; Komoditas untuk Instansi Pemerintah dan Swasta</div>
                <div class="co-addr">
                    Jl. Contoh No. 123, Kota, Provinsi &nbsp;·&nbsp;
                    Telp: (021) 899-8123 &nbsp;·&nbsp;
                    pengadaan@mitranusantara.co.id &nbsp;·&nbsp;
                    www.mitranusantara.co.id<br>
                    NIB: <strong style="color:#334155;">0101000012345</strong> &nbsp;·&nbsp;
                    NPWP: <strong style="color:#334155;">00.000.000.0-000.000</strong> &nbsp;·&nbsp;
                    PKP Terdaftar
                </div>
            </td>
            <td class="kop-r">
                <div class="doc-stamp">
                    <div class="doc-stamp-title">Lembar Spesifikasi Teknis</div>
                    <div class="doc-stamp-sub">Surat Penawaran Harga (SPH)</div>
                </div>
                <div class="doc-meta">
                    No. Dokumen: <strong>SPH-{{ now()->format('Ymd') }}-{{ $product->sku }}</strong><br>
                    Tanggal Cetak: <strong>{{ now()->isoFormat('D MMMM Y') }}</strong><br>
                    Berlaku: <strong>30 hari sejak tanggal cetak</strong>
                </div>
            </td>
        </tr>
    </table>
    <hr class="kop-rule">


    {{-- ================================================================
         IDENTITAS PRODUK
    ================================================================ --}}
    <table class="pid">
        <tr>
            <td class="pid-l">
                <div class="mb2">
                    <span class="sku-pill">SKU: {{ $product->sku }}</span>
                    <span class="cat-pill">{{ $product->category->name ?? 'Umum' }}</span>
                </div>
                <div class="pname">{{ $product->name }}</div>
                <div class="pmeta">
                    Merek / Manufaktur: <strong>{{ strtoupper($product->brand ?? 'General Brand') }}</strong>
                    &nbsp;&nbsp;·&nbsp;&nbsp;
                    Kategori: <strong>{{ $product->category->name ?? 'Sektor Umum' }}</strong>
                </div>
            </td>
            <td class="pid-r">
                <div class="icard">
                    <table class="icard-row">
                        <tr>
                            <td class="ik">Status</td>
                            <td class="iv"><span class="badge-ok">✓ Tersedia</span></td>
                        </tr>
                    </table>
                    <table class="icard-row">
                        <tr>
                            <td class="ik">Kode SKU</td>
                            <td class="iv mono">{{ $product->sku }}</td>
                        </tr>
                    </table>
                    <table class="icard-row">
                        <tr>
                            <td class="ik">Dokumen</td>
                            <td class="iv" style="font-size:8.5px;">SPH + e-Faktur + BAST</td>
                        </tr>
                    </table>
                    <table class="icard-row">
                        <tr>
                            <td class="ik">Term of Pay.</td>
                            <td class="iv" style="font-size:8.5px;">Fleksibel / Bertempo</td>
                        </tr>
                    </table>
                    <table class="icard-row">
                        <tr>
                            <td class="ik">Pengiriman</td>
                            <td class="iv" style="font-size:8.5px;">Bergaransi + Diasuransikan</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>


    {{-- ================================================================
         RINGKASAN PRODUK
    ================================================================ --}}
    <div class="sh mt0">Ringkasan Produk</div>
    <div class="desc-box">
        {{ $product->short_description ?? 'Tidak ada ringkasan deskripsi. Hubungi tim sales kami untuk informasi lengkap.' }}
    </div>


    {{-- ================================================================
         SPESIFIKASI TEKNIS
    ================================================================ --}}
    <div class="sh">Lembar Spesifikasi Teknis</div>
    <table class="stbl">
        <tr>
            <td class="sl">Nama Produk</td>
            <td class="sv up">{{ $product->name }}</td>
        </tr>
        <tr>
            <td class="sl">Merek / Manufaktur</td>
            <td class="sv up">{{ strtoupper($product->brand ?? 'General Brand') }}</td>
        </tr>
        <tr>
            <td class="sl">Kode SKU Otentik</td>
            <td class="sv mono">{{ $product->sku }}</td>
        </tr>
        <tr>
            <td class="sl">Kategori Komoditas</td>
            <td class="sv">{{ $product->category->name ?? 'Sektor Umum' }}</td>
        </tr>
        <tr>
            <td class="sl">Detail Spesifikasi</td>
            <td class="sv pre">
                {{ $product->specification ?? 'Spesifikasi lengkap tersedia atas permintaan. Hubungi tim sales kami.' }}
            </td>
        </tr>
        <tr>
            <td class="sl">Kelengkapan Dokumen</td>
            <td class="sv dots">
                <span>SPH Resmi</span>
                <span>e-Faktur Pajak</span>
                <span>NIB Terverifikasi</span>
                <span>Garansi Resmi</span>
                <span>BAST</span>
            </td>
        </tr>
    </table>


    {{-- ================================================================
         METODE & DUKUNGAN PENGADAAN
    ================================================================ --}}
    <div class="sh">Metode &amp; Dukungan Pengadaan</div>
    <table class="mbox">
        <tr>
            <td>
                <div class="mb-title">Dokumen Resmi</div>
                <div class="mb-body">
                    SPH berkop perusahaan · e-Faktur pajak · NIB &amp; NPWP perusahaan ·
                    Berita Acara Serah Terima (BAST) · Sertifikat Garansi
                </div>
            </td>
            <td>
                <div class="mb-title">Skema Pembayaran</div>
                <div class="mb-body">
                    Term of Payment (ToP) fleksibel — menyesuaikan siklus pencairan anggaran
                    dan kebutuhan instansi Anda
                </div>
            </td>
            <td>
                <div class="mb-title">Pengiriman</div>
                <div class="mb-body">
                    Asuransi penuh ke seluruh wilayah · Surat Jalan resmi ·
                    Notifikasi &amp; resi pengiriman real-time
                </div>
            </td>
        </tr>
    </table>


    {{-- ================================================================
         GALERI FOTO — 3 kolom per baris
    ================================================================ --}}
    @if($product->images && $product->images->count() > 0)
    <div class="sh">Lampiran Dokumentasi Visual ({{ $product->images->count() }} Foto)</div>
    <div class="gal">
        @php
        $images = $product->images;
        $total = $images->count();
        $rows = ceil($total / 3);
        @endphp

        @for($row = 0; $row < $rows; $row++) <table class="gal-row">
            <tr>
                @for($col = 0; $col < 3; $col++) @php $idx=$row * 3 + $col; $img=$idx < $total ? $images[$idx] : null;
                    $isPrimary=$img ? ($img->is_primary ?? ($idx === 0)) : false;
                    $imgPath = $img ? public_path('storage/' . $img->image_path) : null;
                    @endphp
                    <td>
                        @if($img)
                        <div class="gi no-break">
                            @if($imgPath && file_exists($imgPath))
                            <img src="{{ $imgPath }}" alt="{{ $isPrimary ? 'Foto Utama' : 'Lampiran ' . ($idx + 1) }}">
                            @else
                            <div class="gi-no">Gambar<br>tidak tersedia</div>
                            @endif
                            <span class="gi-cap {{ $isPrimary ? 'primary' : '' }}">
                                {{ $isPrimary ? '★ Foto Utama' : 'Lampiran ' . ($idx + 1) }}
                            </span>
                        </div>
                        @else
                        {{-- Sel kosong agar kolom tetap rapi --}}
                        <div></div>
                        @endif
                    </td>
                    @endfor
            </tr>
            </table>
            @endfor
    </div>
    @else
    <div class="sh">Lampiran Dokumentasi Visual</div>
    <div class="gal-empty">Tidak ada lampiran foto untuk produk ini.</div>
    @endif


    {{-- ================================================================
         TANDA TANGAN
    ================================================================ --}}
    <div class="sh no-break">Persetujuan &amp; Tanda Tangan</div>
    <table class="ttd no-break">
        <tr>
            <td>
                <div class="ttd-role">Disiapkan Oleh</div>
                <div class="ttd-space"></div>
                <div class="ttd-line">
                    <div class="ttd-name">PT. Mitra Pengadaan Nusantara</div>
                    <div class="ttd-title">Tim Sales &amp; Pengadaan</div>
                    <div class="ttd-date">Tanggal: ______ / ______ / ________</div>
                </div>
            </td>
            <td>
                <div class="ttd-role">Disetujui Oleh</div>
                <div class="ttd-space"></div>
                <div class="ttd-line">
                    <div class="ttd-name">&nbsp;</div>
                    <div class="ttd-title">Manajer / Direktur</div>
                    <div class="ttd-date">Tanggal: ______ / ______ / ________</div>
                </div>
            </td>
            <td>
                <div class="ttd-role">Diterima Oleh Instansi</div>
                <div class="ttd-space"></div>
                <div class="ttd-line">
                    <div class="ttd-name">&nbsp;</div>
                    <div class="ttd-title">Panitia / Pejabat Pengadaan</div>
                    <div class="ttd-date">Tanggal: ______ / ______ / ________</div>
                </div>
            </td>
        </tr>
    </table>


    {{-- ================================================================
         DISCLAIMER
    ================================================================ --}}
    <div class="disc">
        <strong>Catatan Penting:</strong>
        Dokumen ini diterbitkan secara sah oleh sistem katalog digital
        <strong>PT. Mitra Pengadaan Nusantara</strong>
        (NIB: 0101000012345 · NPWP: 00.000.000.0-000.000).
        Lembar Spesifikasi Teknis ini dapat digunakan sebagai berkas otentik pendukung penyusunan
        <strong>Harga Perkiraan Sendiri (HPS)</strong>,
        <strong>Surat Penawaran Harga (SPH)</strong>,
        Dokumen TKDN, serta proses tender dan pengadaan resmi instansi pemerintah maupun swasta.
        Harga final dan ketersediaan stok dikonfirmasi melalui negosiasi langsung dengan tim sales kami.
        Dokumen berlaku <strong>30 hari sejak tanggal cetak</strong>.
    </div>

</body>

</html>