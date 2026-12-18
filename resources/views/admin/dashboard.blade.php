<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — MyKos SPK</title>
    <link rel="preconnect" href="https://api.fontshare.com">
    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@400,500,700,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="text-zinc-900 antialiased min-h-screen flex flex-col lg:flex-row overflow-x-hidden" style="font-family: 'Satoshi', sans-serif;">

    {{-- Sidebar Desktop Khusus Admin --}}
    <aside class="hidden lg:flex lg:flex-col w-64 shrink-0 bg-white/90 backdrop-blur-md border-r border-orange-200/70 justify-between p-5 sticky top-0 h-screen">
        <div class="space-y-7">
            <div class="flex items-center gap-3 px-2 pt-1">
                <div class="w-10 h-10 rounded-xl bg-citrus-shine text-citrus-dark font-black text-lg flex items-center justify-center shadow-md shadow-orange-400/30">
                    M
                </div>
                <div>
                    <div class="font-extrabold text-base tracking-tight text-zinc-900">MyKos Admin</div>
                    <div class="text-[11px] text-orange-600 font-bold">Panel Pengelola SPK</div>
                </div>
            </div>

            <nav class="space-y-2 text-sm">
                <div class="px-3 text-[11px] font-bold uppercase tracking-wider text-zinc-400 mb-2">Manajemen Data</div>

                <a href="{{ route('admin.dashboard') }}" class="sidebar-active-citrus flex items-center gap-3 px-4 py-2.5 rounded-xl font-bold">
                    Dashboard Admin
                </a>
                <a href="#crud-kos" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-zinc-600 hover:text-orange-700 hover:bg-orange-50/80 font-medium transition">
                    CRUD Data Kos
                </a>
                <a href="#data-kos" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-zinc-600 hover:text-orange-700 hover:bg-orange-50/80 font-medium transition">
                    Master Data Kos &amp; Nilai
                </a>
                <a href="#data-kriteria" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-zinc-600 hover:text-orange-700 hover:bg-orange-50/80 font-medium transition">
                    Master Kriteria SMART
                </a>
                <a href="{{ route('landing') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-zinc-600 hover:text-orange-700 hover:bg-orange-50/80 font-medium transition">
                    Lihat Landing Page
                </a>
            </nav>
        </div>

        <div class="pt-4 border-t border-orange-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold text-zinc-600 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                    Keluar Admin
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten Utama Admin --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white/85 backdrop-blur-md border-b border-orange-200/70 sticky top-0 z-20">
            <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        id="mobileMenuToggle"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-xl border border-orange-200 bg-orange-50/70 text-zinc-800 hover:bg-orange-100 transition cursor-pointer shrink-0"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <span class="text-sm font-extrabold text-zinc-800 truncate">Administrator Control Panel</span>
                </div>

                <div class="flex items-center gap-2.5 bg-orange-50/80 border border-orange-200 rounded-full pl-3.5 pr-1.5 py-1 shrink-0">
                    <div class="text-right leading-tight">
                        <div class="text-xs font-bold text-zinc-900">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] font-extrabold text-orange-600 uppercase">ADMIN</div>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-citrus-shine text-citrus-dark font-black text-xs flex items-center justify-center">A</div>
                </div>
            </div>

            {{-- Dropdown Menu Mobile --}}
            <div id="mobileAdminDrawer" class="hidden lg:hidden border-t border-orange-200/70 bg-white px-4 py-3.5 space-y-2 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2 rounded-xl font-bold text-orange-700 bg-orange-50">Dashboard Admin</a>
                <a href="#crud-kos" class="js-mobile-link block px-3.5 py-2 rounded-xl font-medium text-zinc-700 hover:bg-orange-50">CRUD Data Kos</a>
                <a href="#data-kos" class="js-mobile-link block px-3.5 py-2 rounded-xl font-medium text-zinc-700 hover:bg-orange-50">Master Data Kos &amp; Nilai</a>
                <a href="#data-kriteria" class="js-mobile-link block px-3.5 py-2 rounded-xl font-medium text-zinc-700 hover:bg-orange-50">Master Kriteria SMART</a>
                <a href="{{ route('landing') }}" class="block px-3.5 py-2 rounded-xl font-medium text-zinc-700 hover:bg-orange-50">Lihat Landing Page</a>
                <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-orange-100">
                    @csrf
                    <button type="submit" class="w-full text-left px-3.5 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 cursor-pointer">
                        Keluar Admin
                    </button>
                </form>
            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-7 sm:space-y-8">
            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="p-4 sm:p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 sm:p-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-medium">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Banner Admin --}}
            <section class="hero-citrus-banner rounded-2xl p-6 sm:p-7 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                <div class="space-y-1.5">
                    <div class="text-[11px] font-extrabold uppercase tracking-widest text-orange-600">HAK AKSES ADMINISTRATOR</div>
                    <h1 class="text-xl sm:text-2xl font-black text-zinc-900">Kelola Master Data Kos &amp; Kriteria SMART</h1>
                    <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">Kelola data alternatif kos (CRUD), pantau matriks nilai kriteria C1–C5, serta tinjau kriteria dan statistik sistem.</p>
                </div>
                <a href="#crud-kos" class="shrink-0 text-center px-5 py-3 rounded-xl bg-citrus-shine text-citrus-dark text-xs font-black hover:brightness-95 shadow-xs transition">
                    + Tambah / Kelola Kos
                </a>
            </section>

            {{-- 4 KPI Admin --}}
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 sm:gap-6">
                <div class="surface-card rounded-2xl p-6 space-y-1.5">
                    <div class="text-xs font-bold uppercase text-zinc-400">Total Alternatif Kos</div>
                    <div class="text-3xl font-black text-citrus-gradient">{{ $kosts->count() }}</div>
                    <div class="text-xs text-zinc-500">Terdaftar dalam database</div>
                </div>
                <div class="surface-card rounded-2xl p-6 space-y-1.5">
                    <div class="text-xs font-bold uppercase text-zinc-400">Jumlah Kriteria</div>
                    <div class="text-3xl font-black text-zinc-900">{{ $criteria->count() }}</div>
                    <div class="text-xs text-zinc-500">2 Cost &bull; 3 Benefit</div>
                </div>
                <div class="surface-card rounded-2xl p-6 space-y-1.5">
                    <div class="text-xs font-bold uppercase text-zinc-400">Pengguna Terdaftar</div>
                    <div class="text-3xl font-black text-zinc-900">{{ $totalUsers }}</div>
                    <div class="text-xs text-zinc-500">Akun mahasiswa / pencari kos</div>
                </div>
                <div class="surface-card rounded-2xl p-6 space-y-1.5">
                    <div class="text-xs font-bold uppercase text-zinc-400">Riwayat Tersimpan</div>
                    <div class="text-3xl font-black text-zinc-900">{{ $totalHistories }}</div>
                    <div class="text-xs text-zinc-500">Sesi perhitungan user</div>
                </div>
            </section>

            {{-- Form CRUD Data Kos --}}
            <section id="crud-kos" class="scroll-mt-24 surface-card rounded-2xl p-6 sm:p-7 space-y-5">
                <div class="space-y-0.5">
                    <h2 class="font-extrabold text-base text-zinc-900">CRUD Data Kos — Tambah Kos Baru</h2>
                    <p class="text-xs text-zinc-500">Tambahkan data tempat kos baru ke dalam sistem</p>
                </div>

                <form method="POST" action="{{ route('admin.kosts.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
                    @csrf

                    <div class="lg:col-span-2">
                        <label for="name" class="block text-xs font-bold text-zinc-700 mb-1.5">Nama Kos</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            placeholder="Contoh: Pondok Melati Asri"
                            class="w-full rounded-xl bg-white border border-zinc-200 text-zinc-900 px-4 py-2.5 text-sm font-medium focus:border-orange-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="gender_type" class="block text-xs font-bold text-zinc-700 mb-1.5">Tipe Penghuni</label>
                        <select
                            id="gender_type"
                            name="gender_type"
                            required
                            class="w-full rounded-xl bg-white border border-zinc-200 text-zinc-900 px-4 py-2.5 text-sm font-medium focus:border-orange-500 focus:outline-none"
                        >
                            @foreach (['Putra', 'Putri', 'Campur'] as $gender)
                                <option value="{{ $gender }}" @selected(old('gender_type') === $gender)>{{ $gender }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="monthly_price" class="block text-xs font-bold text-zinc-700 mb-1.5">Harga / Bln (Rp)</label>
                        <input
                            type="number"
                            id="monthly_price"
                            name="monthly_price"
                            value="{{ old('monthly_price') }}"
                            min="0"
                            step="10000"
                            required
                            placeholder="1000000"
                            class="w-full rounded-xl bg-white border border-zinc-200 text-zinc-900 px-4 py-2.5 text-sm font-medium focus:border-orange-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="distance_km" class="block text-xs font-bold text-zinc-700 mb-1.5">Jarak (km)</label>
                        <input
                            type="number"
                            id="distance_km"
                            name="distance_km"
                            value="{{ old('distance_km') }}"
                            min="0"
                            step="0.01"
                            required
                            placeholder="0.85"
                            class="w-full rounded-xl bg-white border border-zinc-200 text-zinc-900 px-4 py-2.5 text-sm font-medium focus:border-orange-500 focus:outline-none"
                        >
                    </div>

                    <div>
                        <button type="submit" class="w-full py-3 px-4 rounded-xl bg-citrus-shine text-citrus-dark text-xs font-black hover:brightness-95 shadow-sm shadow-orange-400/30 transition cursor-pointer">
                            + Simpan Kos
                        </button>
                    </div>

                    <div class="sm:col-span-2 lg:col-span-6">
                        <label for="address" class="block text-xs font-bold text-zinc-700 mb-1.5">Alamat Lengkap</label>
                        <input
                            type="text"
                            id="address"
                            name="address"
                            value="{{ old('address') }}"
                            required
                            placeholder="Jl. Contoh No. 12, Kecamatan..."
                            class="w-full rounded-xl bg-white border border-zinc-200 text-zinc-900 px-4 py-2.5 text-sm font-medium focus:border-orange-500 focus:outline-none"
                        >
                    </div>
                </form>
            </section>

            {{-- Tabel Master Data Kos + Nilai C1–C5 + Aksi Edit & Hapus --}}
            <section id="data-kos" class="scroll-mt-24 surface-card rounded-2xl p-6 sm:p-7 space-y-5">
                <div class="space-y-0.5">
                    <h2 class="font-extrabold text-base text-zinc-900">Master Data Alternatif Kos</h2>
                    <p class="text-xs text-zinc-500">Daftar seluruh data kos, matriks nilai kriteria C1–C5, serta aksi Edit &amp; Hapus</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-[680px] w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-orange-200/70 text-[11px] font-bold uppercase text-zinc-500 bg-orange-50/60">
                                <th class="py-3.5 px-4">Nama Kos</th>
                                <th class="py-3.5 px-4">Tipe</th>
                                <th class="py-3.5 px-4">Harga / Bln</th>
                                <th class="py-3.5 px-4">Jarak</th>
                                @foreach ($criteria as $criterion)
                                    <th class="py-3.5 px-3 text-center">{{ $criterion->code }}</th>
                                @endforeach
                                <th class="py-3.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-orange-100/80">
                            @foreach ($kosts as $kost)
                                @php
                                    $scores = $kost->assessments->pluck('raw_value', 'criterion.code');
                                @endphp
                                <tr class="hover:bg-orange-50/40">
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-zinc-900">{{ $kost->name }}</div>
                                        <div class="text-xs text-zinc-500 mt-0.5">{{ \Illuminate\Support\Str::limit($kost->address, 38) }}</div>
                                    </td>
                                    <td class="py-4 px-4 font-semibold text-orange-700">{{ $kost->gender_type }}</td>
                                    <td class="py-4 px-4 font-bold text-zinc-800 whitespace-nowrap">Rp {{ number_format($kost->monthly_price, 0, ',', '.') }}</td>
                                    <td class="py-4 px-4 text-zinc-600 whitespace-nowrap">{{ number_format($kost->distance_km, 2) }} km</td>
                                    @foreach ($criteria as $criterion)
                                        <td class="py-4 px-3 text-center text-xs font-semibold text-zinc-700">
                                            {{ $scores[$criterion->code] ?? '-' }}
                                        </td>
                                    @endforeach
                                    <td class="py-4 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <button
                                                type="button"
                                                data-kost-id="{{ $kost->id }}"
                                                class="js-toggle-edit px-3 py-1.5 rounded-lg border border-orange-300 bg-orange-50/70 text-orange-800 text-xs font-bold hover:bg-orange-100 transition cursor-pointer"
                                            >
                                                Edit
                                            </button>

                                            <form method="POST" action="{{ route('admin.kosts.destroy', $kost) }}" class="js-confirm-delete">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 text-xs font-bold hover:bg-rose-100 transition cursor-pointer"
                                                >
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- Baris Form Edit Kos Inline --}}
                                <tr id="edit-row-{{ $kost->id }}" class="hidden bg-orange-50/70">
                                    <td colspan="{{ 5 + $criteria->count() }}" class="p-5">
                                        <form method="POST" action="{{ route('admin.kosts.update', $kost) }}" class="space-y-4">
                                            @csrf
                                            @method('PUT')

                                            <div class="text-xs font-extrabold uppercase tracking-wider text-orange-700">
                                                Edit Data Kos: {{ $kost->name }}
                                            </div>

                                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                                <div>
                                                    <label class="block text-[11px] font-bold text-zinc-700 mb-1.5">Nama Kos</label>
                                                    <input type="text" name="name" value="{{ $kost->name }}" required class="w-full rounded-lg bg-white border border-zinc-200 px-3.5 py-2 text-xs font-medium">
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-bold text-zinc-700 mb-1.5">Tipe Penghuni</label>
                                                    <select name="gender_type" required class="w-full rounded-lg bg-white border border-zinc-200 px-3.5 py-2 text-xs font-medium">
                                                        @foreach (['Putra', 'Putri', 'Campur'] as $gender)
                                                            <option value="{{ $gender }}" @selected($kost->gender_type === $gender)>{{ $gender }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-bold text-zinc-700 mb-1.5">Harga / Bulan (Rp)</label>
                                                    <input type="number" name="monthly_price" value="{{ $kost->monthly_price }}" min="0" step="10000" required class="w-full rounded-lg bg-white border border-zinc-200 px-3.5 py-2 text-xs font-medium">
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-bold text-zinc-700 mb-1.5">Jarak Kampus (km)</label>
                                                    <input type="number" name="distance_km" value="{{ $kost->distance_km }}" min="0" step="0.01" required class="w-full rounded-lg bg-white border border-zinc-200 px-3.5 py-2 text-xs font-medium">
                                                </div>
                                            </div>

                                            <div>
                                                <label class="block text-[11px] font-bold text-zinc-700 mb-1.5">Alamat Lengkap</label>
                                                <input type="text" name="address" value="{{ $kost->address }}" required class="w-full rounded-lg bg-white border border-zinc-200 px-3.5 py-2 text-xs font-medium">
                                            </div>

                                            <div class="flex items-center justify-end gap-2.5 pt-1">
                                                <button type="button" data-kost-id="{{ $kost->id }}" class="js-toggle-edit px-4 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-bold hover:bg-zinc-50 transition cursor-pointer">
                                                    Batal
                                                </button>
                                                <button type="submit" class="px-4 py-2 rounded-lg bg-citrus-shine text-citrus-dark text-xs font-black hover:brightness-95 transition cursor-pointer">
                                                    Simpan Perubahan
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Tabel Master Kriteria --}}
            <section id="data-kriteria" class="scroll-mt-24 surface-card rounded-2xl p-6 sm:p-7 space-y-5">
                <div class="space-y-0.5">
                    <h2 class="font-extrabold text-base text-zinc-900">Master Kriteria &amp; Bobot Default</h2>
                    <p class="text-xs text-zinc-500">Acuan perhitungan metode SMART untuk seluruh pengguna</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-orange-200/70 text-[11px] font-bold uppercase text-zinc-500 bg-orange-50/60">
                                <th class="py-3.5 px-4">Kode</th>
                                <th class="py-3.5 px-4">Nama Kriteria</th>
                                <th class="py-3.5 px-4">Atribut</th>
                                <th class="py-3.5 px-4">Bobot Default</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-orange-100/80">
                            @foreach ($criteria as $criterion)
                                <tr>
                                    <td class="py-3.5 px-4 font-black text-orange-700">{{ $criterion->code }}</td>
                                    <td class="py-3.5 px-4 font-bold text-zinc-900">{{ $criterion->name }}</td>
                                    <td class="py-3.5 px-4">
                                        <span class="text-[10px] px-3 py-1 rounded-full font-extrabold {{ $criterion->type === 'cost' ? 'bg-orange-100 text-orange-800' : 'bg-yellow-100 text-amber-800' }}">
                                            {{ strtoupper($criterion->type) }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-zinc-800">{{ number_format($criterion->default_weight, 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script>
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const mobileAdminDrawer = document.getElementById('mobileAdminDrawer');

        if (mobileMenuToggle && mobileAdminDrawer) {
            mobileMenuToggle.addEventListener('click', function () {
                mobileAdminDrawer.classList.toggle('hidden');
            });

            document.querySelectorAll('.js-mobile-link').forEach(function (link) {
                link.addEventListener('click', function () {
                    mobileAdminDrawer.classList.add('hidden');
                });
            });
        }

        document.querySelectorAll('.js-toggle-edit').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.getAttribute('data-kost-id');
                const row = document.getElementById('edit-row-' + id);
                if (row) {
                    row.classList.toggle('hidden');
                }
            });
        });

        document.querySelectorAll('.js-confirm-delete').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (!window.confirm('Yakin ingin menghapus data kos ini?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>
