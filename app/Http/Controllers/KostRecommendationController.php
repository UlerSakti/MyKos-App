<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use App\Models\Kost;
use App\Models\RecommendationHistory;
use App\Models\User;
use App\Services\SmartService;
use Illuminate\Http\Request;

class KostRecommendationController extends Controller
{
    /**
     * Halaman utama Dashboard User (perhitungan & perankingan SMART).
     */
    public function index(Request $request, SmartService $smartService)
    {
        if ($request->user()?->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $criteria = Criterion::orderBy('code')->get();

        $filters = [
            'gender_type' => $request->input('gender_type'),
            'max_price' => $request->input('max_price'),
        ];

        $defaultWeights = $criteria->pluck('default_weight', 'code')
            ->map(fn ($w) => (float) $w)
            ->toArray();

        $inputWeights = $request->input('weights', []);
        $activeWeights = [];

        foreach ($criteria as $criterion) {
            $code = $criterion->code;
            $rawWeight = $inputWeights[$code] ?? $defaultWeights[$code] ?? 0;
            $activeWeights[$code] = max(0.0, (float) $rawWeight);
        }

        $totalRawWeight = array_sum($activeWeights);
        $normalizedWeights = [];

        if ($totalRawWeight > 0) {
            foreach ($activeWeights as $code => $weight) {
                $normalizedWeights[$code] = $weight / $totalRawWeight;
            }
        } else {
            $count = max(1, $criteria->count());
            foreach ($activeWeights as $code => $_) {
                $normalizedWeights[$code] = 1 / $count;
            }
        }

        $query = Kost::with('assessments.criterion');

        if (!empty($filters['gender_type'])) {
            $query->where('gender_type', $filters['gender_type']);
        }

        if (!empty($filters['max_price']) && is_numeric($filters['max_price'])) {
            $query->where('monthly_price', '<=', (int) $filters['max_price']);
        }

        $kosts = $query->get();
        $rankings = $smartService->calculate($kosts, $criteria, $normalizedWeights);

        $histories = $request->user()
            ? RecommendationHistory::where('user_id', $request->user()->id)
                ->latest()
                ->take(10)
                ->get()
            : collect();

        $sessionTitle = $request->input('session_title');

        return view('mykos.index', compact(
            'criteria',
            'filters',
            'activeWeights',
            'normalizedWeights',
            'totalRawWeight',
            'rankings',
            'histories',
            'sessionTitle'
        ));
    }

    /**
     * Menyimpan hasil perhitungan SMART ke riwayat akun user lalu kembali ke Dashboard User.
     */
    public function saveHistory(Request $request, SmartService $smartService)
    {
        $validated = $request->validate([
            'session_title' => ['nullable', 'string', 'max:120'],
            'gender_type' => ['nullable', 'string', 'in:Putra,Putri,Campur'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'weights' => ['nullable', 'array'],
            'weights.*' => ['nullable', 'numeric', 'min:0', 'max:1000'],
        ]);

        $criteria = Criterion::orderBy('code')->get();

        $defaultWeights = $criteria->pluck('default_weight', 'code')
            ->map(fn ($w) => (float) $w)
            ->toArray();

        $inputWeights = $validated['weights'] ?? [];
        $activeWeights = [];

        foreach ($criteria as $criterion) {
            $code = $criterion->code;
            $rawWeight = $inputWeights[$code] ?? $defaultWeights[$code] ?? 0;
            $activeWeights[$code] = max(0.0, (float) $rawWeight);
        }

        $totalRawWeight = array_sum($activeWeights);
        $normalizedWeights = [];

        if ($totalRawWeight > 0) {
            foreach ($activeWeights as $code => $weight) {
                $normalizedWeights[$code] = $weight / $totalRawWeight;
            }
        } else {
            $count = max(1, $criteria->count());
            foreach ($activeWeights as $code => $_) {
                $normalizedWeights[$code] = 1 / $count;
            }
        }

        $query = Kost::with('assessments.criterion');

        if (!empty($validated['gender_type'])) {
            $query->where('gender_type', $validated['gender_type']);
        }

        if (!empty($validated['max_price'])) {
            $query->where('monthly_price', '<=', (int) $validated['max_price']);
        }

        $kosts = $query->get();
        $rankings = $smartService->calculate($kosts, $criteria, $normalizedWeights);

        $snapshot = $rankings->map(function ($row) {
            return [
                'rank' => $row['rank'],
                'kost_id' => $row['kost']->id,
                'kost_name' => $row['kost']->name,
                'monthly_price' => $row['kost']->monthly_price,
                'distance_km' => $row['kost']->distance_km,
                'final_score' => $row['final_score'],
            ];
        })->values()->all();

        $title = trim((string) ($validated['session_title'] ?? ''));
        if ($title === '') {
            $title = 'Rekomendasi SMART — ' . now()->format('d M Y H:i');
        }

        RecommendationHistory::create([
            'user_id' => $request->user()->id,
            'session_title' => $title,
            'weights_snapshot' => [
                'raw' => $activeWeights,
                'normalized' => $normalizedWeights,
                'filters' => [
                    'gender_type' => $validated['gender_type'] ?? null,
                    'max_price' => $validated['max_price'] ?? null,
                ],
            ],
            'results_snapshot' => $snapshot,
        ]);

        return redirect()
            ->route('user.dashboard', [
                'gender_type' => $validated['gender_type'] ?? null,
                'max_price' => $validated['max_price'] ?? null,
                'weights' => $activeWeights,
            ])
            ->with('success', 'Hasil rekomendasi berhasil disimpan ke riwayat akun.');
    }

    /**
     * Halaman Dashboard khusus Admin untuk melihat master data kos, kriteria & statistik.
     */
    public function adminDashboard(SmartService $smartService)
    {
        $kosts = Kost::with('assessments.criterion')->latest()->get();
        $criteria = Criterion::orderBy('code')->get();
        $totalUsers = User::where('role', 'user')->count();
        $totalHistories = RecommendationHistory::count();

        return view('admin.dashboard', compact('kosts', 'criteria', 'totalUsers', 'totalHistories'));
    }
}
