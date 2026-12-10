<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $province = Province::where('code', '15')->firstOrFail();

        $cities = [
            ['code' => '15.04', 'name' => 'Kabupaten Batang Hari'],
            ['code' => '15.05', 'name' => 'Kabupaten Muaro Jambi'],
            ['code' => '15.71', 'name' => 'Kota Jambi'],
            ['code' => '15.72', 'name' => 'Kota Sungai Penuh'],
        ];

        foreach ($cities as $city) {
            City::create($city + ['province_id' => $province->id]);
        }
    }
}