<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Identitas Mahasiswa - Laravel</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    @endif
</head>

<body class="bg-gradient-to-br from-blue-100 via-indigo-100 to-purple-200 
             min-h-screen flex items-center justify-center relative font-sans">

    <!-- 🔥 LOGIN LOGOUT MENU -->
    <div class="absolute top-6 right-6">

        @guest
            <a href="{{ route('login') }}"
               class="px-4 py-2 text-sm font-medium text-white 
                      bg-indigo-500 hover:bg-indigo-600 rounded-lg shadow mr-2 transition">
                Login
            </a>

            @if (Route::has('register'))
                <a href="{{ route('register') }}"
                   class="px-4 py-2 text-sm font-medium text-indigo-600 
                          bg-white hover:bg-gray-100 rounded-lg shadow transition">
                    Register
                </a>
            @endif
        @endguest

        @auth
            <span class="text-sm font-semibold text-gray-700 mr-3">
                👋 {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white 
                               bg-red-500 hover:bg-red-600 rounded-lg shadow transition">
                    Logout
                </button>
            </form>
        @endauth
    </div>

    <!-- CARD -->
    <div class="w-full max-w-md">
        <main class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-200">

            <div class="p-6 bg-gradient-to-r from-indigo-500 to-purple-600 text-white">
                <h2 class="text-lg font-semibold uppercase tracking-wider text-center">
                    🎓 Kartu Identitas Mahasiswa
                </h2>
            </div>

            <div class="p-8">
                <div class="space-y-6">

                    <div>
                        <label class="text-xs uppercase tracking-widest text-gray-500 font-bold">
                            Nama Lengkap
                        </label>
                        <p class="text-xl font-semibold text-gray-800">
                            Tegar Haikal Ramadhan
                        </p>
                    </div>

                    <div class="pt-4 border-t">
                        <label class="text-xs uppercase tracking-widest text-gray-500 font-bold">
                            Nomor Induk Mahasiswa
                        </label>
                        <p class="text-2xl font-mono text-indigo-600 font-bold">
                            20230140201
                        </p>
                    </div>

                </div>
            </div>

            <div class="px-8 py-4 bg-gray-50 text-center">
                <p class="text-xs text-gray-500">
                    Tugas Modifikasi Template Laravel
                </p>
            </div>
        </main>

        <div class="mt-6 text-center">
            <a href="/" 
               class="text-sm text-indigo-600 hover:text-indigo-800 underline font-medium">
                ← Kembali ke Beranda
            </a>
        </div>
    </div>

</body>
</html>