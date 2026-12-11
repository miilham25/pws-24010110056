<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $ntt = Province::where('code', 'NTT')->firstOrFail();

        $cities = [
            ['53.71', 'Kota Kupang'],
            ['53.01', 'Kabupaten Kupang'],
            ['53.04', 'Kabupaten Belu'],
            ['53.08', 'Kabupaten Ende'],
        ];

        foreach ($cities as [$code, $name]) {
            City::create([
                'province_id' => $ntt->id,
                'code' => $code,
                'name' => $name,
            ]);
        }
    }
}
