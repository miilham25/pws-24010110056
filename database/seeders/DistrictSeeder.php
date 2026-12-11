<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            '53.71' => [
                ['53.71.01', 'Kecamatan Alak'],
                ['53.71.03', 'Kecamatan Kelapa Lima'],
            ],
            '53.01' => [
                ['53.01.04', 'Kecamatan Semau'],
                ['53.01.05', 'Kecamatan Kupang Barat'],
            ],
            '53.04' => [
                ['53.04.01', 'Kecamatan Lamaknen'],
                ['53.04.02', 'Kecamatan Tasifeto Timur'],
            ],
            '53.08' => [
                ['53.08.03', 'Kecamatan Ende'],
                ['53.08.04', 'Kecamatan Ende Selatan'],
            ],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as [$code, $name]) {
                District::create([
                    'city_id' => $city->id,
                    'code' => $code,
                    'name' => $name,
                ]);
            }
        }
    }
}
