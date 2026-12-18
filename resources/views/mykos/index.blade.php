<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User — MyKos SPK Pemilihan Kos (SMART)</title>
    <link rel="preconnect" href="https://api.fontshare.com">
    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@400,500,700,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="text-zinc-900 antialiased min-h-screen flex flex-col overflow-x-hidden" style="font-family: 'Satoshi', sans-serif;">

    {{-- Top Navbar Khusus User --}}
    <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-orange-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4 sm:gap-6">
            <div class="flex items-center gap-4 sm:gap-7 min-w-0">
                <a href="{{ route('user.dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                    <span class="w-9 h-9 rounded-xl bg-citrus-shine text-citrus-dark font-black text-base flex items-center justify-center shadow-sm shadow-orange-400/30">
                        M
                    </span>
                    <div class="leading-tight">
                        <div class="font-black text-sm sm:text-base tracking-tight text-zinc-900">MyKos</div>
                        <div class="text-[11px] text-zinc-500 font-medium hidden sm:block">Dashboard Pencari Kos</div>
                    </div>
                </a>

                <nav class="flex items-center gap-4 sm:gap-6 text-xs font-bold text-zinc-600 overflow-x-auto py-1">
                    <a href="{{ route('landing') }}" class="hover:text-orange-600 transition whitespace-nowrap">Landing Page</a>
                    <a href="#pengaturan-bobot" class="hover:text-orange-600 transition whitespace-nowrap">Atur Bobot</a>
                    <a href="#hasil-ranking" class="hover:text-orange-600 transition whitespace-nowrap">Ranking Kos</a>
                    <a href="#riwayat-tersimpan" class="hover:text-orange-600 transition whitespace-nowrap">Riwayat</a>
                </nav>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <span class="hidden lg:inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold bg-orange-50 text-orange-700 border border-orange-200">
                    {{ auth()->user()->name }} (USER)
                </span>
                @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-xl border border-zinc-200 bg-white text-zinc-700 text-xs font-bold hover:bg-zinc-50 transition cursor-pointer whitespace-nowrap">
                            Keluar
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </header>

    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-7 sm:py-9 space-y-8 sm:space-y-9 flex-1">
        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="p-4 sm:p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 sm:p-5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs sm:text-sm font-medium">
                {{ session('error') }}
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

        {{-- Hero Banner Dashboard User --}}
        @php
            $topKost = $rankings->first();
            $topScore = $topKost
                ? (float) (is_array($topKost)
                    ? ($topKost['final_score'] ?? $topKost['score'] ?? $topKost['v_score'] ?? $topKost['preference_score'] ?? 0)
                    : ($topKost->final_score ?? $topKost->score ?? 0))
                : 0;
            $topKostModel = $topKost
                ? (is_array($topKost)
                    ? ($topKost['kost'] ?? $topKost['item'] ?? $topKost['alternative'] ?? $topKost['model'] ?? null)
                    : $topKost)
                : null;
        @endphp
        <section class="hero-citrus-banner rounded-3xl p-6 sm:p-8 lg:p-9 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 sm:gap-8">
            <div class="space-y-3 max-w-2xl">
                <div class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider bg-white/90 text-orange-700 border border-orange-200">
                    Area Pengguna Terdaftar &bull; {{ auth()->user()->name }}
                </div>
                <h1 class="text-2xl sm:text-4xl font-black text-zinc-900 tracking-tight">
                    Rekomendasi Tempat Kos Terbaik
                </h1>
                <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">
                    Atur filter tipe penghuni, batas harga sewa, dan bobot kepentingan kriteria (C1–C5). Hitung peringkat alternatif kos dengan metode SMART dan simpan hasilnya ke riwayat akunmu.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3.5 sm:gap-4 shrink-0">
                <div class="surface-card rounded-2xl p-4 sm:p-5 space-y-1">
                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-zinc-400">Alternatif Kos</div>
                    <div class="text-xl sm:text-2xl font-black text-citrus-gradient">{{ $rankings->count() }}</div>
                    <div class="text-[11px] text-zinc-500">Kos dianalisis</div>
                </div>
                <div class="surface-card rounded-2xl p-4 sm:p-5 space-y-1">
                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-zinc-400">Total Bobot</div>
                    <div class="text-xl sm:text-2xl font-black text-zinc-900">{{ number_format($totalRawWeight, 0) }}</div>
                    <div class="text-[11px] text-zinc-500">Normalisasi = 1.00</div>
                </div>
                <div class="surface-card rounded-2xl p-4 sm:p-5 space-y-1 col-span-2 sm:col-span-1">
                    <div class="text-[10px] font-extrabold uppercase tracking-wider text-zinc-400">Skor #1 (V_i)</div>
                    <div class="text-xl sm:text-2xl font-black text-orange-700">{{ $topKost ? number_format($topScore, 4) : '0.0000' }}</div>
                    <div class="text-[11px] text-zinc-500 truncate">{{ data_get($topKostModel, 'name', '-') }}</div>
                </div>
            </div>
        </section>

        {{-- Grid Utama: Panel Bobot & Tabel Hasil --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 sm:gap-8 items-start">
            {{-- Panel Kiri: Pengaturan Bobot & Filter --}}
            <section id="pengaturan-bobot" class="scroll-mt-24 xl:col-span-4 surface-card rounded-2xl p-6 sm:p-7 space-y-5">
                <div class="flex items-center justify-between gap-2">
                    <div class="space-y-0.5">
                        <h2 class="font-extrabold text-base text-zinc-900">Pengaturan Bobot &amp; Filter</h2>
                        <p class="text-xs text-zinc-500">Ubah prioritas kriteria sesuai kebutuhan</p>
                    </div>
                    <a href="{{ route('user.dashboard') }}" class="text-xs font-bold text-orange-600 hover:text-orange-700 transition shrink-0">
                        Reset Default
                    </a>
                </div>

                <form method="GET" action="{{ route('user.dashboard') }}" class="space-y-4">
                    <div>
                        <label for="gender_type" class="block text-xs font-bold text-zinc-700 mb-1.5">Tipe Penghuni Kos</label>
                        <select id="gender_type" name="gender_type" class="w-full rounded-xl bg-white border border-zinc-200 text-zinc-900 px-4 py-2.5 text-sm font-medium focus:border-orange-500 focus:outline-none">
                            <option value="">Semua Tipe</option>
                            @foreach (['Putra', 'Putri', 'Campur'] as $gender)
                                <option value="{{ $gender }}" @selected(($filters['gender_type'] ?? '') === $gender)>{{ $gender }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="max_price" class="block text-xs font-bold text-zinc-700 mb-1.5">Batas Harga Sewa / Bulan (Rp)</label>
                        <input
                            type="number"
                            id="max_price"
                            name="max_price"
                            step="50000"
                            min="0"
                            value="{{ $filters['max_price'] ?? '' }}"
                            placeholder="Contoh: 1200000"
                            class="w-full rounded-xl bg-white border border-zinc-200 text-zinc-900 placeholder-zinc-400 px-4 py-2.5 text-sm font-medium focus:border-orange-500 focus:outline-none"
                        >
                    </div>

                    <div class="border-t border-orange-100 pt-5 space-y-3.5">
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-zinc-400">Bobot Kriteria (SMART)</div>
                        @foreach ($criteria as $criterion)
                            @php
                                $code = $criterion->code;
                                $normWeight = $normalizedWeights[$code] ?? 0;
                            @endphp
                            <div class="p-4 rounded-xl bg-orange-50/40 border border-orange-200/60 hover:border-orange-400/70 transition space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <label for="weight_{{ $code }}" class="text-xs font-bold text-zinc-800">
                                        {{ $code }} — {{ $criterion->name }}
                                    </label>
                                    <span class="text-[10px] px-2.5 py-1 rounded-full font-extrabold tracking-wide shrink-0 {{ $criterion->type === 'cost' ? 'bg-orange-100 text-orange-800 border border-orange-300' : 'bg-yellow-100 text-amber-800 border border-yellow-300' }}">
                                        {{ strtoupper($criterion->type) }}
                                    </span>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-2.5">
                                    <input
                                        type="number"
                                        id="weight_{{ $code }}"
                                        name="weights[{{ $code }}]"
                                        step="1"
                                        min="0"
                                        max="1000"
                                        value="{{ $activeWeights[$code] }}"
                                        class="w-24 rounded-lg bg-white border border-zinc-200 text-zinc-900 px-3 py-1.5 text-sm font-extrabold focus:border-orange-500 focus:outline-none"
                                    >
                                    <span class="text-xs text-zinc-500">
                                        Normalisasi (w_j): <strong class="text-orange-700">{{ number_format($normWeight, 4) }}</strong>
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-2 flex flex-col gap-3">
                        <button type="submit" class="w-full py-3 px-4 rounded-xl bg-citrus-shine text-citrus-dark text-sm font-black hover:brightness-95 shadow-md shadow-orange-400/30 transition cursor-pointer">
                            Hitung &amp; Perbarui Ranking
                        </button>

                        <input
                            type="text"
                            name="session_title"
                            value="{{ $sessionTitle ?? '' }}"
                            placeholder="Judul catatan riwayat (opsional)"
                            class="w-full rounded-xl bg-white border border-zinc-200 text-zinc-900 placeholder-zinc-400 px-4 py-2.5 text-xs focus:border-orange-500 focus:outline-none"
                        >
                        <button
                            type="submit"
                            formaction="{{ route('user.history.store') }}"
                            formmethod="POST"
                            class="w-full py-2.5 px-4 rounded-xl border border-orange-300 bg-orange-50/60 text-orange-800 text-xs font-bold hover:bg-orange-100/70 transition cursor-pointer"
                        >
                            @csrf
                            Simpan Hasil ke Riwayat Akun
                        </button>
                    </div>
                </form>
            </section>

            {{-- Panel Kanan: Tabel Perankingan SMART & Riwayat --}}
            <section id="hasil-ranking" class="scroll-mt-24 xl:col-span-8 space-y-6 sm:space-y-8 min-w-0">
                <div class="surface-card rounded-2xl p-6 sm:p-7 space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div class="space-y-0.5">
                            <h2 class="font-extrabold text-base text-zinc-900">Hasil Perankingan Alternatif Kos</h2>
                            <p class="text-xs text-zinc-500">Diurutkan berdasarkan nilai preferensi akhir SMART tertinggi (geser tabel ke samping di layar kecil)</p>
                        </div>
                        <span class="text-xs text-zinc-500">Format sel: <span class="text-zinc-800 font-semibold">Utilitas</span> / <span class="text-orange-600 font-semibold">Skor Terbobot</span></span>
                    </div>

                    @if ($rankings->isEmpty())
                        <div class="text-center py-12 text-sm text-zinc-500">
                            Tidak ada data kos yang sesuai dengan filter yang dipilih.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-[680px] w-full text-left border-collapse text-xs sm:text-sm">
                                <thead>
                                    <tr class="border-b border-orange-200/70 text-[11px] font-bold uppercase tracking-wider text-zinc-500 bg-orange-50/60">
                                        <th class="py-3.5 px-4 rounded-tl-xl">Rank</th>
                                        <th class="py-3.5 px-4">Nama &amp; Tipe Kos</th>
                                        <th class="py-3.5 px-4">Harga / Bln</th>
                                        <th class="py-3.5 px-4">Jarak</th>
                                        @foreach ($criteria as $criterion)
                                            <th class="py-3.5 px-3 text-center" title="{{ $criterion->name }}">
                                                {{ $criterion->code }}<br>
                                                <span class="text-[10px] font-normal text-zinc-400">u / skor</span>
                                            </th>
                                        @endforeach
                                        <th class="py-3.5 px-4 text-right rounded-tr-xl text-orange-700">Skor (V_i)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-orange-100/80">
                                    @foreach ($rankings as $index => $row)
                                        @php
                                            $kost = is_array($row)
                                                ? ($row['kost'] ?? $row['item'] ?? $row['alternative'] ?? $row['model'] ?? $row)
                                                : $row;
                                            $rankNumber = is_array($row) ? ($row['rank'] ?? ($index + 1)) : ($index + 1);
                                            $rowScore = (float) (is_array($row)
                                                ? ($row['final_score'] ?? $row['score'] ?? $row['v_score'] ?? $row['preference_score'] ?? 0)
                                                : ($row->final_score ?? $row->score ?? 0));
                                            $utilities = is_array($row) ? ($row['utilities'] ?? $row['utility'] ?? []) : [];
                                            $weightedScores = is_array($row) ? ($row['weighted_scores'] ?? $row['scores'] ?? []) : [];
                                        @endphp
                                        <tr class="{{ (int) $rankNumber === 1 ? 'bg-gradient-to-r from-orange-50/90 via-yellow-50/60 to-transparent' : 'hover:bg-orange-50/40' }} transition">
                                            <td class="py-4 px-4 font-bold">
                                                @if ((int) $rankNumber === 1)
                                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-citrus-shine text-citrus-dark text-xs font-black shadow-sm shadow-orange-400/30">#1</span>
                                                @elseif ((int) $rankNumber === 2)
                                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-zinc-900 text-white text-xs font-bold">#2</span>
                                                @elseif ((int) $rankNumber === 3)
                                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-orange-100 text-orange-800 border border-orange-300 text-xs font-bold">#3</span>
                                                @else
                                                    <span class="text-zinc-500 font-semibold px-2">#{{ $rankNumber }}</span>
                                                @endif
                                            </td>
                                            <td class="py-4 px-4">
                                                <div class="font-bold text-zinc-900">{{ data_get($kost, 'name', '-') }}</div>
                                                <div class="text-xs text-zinc-500 mt-0.5">
                                                    <span class="text-orange-600 font-semibold">{{ data_get($kost, 'gender_type', '-') }}</span> &bull; {{ \Illuminate\Support\Str::limit((string) data_get($kost, 'address', '-'), 34) }}
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 whitespace-nowrap font-bold text-zinc-800">
                                                Rp {{ number_format((float) data_get($kost, 'monthly_price', 0), 0, ',', '.') }}
                                            </td>
                                            <td class="py-4 px-4 whitespace-nowrap text-zinc-600 font-medium">
                                                {{ number_format((float) data_get($kost, 'distance_km', 0), 2) }} km
                                            </td>
                                            @foreach ($criteria as $criterion)
                                                @php
                                                    $code = $criterion->code;
                                                    $uVal = $utilities[$code] ?? $utilities[$criterion->id] ?? 0;
                                                    $sVal = $weightedScores[$code] ?? $weightedScores[$criterion->id] ?? 0;
                                                @endphp
                                                <td class="py-4 px-3 text-center text-xs">
                                                    <div class="font-semibold text-zinc-700">{{ number_format((float) $uVal, 2) }}</div>
                                                    <div class="text-[11px] font-medium text-orange-600">{{ number_format((float) $sVal, 4) }}</div>
                                                </td>
                                            @endforeach
                                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                                <span class="inline-block px-3.5 py-1.5 rounded-xl badge-citrus-score font-black text-xs sm:text-sm">
                                                    {{ number_format($rowScore, 4) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <div id="riwayat-tersimpan" class="scroll-mt-24 surface-card rounded-2xl p-6 sm:p-7 space-y-4">
                    <h2 class="font-extrabold text-base text-zinc-900">Riwayat Rekomendasi Tersimpan</h2>
                    @if ($histories->isEmpty())
                        <p class="text-xs text-zinc-500">Belum ada riwayat perhitungan yang disimpan.</p>
                    @else
                        <div class="space-y-3">
                            @foreach ($histories as $history)
                                @php
                                    $snapshotList = is_array($history->results_snapshot) ? $history->results_snapshot : [];
                                    $topPick = $snapshotList[0] ?? null;
                                    $pickScore = $topPick
                                        ? (float) ($topPick['final_score'] ?? $topPick['score'] ?? $topPick['v_score'] ?? $topPick['preference_score'] ?? 0)
                                        : 0;
                                @endphp
                                <div class="p-4 rounded-xl bg-orange-50/40 border border-orange-200/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs">
                                    <div class="space-y-0.5">
                                        <div class="font-bold text-zinc-900">{{ $history->session_title }}</div>
                                        <div class="text-zinc-500">Disimpan {{ $history->created_at->diffForHumans() }}</div>
                                    </div>
                                    @if ($topPick)
                                        <div class="sm:text-right">
                                            <span class="text-zinc-500">Peringkat #1:</span>
                                            <strong class="text-orange-700">{{ $topPick['kost_name'] ?? '-' }}</strong>
                                            <span class="text-zinc-500">({{ number_format($pickScore, 4) }})</span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        </div>
    </main>

    <footer class="border-t border-orange-200/60 bg-white/70 py-5 px-4 text-center text-xs text-zinc-500">
        &copy; {{ date('Y') }} MyKos &bull; Dashboard User Metode SMART
    </footer>
</body>
</html>
