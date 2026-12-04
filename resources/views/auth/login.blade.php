<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Nibasa Shibyan Daycare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

{{-- Animated background --}}
<div class="absolute inset-0 bg-gradient-to-br from-pink-50 via-white to-pink-100"></div>
<div class="absolute top-0 right-0 w-[500px] h-[500px] bg-gradient-to-bl from-pink-200/40 to-transparent rounded-full -translate-y-1/2 translate-x-1/4 blur-3xl"></div>
<div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-gradient-to-tr from-pink-300/30 to-transparent rounded-full translate-y-1/2 -translate-x-1/4 blur-3xl"></div>
<div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-pink-100/30 rounded-full blur-3xl"></div>

<div class="w-full max-w-md relative z-10">
    {{-- Brand --}}
    <div class="text-center mb-8">
        <img src="{{ asset('logo.jpg') }}" alt="Nibasa Shibyan" class="w-16 h-16 rounded-2xl mx-auto mb-5 shadow-xl shadow-pink-500/25 transform hover:scale-105 transition-transform duration-300 object-cover">
        <h1 class="text-2xl font-extrabold text-gray-800 tracking-tight">Nibasa Shibyan Daycare</h1>
        <p class="text-gray-500 text-sm mt-1.5 font-medium">Sistem Informasi Absensi Berbasis QR-Code</p>
    </div>

    {{-- Card --}}
    <div class="bg-white rounded-2xl p-8 shadow-xl border border-gray-200">
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="nama@nibasa.id"
                    class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm bg-gray-50/50
                           focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
            </div>

            <div x-data="{ show: false }">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <div class="relative">
                    <input :type="show ? 'text' : 'password'" name="password" required
                        placeholder="Masukkan password"
                        class="w-full border border-gray-200 rounded-xl pl-4 pr-11 py-3 text-sm bg-gray-50/50
                               focus:ring-2 focus:ring-pink-500/20 focus:border-pink-400 focus:bg-white outline-none transition-all duration-200">
                    <button type="button" @click="show = !show"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-pink-500 transition-colors">
                        <svg x-show="!show" class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg x-show="show" x-cloak class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                    </button>
                </div>
            </div>

            <label class="flex items-center gap-2.5 cursor-pointer group">
                <input type="checkbox" name="remember" class="w-4 h-4 text-pink-600 rounded-md border-gray-300 focus:ring-pink-500 transition-colors">
                <span class="text-sm text-gray-600 group-hover:text-gray-700 transition-colors">Ingat saya</span>
            </label>

            <button type="submit"
                class="w-full bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white font-semibold py-3 rounded-xl text-sm transition-all duration-200 shadow-lg shadow-pink-500/25 hover:shadow-xl hover:shadow-pink-500/30 hover:-translate-y-0.5 active:translate-y-0">
                Masuk
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    @if($errors->any())
    Swal.fire({
        icon: 'error',
        title: 'Login Gagal',
        html: `<ul style="text-align:left;margin:0;padding-left:1.2em;color:#374151;">
            @foreach($errors->all() as $e)
            <li style="margin-bottom:4px;font-size:14px;">{{ $e }}</li>
            @endforeach
        </ul>`,
        confirmButtonColor: '#ec4899',
    });
    @endif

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
});
</script>
</body>
</html>
