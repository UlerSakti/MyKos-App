<?php

namespace Database\Seeders;

use App\Models\Criterion;
use App\Models\SubCriterion;
use Illuminate\Database\Seeder;

class CriteriaAndSubCriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $criteriaData = [
            [
                'code' => 'C1',
                'name' => 'Harga Sewa Bulanan',
                'type' => 'cost',
                'default_weight' => 30,
                'subs' => [],
            ],
            [
                'code' => 'C2',
                'name' => 'Jarak ke Kampus (km)',
                'type' => 'cost',
                'default_weight' => 25,
                'subs' => [],
            ],
            [
                'code' => 'C3',
                'name' => 'Kelengkapan Fasilitas',
                'type' => 'benefit',
                'default_weight' => 20,
                'subs' => [
                    ['label' => 'Sangat Lengkap (AC, Wi-Fi, KM Dalam, Kasur, Lemari)', 'value' => 100],
                    ['label' => 'Lengkap (Wi-Fi, KM Dalam, Kasur, Lemari)', 'value' => 75],
                    ['label' => 'Cukup (Kasur, Lemari, KM Luar)', 'value' => 50],
                    ['label' => 'Minimalis (Kasur, Lemari)', 'value' => 25],
                ],
            ],
            [
                'code' => 'C4',
                'name' => 'Keamanan & Akses',
                'type' => 'benefit',
                'default_weight' => 15,
                'subs' => [
                    ['label' => 'CCTV 24 Jam + Penjaga + Akses 24 Jam', 'value' => 100],
                    ['label' => 'CCTV 24 Jam + Gerbang Terkunci Malam', 'value' => 75],
                    ['label' => 'Pagar Keliling + Jam Malam', 'value' => 50],
                    ['label' => 'Standar Lingkungan Warga', 'value' => 25],
                ],
            ],
            [
                'code' => 'C5',
                'name' => 'Kenyamanan & Kebersihan Lingkungan',
                'type' => 'benefit',
                'default_weight' => 10,
                'subs' => [
                    ['label' => 'Sangat Bersih & Tenang', 'value' => 100],
                    ['label' => 'Bersih & Cukup Tenang', 'value' => 75],
                    ['label' => 'Standar', 'value' => 50],
                    ['label' => 'Ramai / Dekat Jalan Utama', 'value' => 25],
                ],
            ],
        ];

        foreach ($criteriaData as $item) {
            $criterion = Criterion::updateOrCreate(
                ['code' => $item['code']],
                [
                    'name' => $item['name'],
                    'type' => $item['type'],
                    'default_weight' => $item['default_weight'],
                ]
            );

            foreach ($item['subs'] as $sub) {
                SubCriterion::updateOrCreate(
                    [
                        'criterion_id' => $criterion->id,
                        'label' => $sub['label'],
                    ],
                    ['value' => $sub['value']]
                );
            }
        }
    }
}
