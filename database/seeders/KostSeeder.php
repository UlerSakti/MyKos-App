<?php

namespace Database\Seeders;

use App\Models\Criterion;
use App\Models\Kost;
use App\Models\KostAssessment;
use Illuminate\Database\Seeder;

class KostSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');
        $criteria = Criterion::with('subCriteria')->get()->keyBy('code');

        $genderTypes = ['Putra', 'Putri', 'Campur'];
        $prefixes = ['Kost Griya', 'Wisma', 'Pondok', 'Kost Melati', 'Rumah Kost'];

        for ($i = 1; $i <= 12; $i++) {
            $monthlyPrice = $faker->numberBetween(500, 1800) * 1000;
            $distanceKm = $faker->randomFloat(2, 0.15, 3.50);
            $gender = $faker->randomElement($genderTypes);

            $c3Sub = $criteria['C3']->subCriteria->random();
            $c4Sub = $criteria['C4']->subCriteria->random();
            $c5Sub = $criteria['C5']->subCriteria->random();

            $kost = Kost::create([
                'name' => $faker->randomElement($prefixes) . ' ' . $faker->lastName() . ' ' . $i,
                'gender_type' => $gender,
                'address' => $faker->streetAddress() . ', ' . $faker->city(),
                'distance_km' => $distanceKm,
                'monthly_price' => $monthlyPrice,
                'facilities' => $c3Sub->label . '; ' . $c4Sub->label,
                'contact_phone' => '08' . $faker->numerify('##########'),
                'image' => null,
            ]);

            $rawScores = [
                'C1' => $monthlyPrice,
                'C2' => $distanceKm,
                'C3' => $c3Sub->value,
                'C4' => $c4Sub->value,
                'C5' => $c5Sub->value,
            ];

            foreach ($rawScores as $code => $rawValue) {
                KostAssessment::create([
                    'kost_id' => $kost->id,
                    'criterion_id' => $criteria[$code]->id,
                    'raw_value' => $rawValue,
                ]);
            }
        }
    }
}
