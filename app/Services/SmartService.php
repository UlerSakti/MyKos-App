<?php

namespace App\Services;

use App\Models\Kost;
use Illuminate\Support\Collection;

class SmartService
{
    /**
     * Menghitung utilitas (u_ij), skor terbobot, skor akhir (V_i), dan peringkat SMART.
     *
     * @param  Collection<int, Kost>|array<int, Kost>  $kosts
     * @param  Collection<int, \App\Models\Criterion>  $criteria
     * @param  array<string, float|int>  $normalizedWeights
     * @return Collection<int, array<string, mixed>>
     */
    public function calculate($kosts, $criteria, array $normalizedWeights): Collection
    {
        $kostCollection = $kosts instanceof Collection ? $kosts : collect($kosts);
        $criteriaCollection = $criteria instanceof Collection ? $criteria : collect($criteria);

        if ($kostCollection->isEmpty() || $criteriaCollection->isEmpty()) {
            return collect();
        }

        // 1. Petakan nilai mentah per kriteria untuk setiap kos: [kost_id][criterion_code] = raw_value
        $matrix = [];
        foreach ($kostCollection as $kost) {
            $byCode = [];

            foreach ($kost->assessments ?? [] as $assessment) {
                if ($assessment->criterion) {
                    $byCode[$assessment->criterion->code] = (float) $assessment->raw_value;
                }
            }

            // Fallback jika ada kriteria yang belum memiliki record assessment pada kos tertentu
            foreach ($criteriaCollection as $criterion) {
                if (!array_key_exists($criterion->code, $byCode)) {
                    $byCode[$criterion->code] = match ($criterion->code) {
                        'C1' => (float) ($kost->monthly_price ?? 0),
                        'C2' => (float) ($kost->distance_km ?? 0),
                        default => 0.0,
                    };
                }
            }

            $matrix[$kost->id] = $byCode;
        }

        // 2. Hitung min dan max tiap kriteria dari alternatif yang dianalisis
        $bounds = [];
        foreach ($criteriaCollection as $criterion) {
            $code = $criterion->code;
            $values = [];

            foreach ($matrix as $rowVals) {
                if (array_key_exists($code, $rowVals)) {
                    $values[] = (float) $rowVals[$code];
                }
            }

            $bounds[$code] = [
                'min' => !empty($values) ? min($values) : 0.0,
                'max' => !empty($values) ? max($values) : 0.0,
            ];
        }

        // 3. Hitung utilitas (u_ij) dan skor akhir SMART (V_i)
        $scored = $kostCollection->map(function ($kost) use ($criteriaCollection, $matrix, $bounds, $normalizedWeights) {
            $utilities = [];
            $weightedScores = [];
            $finalScore = 0.0;

            foreach ($criteriaCollection as $criterion) {
                $code = $criterion->code;
                $type = strtolower((string) $criterion->type);
                $cVal = (float) ($matrix[$kost->id][$code] ?? 0.0);
                $minVal = (float) ($bounds[$code]['min'] ?? 0.0);
                $maxVal = (float) ($bounds[$code]['max'] ?? 0.0);
                $diff = $maxVal - $minVal;

                if ($diff == 0.0) {
                    $utility = 1.0;
                } elseif ($type === 'cost') {
                    $utility = ($maxVal - $cVal) / $diff;
                } else {
                    // benefit
                    $utility = ($cVal - $minVal) / $diff;
                }

                // Batasi nilai utilitas di rentang [0, 1]
                $utility = max(0.0, min(1.0, $utility));
                $w = (float) ($normalizedWeights[$code] ?? 0.0);
                $weighted = $w * $utility;

                $utilities[$code] = round($utility, 4);
                $weightedScores[$code] = round($weighted, 4);
                $finalScore += $weighted;
            }

            return [
                'kost' => $kost,
                'raw_values' => $matrix[$kost->id] ?? [],
                'utilities' => $utilities,
                'weighted_scores' => $weightedScores,
                'final_score' => round($finalScore, 4),
            ];
        });

        // 4. Urutkan dari skor SMART tertinggi ke terendah lalu beri nomor peringkat
        return $scored
            ->sortByDesc('final_score')
            ->values()
            ->map(function (array $item, int $index) {
                $item['rank'] = $index + 1;
                return $item;
            });
    }
}
