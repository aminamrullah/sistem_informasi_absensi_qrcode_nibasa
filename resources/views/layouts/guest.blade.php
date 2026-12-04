<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Nibasa Shibyan Daycare') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden">
            {{-- Background --}}
            <div class="absolute inset-0 bg-gradient-to-br from-pink-50 via-white to-pink-100"></div>
            <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-pink-200/30 rounded-full -translate-y-1/2 translate-x-1/4 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-pink-300/20 rounded-full translate-y-1/2 -translate-x-1/4 blur-3xl"></div>

            <div class="relative z-10">
                <a href="/">
                    <img src="{{ asset('logo.jpg') }}" alt="Nibasa Shibyan" class="w-20 h-20 rounded-2xl object-cover shadow-lg">
                </a>
            </div>

            <div class="relative z-10 w-full sm:max-w-md mt-6 px-8 py-6 bg-white shadow-xl border border-gray-200 overflow-hidden sm:rounded-2xl">
                {{ $slot }}
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('status'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('status')),
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
            @endif

            @if($errors->any())
            Swal.fire({
                icon: 'warning',
                title: 'Validasi Gagal',
                html: `<ul style="text-align:left;margin:0;padding-left:1.2em;color:#374151;">
                    @foreach($errors->all() as $e)
                    <li style="margin-bottom:4px;font-size:14px;">{{ $e }}</li>
                    @endforeach
                </ul>`,
                confirmButtonColor: '#ec4899',
            });
            @endif
        });
        </script>
    </body>
</html>
