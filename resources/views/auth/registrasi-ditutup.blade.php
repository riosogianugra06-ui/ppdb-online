<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Ditutup - PPDB Online</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh flex items-center justify-center bg-slate-100 font-sans antialiased">
    <div class="fixed inset-0 bg-black/40 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-8 text-center">
            <div class="text-6xl mb-4">🙂</div>
            <h2 class="text-xl font-bold text-slate-900 mb-2">Registrasi Ditutup</h2>
            <p class="text-slate-500 mb-6">Kembali lagi di PPDB selanjutnya</p>
            <a href="{{ route('login') }}"
               class="inline-block rounded-lg bg-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                Kembali ke Login
            </a>
        </div>
    </div>
</body>
</html>
