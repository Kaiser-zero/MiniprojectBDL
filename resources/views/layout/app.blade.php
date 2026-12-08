<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') – SiAkad</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Tambahan <head> per halaman (mis. CSS khusus cetak) --}}
    @stack('head')
</head>
<body class="min-h-screen bg-gray-50 font-sans text-gray-800 antialiased print:bg-white">

    {{-- Sidebar (disembunyikan saat cetak) --}}
    @include('partial.sidebar')

    <div class="flex min-h-screen flex-col lg:ml-64 print:ml-0">
        {{-- Navbar (disembunyikan saat cetak) --}}
        @include('partial.navbar')

        <main class="flex-1 p-4 sm:p-6 print:p-0">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
