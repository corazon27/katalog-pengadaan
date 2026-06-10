<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>@yield('seo_title', 'Penyedia Pengadaan Barang & Komoditas Perusahaan | PT. NamaPerusahaan')</title>

    <meta name="description"
        content="@yield('seo_description', 'Mitra pengadaan barang resmi untuk instansi swasta & pemerintah. Melayani ATK, elektronik, dan furnitur kantor dengan legalitas lengkap dan aman.')">

    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title"
        content="@yield('seo_title', 'Penyedia Pengadaan Barang & Komoditas Perusahaan | PT. NamaPerusahaan')">
    <meta property="og:description"
        content="@yield('seo_description', 'Mitra pengadaan barang resmi untuk instansi swasta & pemerintah. Melayani ATK, elektronik, dan furnitur kantor dengan legalitas lengkap dan aman.')">
    <meta property="og:image" content="@yield('seo_image', asset('images/og-default-cover.jpg'))">
    {{-- Siapkan logo/banner kantor Anda di folder public/images nanti --}}
    <meta property="og:site_name" content="PT. NamaPerusahaan">
    <meta property="og:locale" content="id_ID">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title"
        content="@yield('seo_title', 'Penyedia Pengadaan Barang & Komoditas Perusahaan | PT. NamaPerusahaan')">
    <meta name="twitter:description"
        content="@yield('seo_description', 'Mitra pengadaan barang resmi untuk instansi swasta & pemerintah. Melayani ATK, elektronik, dan furnitur kantor dengan legalitas lengkap dan aman.')">
    <meta name="twitter:image" content="@yield('seo_image', asset('images/og-default-cover.jpg'))">

    <meta name="robots" content="index, follow">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    brand: {
                        50: '#E6F1FB',
                        100: '#B5D4F4',
                        200: '#85B7EB',
                        400: '#378ADD',
                        600: '#185FA5',
                        800: '#0C447C',
                        900: '#042C53',
                    }
                },
                fontFamily: {
                    sans: ['-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
                }
            }
        }
    }
    </script>
    <style>
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    html {
        scroll-behavior: smooth;
    }

    .hide-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .hide-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col justify-between">

    @include('layouts.partials.navbar')

    <main class="flex-grow">
        @yield('content')
    </main>

    @include('layouts.partials.footer')

    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
</body>

</html>