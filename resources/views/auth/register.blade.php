<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — MyKos SPK Pemilihan Kos</title>
    <link rel="preconnect" href="https://api.fontshare.com">
    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@400,500,700,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="text-zinc-900 antialiased min-h-screen flex flex-col justify-between" style="font-family: 'Satoshi', sans-serif;">

    {{-- Top Bar --}}
    <header class="bg-white/85 backdrop-blur-md border-b border-orange-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-citrus-shine text-citrus-dark font-black text-base flex items-center justify-center shadow-sm shadow-orange-400/30">
                    M
                </span>
                <div class="leading-tight">
                    <div class="font-black text-base tracking-tight text-zinc-900">MyKos</div>
                    <div class="text-[11px] text-zinc-500 font-medium">SPK Metode SMART</div>
                </div>
            </a>

            <a href="{{ route('landing') }}" class="text-xs font-bold text-zinc-600 hover:text-orange-600 transition">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </header>

    {{-- Konten Register di Tengah --}}
    <main class="flex-1 flex items-center justify-center px-4 py-10">
        <div class="surface-card rounded-3xl p-7 sm:p-8 space-y-6" style="width: 100%; max-width: 440px;">
            <div class="space-y-2">
                <span class="inline-block px-3.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-orange-100 text-orange-800 border border-orange-200">
                    Registrasi Pengguna
                </span>
                <h1 class="text-2xl font-black text-zinc-900 tracking-tight pt-1">
                    Buat Akun <span class="text-citrus-gradient">MyKos</span>
                </h1>
                <p class="text-xs text-zinc-500 leading-relaxed">
                    Daftar untuk mulai menghitung rekomendasi kos dan menyimpan riwayat.
                </p>
            </div>

            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold text-zinc-700 mb-1.5">Nama Lengkap</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Nama lengkap kamu"
                        class="w-full rounded-xl bg-white border border-zinc-200 text-zinc-900 placeholder-zinc-400 px-4 py-2.5 text-sm font-medium focus:border-orange-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-zinc-700 mb-1.5">Alamat Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        placeholder="nama@email.com"
                        class="w-full rounded-xl bg-white border border-zinc-200 text-zinc-900 placeholder-zinc-400 px-4 py-2.5 text-sm font-medium focus:border-orange-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-zinc-700 mb-1.5">Kata Sandi</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-xl bg-white border border-zinc-200 text-zinc-900 placeholder-zinc-400 px-4 py-2.5 text-sm font-medium focus:border-orange-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-zinc-700 mb-1.5">Konfirmasi Kata Sandi</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi kata sandi"
                        class="w-full rounded-xl bg-white border border-zinc-200 text-zinc-900 placeholder-zinc-400 px-4 py-2.5 text-sm font-medium focus:border-orange-500 focus:outline-none"
                    >
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-citrus-shine text-citrus-dark text-sm font-black hover:brightness-95 shadow-md shadow-orange-400/30 transition cursor-pointer">
                    Daftar Akun &rarr;
                </button>
            </form>

            <div class="pt-5 border-t border-orange-100 text-center text-xs text-zinc-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-extrabold text-orange-600 hover:text-orange-700 transition">
                    Masuk di sini
                </a>
            </div>
        </div>
    </main>

    <footer class="border-t border-orange-200/60 bg-white/70 py-5 px-4 text-center text-xs text-zinc-500">
        &copy; {{ date('Y') }} MyKos &bull; Sistem Pendukung Keputusan Pemilihan Tempat Kos
    </footer>
</body>
</html>
