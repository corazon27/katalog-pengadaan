<x-guest-layout>
    <div class="flex min-h-screen bg-gray-50" x-data="{ loading: false }">

        @if ($errors->any())
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
            x-transition:enter="transform ease-out duration-300 transition"
            x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
            x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
            x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed top-5 right-5 z-50 max-w-sm w-full bg-white shadow-2xl rounded-xl border-l-4 border-red-500 p-4 flex items-start space-x-3 pointer-events-auto">
            <div class="flex-shrink-0 text-red-500">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-sm font-bold text-gray-900">Gagal Masuk!</p>
                <p class="mt-1 text-xs text-gray-600">Email atau password yang Anda masukkan tidak sesuai.</p>
            </div>
            <button @click="show = false" class="text-gray-400 hover:text-gray-600">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        @endif

        <div
            class="flex flex-col justify-center flex-1 px-8 py-12 sm:px-16 lg:flex-none lg:w-[480px] bg-white shadow-xl z-10">
            <div class="w-full max-w-sm mx-auto lg:w-96">

                <div class="mb-8 text-center lg:text-left">
                    <h2 class="text-3xl font-extrabold tracking-tight text-gray-900">
                        Sistem Pengadaan
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Silakan masuk untuk mengelola katalog produk.
                    </p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-6" @submit="loading = true">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email Perusahaan</label>
                        <div class="mt-1">
                            <input id="email" name="email" type="email" autocomplete="email" required
                                value="{{ old('email') }}"
                                class="block w-full px-4 py-3 text-gray-900 placeholder-gray-400 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('email') border-red-500 @enderror">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                        <div class="mt-1">
                            <input id="password" name="password" type="password" autocomplete="current-password"
                                required
                                class="block w-full px-4 py-3 text-gray-900 placeholder-gray-400 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('password') border-red-500 @enderror">
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember_me" name="remember" type="checkbox"
                                class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="remember_me" class="block ml-2 text-sm text-gray-900">Ingat Saya</label>
                        </div>
                    </div>

                    <div>
                        <button type="submit" :disabled="loading"
                            class="flex justify-center items-center w-full px-4 py-3 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out disabled:opacity-75 disabled:cursor-not-allowed">

                            <span x-show="!loading">Masuk Ke Dashboard</span>

                            <span x-show="loading" class="flex items-center justify-center">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                Memverifikasi Data...
                            </span>
                        </button>
                    </div>
                </form>

            </div>
        </div>

        <div class="relative flex-1 hidden w-0 lg:block">
            <div class="absolute inset-0 bg-gradient-to-tr from-blue-900/80 to-gray-900/40 mix-blend-multiply z-10">
            </div>
            <img class="absolute inset-0 object-cover w-full h-full"
                src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80"
                alt="B2B Procurement Logistics Warehouse">

            <div class="absolute bottom-16 left-16 right-16 z-20 text-white">
                <h3 class="text-4xl font-bold leading-tight">Solusi Pengadaan Barang <br> Cepat, Tepat, & Tepercaya.
                </h3>
                <p class="mt-4 text-lg text-gray-200">Kelola ribuan item katalog, pantau permintaan penawaran, dan
                    layani klien korporat dalam satu sistem terintegrasi.</p>
            </div>
        </div>

    </div>
</x-guest-layout>