<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyKos — Sistem Pendukung Keputusan Pemilihan Kos Terbaik</title>
    <link rel="preconnect" href="https://api.fontshare.com">
    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@400,500,700,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="text-zinc-900 antialiased min-h-screen flex flex-col overflow-x-hidden" style="font-family: 'Satoshi', sans-serif;">

    {{-- Navbar Landing Page --}}
    <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-orange-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4 sm:gap-6">
            <a href="#tentang" class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                <span class="w-9 h-9 rounded-xl bg-citrus-shine text-citrus-dark font-black text-base flex items-center justify-center shadow-sm shadow-orange-400/30">
                    M
                </span>
                <div class="leading-tight">
                    <div class="font-black text-sm sm:text-base tracking-tight text-zinc-900">MyKos</div>
                    <div class="text-[11px] text-zinc-500 font-medium hidden sm:block">SPK Metode SMART</div>
                </div>
            </a>

            <nav class="flex items-center gap-4 sm:gap-8 text-xs font-bold text-zinc-600 overflow-x-auto py-1">
                <a href="#tentang" class="hover:text-orange-600 transition whitespace-nowrap">Tentang MyKos</a>
                <a href="#kriteria" class="hover:text-orange-600 transition whitespace-nowrap">Kriteria SMART</a>
                <a href="#panduan" class="hover:text-orange-600 transition whitespace-nowrap">Panduan &amp; Tutorial</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="px-4 py-2 rounded-xl bg-citrus-shine text-citrus-dark text-xs font-black hover:brightness-95 shadow-xs transition whitespace-nowrap">
                        Buka Dashboard &rarr;
                    </a>
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="hidden sm:inline-flex px-4 py-2 rounded-xl border border-orange-200 bg-white text-zinc-800 text-xs font-bold hover:bg-orange-50 transition whitespace-nowrap">
                            Daftar
                        </a>
                    @endif
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-citrus-shine text-citrus-dark text-xs font-black hover:brightness-95 shadow-xs transition whitespace-nowrap">
                            Masuk
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-11 space-y-12 sm:space-y-14 flex-1">
        {{-- Hero Section Perkenalan MyKos --}}
        <section id="tentang" class="scroll-mt-24 hero-citrus-banner rounded-3xl p-6 sm:p-10 lg:p-12 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-7 space-y-5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="px-3.5 py-1.5 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-white/90 text-orange-700 border border-orange-200">
                        Sistem Pendukung Keputusan
                    </span>
                    <span class="px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-white/80 text-zinc-700 border border-orange-200/70">
                        Metode SMART (Multi-Attribute)
                    </span>
                </div>

                <div class="text-xs font-extrabold uppercase tracking-widest text-orange-700">
                    MYKOS &bull; SIMPLE MULTI-ATTRIBUTE RATING TECHNIQUE
                </div>

                <h1 class="text-2xl sm:text-5xl font-black text-zinc-900 tracking-tight leading-[1.15] sm:leading-[1.12]">
                    Pilih Tempat Kos Terbaik Secara <span class="text-citrus-gradient">Objektif &amp; Terukur</span>
                </h1>

                <p class="text-sm sm:text-base text-zinc-600 leading-relaxed max-w-2xl">
                    <strong>MyKos</strong> adalah aplikasi web Sistem Pendukung Keputusan (SPK) yang membantu mahasiswa menemukan rekomendasi tempat kos paling sesuai dengan prioritas pribadi menggunakan metode <strong>Simple Multi-Attribute Rating Technique (SMART)</strong>.
                </p>

                <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3 pt-2">
                    @auth
                        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="w-full sm:w-auto text-center px-6 py-3.5 rounded-2xl bg-citrus-shine text-citrus-dark text-sm font-black hover:brightness-95 shadow-md shadow-orange-400/30 transition">
                            Masuk ke Dashboard Saya &rarr;
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-full sm:w-auto text-center px-6 py-3.5 rounded-2xl bg-citrus-shine text-citrus-dark text-sm font-black hover:brightness-95 shadow-md shadow-orange-400/30 transition">
                            Login untuk Mulai Menghitung &rarr;
                        </a>
                        <a href="#panduan" class="w-full sm:w-auto text-center px-6 py-3.5 rounded-2xl bg-white/90 border border-orange-200 text-zinc-800 text-sm font-bold hover:bg-white transition">
                            Lihat Panduan &amp; Tutorial
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Ilustrasi Alur SMART di Sisi Kanan --}}
            <div class="lg:col-span-5 surface-card rounded-2xl p-6 sm:p-7 space-y-4">
                <div class="text-xs font-extrabold uppercase tracking-wider text-orange-600">Cara Kerja Engine SMART</div>
                <div class="space-y-3.5">
                    <div class="p-4 rounded-xl bg-orange-50/60 border border-orange-200/70 flex items-start gap-3.5">
                        <span class="w-8 h-8 rounded-lg bg-citrus-shine text-citrus-dark font-black text-xs flex items-center justify-center shrink-0 mt-0.5">01</span>
                        <div class="text-xs leading-relaxed space-y-0.5">
                            <div class="font-bold text-zinc-900">Tentukan Bobot Kriteria</div>
                            <div class="text-zinc-500">Atur tingkat kepentingan Harga, Jarak, Fasilitas, Keamanan &amp; Kenyamanan.</div>
                        </div>
                    </div>
                    <div class="p-4 rounded-xl bg-orange-50/60 border border-orange-200/70 flex items-start gap-3.5">
                        <span class="w-8 h-8 rounded-lg bg-citrus-shine text-citrus-dark font-black text-xs flex items-center justify-center shrink-0 mt-0.5">02</span>
                        <div class="text-xs leading-relaxed space-y-0.5">
                            <div class="font-bold text-zinc-900">Normalisasi Utilitas Otomatis</div>
                            <div class="text-zinc-500">Sistem menghitung nilai utilitas kriteria Cost (C1&ndash;C2) &amp; Benefit (C3&ndash;C5).</div>
                        </div>
                    </div>
                    <div class="p-4 rounded-xl bg-orange-50/60 border border-orange-200/70 flex items-start gap-3.5">
                        <span class="w-8 h-8 rounded-lg bg-citrus-shine text-citrus-dark font-black text-xs flex items-center justify-center shrink-0 mt-0.5">03</span>
                        <div class="text-xs leading-relaxed space-y-0.5">
                            <div class="font-bold text-zinc-900">Ranking &amp; Simpan Riwayat</div>
                            <div class="text-zinc-500">Dapatkan skor akhir (V_i) tertinggi dan simpan hasil ke akunmu.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 2: 5 Kriteria Penilaian SMART --}}
        <section id="kriteria" class="scroll-mt-24 space-y-6">
            <div class="space-y-1">
                <div class="text-xs font-extrabold uppercase tracking-wider text-orange-600">Parameter Penilaian</div>
                <h2 class="text-2xl font-black text-zinc-900">5 Kriteria Utama Metode SMART</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 sm:gap-6">
                @foreach ([
                    ['code' => 'C1', 'name' => 'Harga Sewa Bulanan', 'type' => 'COST', 'desc' => 'Semakin murah biaya sewa per bulan, semakin tinggi nilai utilitasnya.'],
                    ['code' => 'C2', 'name' => 'Jarak ke Kampus', 'type' => 'COST', 'desc' => 'Semakin dekat jarak tempuh ke kampus (km), semakin tinggi skornya.'],
                    ['code' => 'C3', 'name' => 'Kelengkapan Fasilitas', 'type' => 'BENEFIT', 'desc' => 'Menilai WiFi, kamar mandi dalam, AC/kipas, parkir, dan dapur bersama.'],
                    ['code' => 'C4', 'name' => 'Keamanan & Akses', 'type' => 'BENEFIT', 'desc' => 'Menilai ketersediaan CCTV, pagar/gerbang, penjaga kos, dan akses 24 jam.'],
                    ['code' => 'C5', 'name' => 'Kenyamanan Lingkungan', 'type' => 'BENEFIT', 'desc' => 'Menilai kebersihan area kos, sirkulasi udara, dan ketenangan sekitar.'],
                ] as $item)
                    <div class="surface-card rounded-2xl p-6 flex flex-col justify-between gap-5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="w-9 h-9 rounded-xl bg-citrus-shine text-citrus-dark font-black text-xs flex items-center justify-center shrink-0">{{ $item['code'] }}</span>
                            <span class="text-[10px] px-3 py-1 rounded-full font-extrabold {{ $item['type'] === 'COST' ? 'bg-orange-100 text-orange-800 border border-orange-300' : 'bg-yellow-100 text-amber-800 border border-yellow-300' }}">
                                {{ $item['type'] }}
                            </span>
                        </div>
                        <div class="space-y-2">
                            <h3 class="font-extrabold text-sm text-zinc-900 leading-snug">{{ $item['name'] }}</h3>
                            <p class="text-xs text-zinc-500 leading-relaxed">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Section 3: Panduan & Tutorial Penggunaan --}}
        <section id="panduan" class="scroll-mt-24 surface-card rounded-3xl p-6 sm:p-9 lg:p-10 space-y-6 sm:space-y-7">
            <div class="space-y-1">
                <div class="text-xs font-extrabold uppercase tracking-wider text-orange-600">Panduan &amp; Tutorial</div>
                <h2 class="text-2xl font-black text-zinc-900">Langkah Menggunakan Aplikasi MyKos</h2>
                <p class="text-xs sm:text-sm text-zinc-500">Ikuti 4 langkah mudah berikut untuk mendapatkan rekomendasi tempat kos terbaik.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
                <div class="p-5 sm:p-6 rounded-2xl bg-orange-50/40 border border-orange-200/70 space-y-2.5">
                    <div class="text-xs font-black text-orange-600">LANGKAH 1</div>
                    <h3 class="font-extrabold text-sm sm:text-base text-zinc-900">Masuk atau Daftar Akun</h3>
                    <p class="text-xs text-zinc-600 leading-relaxed">
                        Klik tombol <strong>Masuk</strong> atau <strong>Daftar</strong> untuk mengakses halaman perhitungan rekomendasi kos.
                    </p>
                </div>
                <div class="p-5 sm:p-6 rounded-2xl bg-orange-50/40 border border-orange-200/70 space-y-2.5">
                    <div class="text-xs font-black text-orange-600">LANGKAH 2</div>
                    <h3 class="font-extrabold text-sm sm:text-base text-zinc-900">Filter Tipe &amp; Budget</h3>
                    <p class="text-xs text-zinc-600 leading-relaxed">
                        Pilih jenis penghuni kos (Putra, Putri, atau Campur) dan masukkan batas maksimal biaya sewa per bulan sesuai anggaranmu.
                    </p>
                </div>
                <div class="p-5 sm:p-6 rounded-2xl bg-orange-50/40 border border-orange-200/70 space-y-2.5">
                    <div class="text-xs font-black text-orange-600">LANGKAH 3</div>
                    <h3 class="font-extrabold text-sm sm:text-base text-zinc-900">Atur Bobot Prioritas</h3>
                    <p class="text-xs text-zinc-600 leading-relaxed">
                        Isi angka bobot kriteria C1 sampai C5 sesuai kebutuhanmu. Sistem otomatis menormalisasi total bobot menjadi 1.00.
                    </p>
                </div>
                <div class="p-5 sm:p-6 rounded-2xl bg-orange-50/40 border border-orange-200/70 space-y-2.5">
                    <div class="text-xs font-black text-orange-600">LANGKAH 4</div>
                    <h3 class="font-extrabold text-sm sm:text-base text-zinc-900">Lihat Ranking &amp; Simpan</h3>
                    <p class="text-xs text-zinc-600 leading-relaxed">
                        Klik <strong>Hitung &amp; Perbarui Ranking</strong> untuk melihat peringkat #1 beserta rincian skor utilitas, lalu simpan hasilnya ke riwayat.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-orange-200/60 bg-white/70 py-5 px-4 text-center text-xs text-zinc-500">
        &copy; {{ date('Y') }} MyKos &bull; Sistem Pendukung Keputusan Pemilihan Tempat Kos (Metode SMART)
    </footer>
</body>
</html>
