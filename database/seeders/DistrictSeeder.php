<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            '81.71' => [ // Kota Ambon
                ['81.71.01', 'Nusaniwe'],
                ['81.71.02', 'Sirimau'],
            ],
            '81.72' => [ // Kota Tual
                ['81.72.01', 'Pulau Dullah Selatan'],
                ['81.72.02', 'Pulau Dullah Utara'],
            ],
            '81.03' => [ // Kabupaten Maluku Tengah
                ['81.03.01', 'Amahai'],
                ['81.03.02', 'Salahutu'],
            ],
            '81.02' => [ // Kabupaten Maluku Tenggara
                ['81.02.01', 'Kei Kecil'],
                ['81.02.02', 'Kei Besar'],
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