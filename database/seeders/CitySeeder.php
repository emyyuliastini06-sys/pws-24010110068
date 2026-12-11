<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $province = Province::where('code', 'MLK')->firstOrFail();

        $cities = [
            ['code' => '81.71', 'name' => 'Kota Ambon'],
            ['code' => '81.72', 'name' => 'Kota Tual'],
            ['code' => '81.03', 'name' => 'Kabupaten Maluku Tengah'],
            ['code' => '81.02', 'name' => 'Kabupaten Maluku Tenggara'],
        ];

        foreach ($cities as $city) {
            City::create(['province_id' => $province->id] + $city);
        }
    }
}