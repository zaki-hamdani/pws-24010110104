<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    use WithoutModelEvents;
    public function run(): void
    {
        $data = [
            '15.04' => [ // Kabupaten Batang Hari
                ['code' => '15.04.01', 'name' => 'Muara Tembesi'],
                ['code' => '15.04.02', 'name' => 'Muara Bulian'],
            ],
            '15.05' => [ // Kabupaten Muaro Jambi
                ['code' => '15.05.01', 'name' => 'Sekernan'],
                ['code' => '15.05.02', 'name' => 'Kumpeh'],
            ],
            '15.71' => [ // Kota Jambi
                ['code' => '15.71.01', 'name' => 'Kota Baru'],
                ['code' => '15.71.02', 'name' => 'Jambi Selatan'],
            ],
            '15.72' => [ // Kota Sungai Penuh
                ['code' => '15.72.01', 'name' => 'Sungai Penuh'],
                ['code' => '15.72.02', 'name' => 'Pesisir Bukit'],
            ],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as $district) {
                District::create($district + ['city_id' => $city->id]);
            }
        }
    }
}