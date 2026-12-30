<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Data dan user bersama untuk test API wilayah. */
abstract class WilayahTestCase extends TestCase
{
    use RefreshDatabase;

    protected function loginSebagai(string $role): User
    {
        $user = User::factory()->create(['role' => $role]);
        $this->actingAs($user, 'api');

        return $user;
    }

    protected function buatCity(): City
    {
        $province = Province::create(['code' => 'NTB', 'name' => 'Nusa Tenggara Barat']);

        return City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Mataram']);
    }

    protected function buatDistrict(): District
    {
        return District::create(['city_id' => $this->buatCity()->id, 'code' => '52.71.01', 'name' => 'Ampenan']);
    }
}