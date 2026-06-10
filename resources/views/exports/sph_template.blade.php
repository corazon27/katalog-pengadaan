<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Penawaran Harga - {{ $product->sku }}</title>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Arial', sans-serif;
        font-size: 11.5px;
        color: #2c2c2c;
        line-height: 1.6;
        background: white;
    }

    /* =====================
       KOP SURAT
    ===================== */
    .kop-header {
        background: #1a3a6b;
        padding: 14px 32px 12px;
        display: table;
        width: 100%;
    }

    .kop-header .kop-left {
        display: table-cell;
        vertical-align: middle;
    }

    .kop-header .kop-right {
        display: table-cell;
        vertical-align: middle;
        text-align: right;
    }

    .nama-perusahaan {
        font-size: 20px;
        font-weight: 700;
        color: white;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .tagline-perusahaan {
        font-size: 9.5px;
        color: #a8c4e8;
        letter-spacing: 0.8px;
        margin-top: 2px;
    }

    .info-kontak {
        font-size: 9.5px;
        color: #cde0f5;
        line-height: 1.8;
    }

    .kop-accent {
        height: 4px;
        background: #c8a84b;
    }

    /* =====================
       BODY SURAT
    ===================== */
    .body-surat {
        padding: 28px 36px;
    }

    /* Meta surat (nomor, perihal, tujuan) */
    .meta-surat {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 24px;
        font-size: 11px;
    }

    .meta-surat td {
        vertical-align: top;
        padding: 2px 0;
    }

    .meta-surat .label-meta {
        width: 90px;
        color: #666;
    }

    .meta-surat .sep {
        width: 12px;
    }

    /* Judul Surat */
    .judul-surat {
        text-align: center;
        margin-bottom: 20px;
    }

    .judul-surat span {
        display: inline-block;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #1a3a6b;
        border-bottom: 2.5px solid #c8a84b;
        padding-bottom: 5px;
    }

    /* Paragraf */
    p {
        margin-bottom: 12px;
        line-height: 1.8;
        font-size: 11.5px;
    }

    p.justify {
        text-align: justify;
    }

    /* =====================
       TABEL PRODUK
    ===================== */
    .table-produk {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 24px;
        font-size: 11px;
    }

    .table-produk thead th {
        background: #1a3a6b;
        color: white;
        padding: 10px 14px;
        text-align: left;
        font-weight: 600;
        font-size: 11px;
        letter-spacing: 0.4px;
    }

    .table-produk thead th:first-child {
        width: 35%;
    }

    .table-produk tbody td {
        border: 1px solid #d0d8e4;
        padding: 16px;
        vertical-align: top;
    }

    /* Kolom gambar */
    .td-gambar {
        text-align: center;
        vertical-align: middle !important;
        background: #f7f9fc;
    }

    .img-produk {
        max-width: 170px;
        max-height: 170px;
        border: 1px solid #d0d8e4;
        border-radius: 5px;
    }

    .placeholder-gambar {
        width: 150px;
        height: 150px;
        margin: 0 auto;
        background: #eaf0f8;
        border: 1px dashed #a0b4cc;
        border-radius: 5px;
        font-size: 9.5px;
        color: #8aa0b8;
        text-align: center;
        padding-top: 55px;
    }

    /* Tabel detail spesifikasi di dalam kolom kanan */
    .tabel-spek {
        width: 100%;
        border-collapse: collapse;
    }

    .tabel-spek tr td {
        border: none;
        padding: 4px 0;
    }

    .tabel-spek .divider td {
        border-top: 0.5px solid #e4e8f0;
        padding: 0;
        height: 1px;
    }

    .tabel-spek .label-spek {
        width: 32%;
        color: #666;
        font-size: 10.5px;
    }

    .tabel-spek .sep-spek {
        width: 5%;
        color: #666;
        font-size: 10.5px;
    }

    .tabel-spek .val-nama {
        font-weight: 700;
        font-size: 11.5px;
        color: #1a3a6b;
    }

    .tabel-spek .val-sku {
        font-family: 'Courier New', monospace;
        font-size: 10.5px;
        background: #f2f4f7;
        padding: 1px 6px;
        letter-spacing: 1px;
        color: #2c2c2c;
    }

    .tabel-spek .val-std {
        font-size: 10.5px;
        color: #2c2c2c;
    }

    .label-deskripsi {
        font-weight: 700;
        font-size: 10.5px;
        color: #1a3a6b;
        padding: 10px 0 4px !important;
    }

    .box-deskripsi {
        font-size: 10.5px;
        line-height: 1.75;
        color: #444;
        text-align: justify;
        border-left: 3px solid #c8a84b;
        padding: 6px 10px !important;
        background: #fafbfc;
    }

    /* =====================
       TANDA TANGAN
    ===================== */
    .ttd-wrapper {
        width: 100%;
    }

    .ttd-box {
        float: right;
        width: 210px;
        text-align: center;
        font-size: 11px;
    }

    .ttd-nama-perusahaan {
        font-weight: 700;
        color: #1a3a6b;
        margin-top: 2px;
    }

    .ttd-garis {
        height: 64px;
        border-bottom: 1px solid #aaa;
        margin: 10px 20px 0;
    }

    .ttd-nama {
        font-weight: 700;
        font-size: 11.5px;
        color: #1a3a6b;
        text-decoration: underline;
        margin-top: 8px;
    }

    .ttd-jabatan {
        font-size: 10px;
        color: #666;
        margin-top: 2px;
    }

    .clearfix::after {
        content: "";
        display: table;
        clear: both;
    }

    /* =====================
       FOOTER
    ===================== */
    .footer-surat {
        background: #f2f5fa;
        border-top: 2px solid #1a3a6b;
        padding: 8px 36px;
        display: table;
        width: 100%;
        margin-top: 32px;
    }

    .footer-surat .footer-left {
        display: table-cell;
        vertical-align: middle;
        font-size: 9px;
        color: #7a8fa6;
    }

    .footer-surat .footer-badge {
        display: table-cell;
        vertical-align: middle;
        text-align: right;
    }

    .badge-resmi {
        display: inline-block;
        background: #c8a84b;
        color: white;
        font-size: 9px;
        font-weight: 700;
        padding: 3px 10px;
        letter-spacing: 0.5px;
    }
    </style>
</head>

<body>

    {{-- ========== KOP SURAT ========== --}}
    <div class="kop-header">
        <div class="kop-left">
            <div class="nama-perusahaan">CV. Abadi Jaya Mitra</div>
            <div class="tagline-perusahaan">PUSAT PENGADAAN &amp; INVENTARIS TERPADU</div>
        </div>
        <div class="kop-right">
            <div class="info-kontak">
                <strong style="color: white;">Gedung Pusat Pengadaan &amp; Inventaris</strong><br>
                Jl. Jend. Sudirman No. 45, Komplek Bisnis Utama<br>
                admin@abadijayamitra.co.id &nbsp;|&nbsp; WA: 0812-3456-7890
            </div>
        </div>
    </div>
    <div class="kop-accent"></div>

    {{-- ========== BODY SURAT ========== --}}
    <div class="body-surat">

        {{-- Meta Surat --}}
        <table class="meta-surat">
            <tr>
                <td style="width: 55%;">
                    <table style="border-collapse: collapse; font-size: 11px;">
                        <tr>
                            <td class="label-meta">Nomor</td>
                            <td class="sep">:</td>
                            <td><strong>{{ $nomor_surat }}</strong></td>
                        </tr>
                        <tr>
                            <td class="label-meta">Perihal</td>
                            <td class="sep">:</td>
                            <td>Permohonan SPH Komoditas Partai Besar</td>
                        </tr>
                        <tr>
                            <td class="label-meta">Lampiran</td>
                            <td class="sep">:</td>
                            <td>1 (Satu) Berkas Lembar Spesifikasi</td>
                        </tr>
                    </table>
                </td>
                <td style="text-align: right; vertical-align: top; font-size: 11px; line-height: 1.9;">
                    Mertoyudan, {{ $tanggal }}<br><br>
                    Kepada Yth.<br>
                    <strong>Pejabat Pembuat Komitmen (PPK)</strong><br>
                    Di Tempat
                </td>
            </tr>
        </table>

        {{-- Judul --}}
        <div class="judul-surat">
            <span>Surat Penawaran Harga (SPH)</span>
        </div>

        {{-- Pembuka --}}
        <p>Dengan hormat,</p>
        <p class="justify">
            Sehubungan dengan adanya permohonan informasi spesifikasi inventaris pengadaan, bersama surat ini
            kami sampaikan rincian teknis penawaran komoditas resmi dari <strong>CV. Abadi Jaya Mitra</strong>
            dengan detail sebagai berikut:
        </p>

        {{-- Tabel Produk --}}
        <table class="table-produk">
            <thead>
                <tr>
                    <th>Visual Komoditas</th>
                    <th>Spesifikasi &amp; Atribut Teknis</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="td-gambar">
                        @if($image_path && file_exists($image_path))
                        <img src="{{ $image_path }}" class="img-produk" alt="Gambar Produk">
                        @else
                        <div class="placeholder-gambar">
                            Gambar Utama<br>Belum Diupload
                        </div>
                        @endif
                    </td>
                    <td>
                        <table class="tabel-spek">
                            <tr>
                                <td class="label-spek">Nama Produk</td>
                                <td class="sep-spek">:</td>
                                <td class="val-nama">{{ $product->name }}</td>
                            </tr>
                            <tr class="divider">
                                <td colspan="3"></td>
                            </tr>
                            <tr>
                                <td class="label-spek">Kode SKU</td>
                                <td class="sep-spek">:</td>
                                <td><span class="val-sku">{{ $product->sku }}</span></td>
                            </tr>
                            <tr class="divider">
                                <td colspan="3"></td>
                            </tr>
                            <tr>
                                <td class="label-spek">Merek / Brand</td>
                                <td class="sep-spek">:</td>
                                <td class="val-std">{{ $product->brand ?? 'General Brand' }}</td>
                            </tr>
                            <tr class="divider">
                                <td colspan="3"></td>
                            </tr>
                            <tr>
                                <td class="label-spek">Sektor / Kategori</td>
                                <td class="sep-spek">:</td>
                                <td class="val-std">{{ $product->category->name ?? 'Umum' }}</td>
                            </tr>
                            <tr class="divider">
                                <td colspan="3"></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="label-deskripsi">Deskripsi &amp; Fitur Utama</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="box-deskripsi">
                                    {{ $product->short_description }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>

        {{-- Penutup --}}
        <p class="justify">
            Demikian surat penawaran harga ini kami sampaikan. Harga bersifat fleksibel mengikuti kuantitas
            volume pengadaan (<em>Volume Based Negotiable</em>). Jika ada pertanyaan lebih lanjut terkait
            ketersediaan stok fisik gudang ataupun SPH khusus e-Katalog, silakan hubungi kontak representatif
            kami.
        </p>

        {{-- Tanda Tangan --}}
        <div class="ttd-wrapper clearfix">
            <div class="ttd-box">
                <div>Hormat Kami,</div>
                <div class="ttd-nama-perusahaan">CV. Abadi Jaya Mitra</div>
                <div class="ttd-garis"></div>
                <div class="ttd-nama">Hendra Wijaya, S.E.</div>
                <div class="ttd-jabatan">Direktur Operasional Pengadaan</div>
            </div>
        </div>

    </div>{{-- end body-surat --}}

    {{-- ========== FOOTER ========== --}}
    <div class="footer-surat">
        <div class="footer-left">
            Dokumen resmi CV. Abadi Jaya Mitra — Tidak sah tanpa tanda tangan asli
        </div>
        <div class="footer-badge">
            <span class="badge-resmi">PENAWARAN RESMI</span>
        </div>
    </div>

</body>

</html>