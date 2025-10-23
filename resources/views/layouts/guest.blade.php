<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Absensi PT MJA') }}</title>

    {{-- 🧩 Font & Styles --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased bg-gradient-to-t from-blue-50 to-white min-h-screen flex flex-col justify-center items-center">
    
    {{-- 🔵 Bagian Logo --}}
    <div class="flex justify-center mb-6">
        <div class="bg-white rounded-full shadow-lg w-24 h-24 flex items-center justify-center border border-gray-200">
            <img src="{{ asset('images/logomarpin.jpg') }}" 
                 alt="Logo Absensi" 
                 class="w-16 h-16 object-contain rounded-full">
        </div>
    </div>

    {{-- 🧩 Bagian Form --}}
    <div class="w-full sm:max-w-md px-6 py-4">
        {{ $slot }}
    </div>

</body>
</html>
