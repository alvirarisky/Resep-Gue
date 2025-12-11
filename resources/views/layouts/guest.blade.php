<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login | Resep Gue</title>
        
        {{-- Hapus semua @vite atau link Tailwind CSS default Breeze --}}
        
        {{-- Tambahkan Bootstrap CDN --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
        
        {{-- Tambahkan CSS Kustom Admin Anda --}}
        <link rel="stylesheet" href="{{ asset('assets/css/style-admin.css') }}">
    </head>
    <body class="antialiased" style="background-color: #f4f7f6;">
        {{-- Hapus semua div layout Tailwind dan biarkan kontennya masuk ke slot --}}
        <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
            {{ $slot }}
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>