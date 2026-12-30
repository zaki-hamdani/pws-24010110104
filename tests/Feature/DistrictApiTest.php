<?php

namespace Tests\Feature;

class DistrictApiTest extends WilayahTestCase
{
    public function test_user_biasa_bisa_melihat_district_dalam_city(): void
    {
        $district = $this->buatDistrict();
        $this->loginSebagai('user');

        $this->getJson("/api/cities/{$district->city_id}/districts")
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Ampenan');
    }

    public function test_user_biasa_tidak_bisa_menghapus_district(): void
    {
        $district = $this->buatDistrict();
        $this->loginSebagai('user');

        $this->deleteJson("/api/districts/{$district->id}")->assertForbidden();

        $this->assertNotSoftDeleted($district);
    }

    public function test_kode_district_tidak_boleh_ganda(): void
    {
        $district = $this->buatDistrict();
        $this->loginSebagai('operator');

        $this->postJson('/api/districts', ['city_id' => $district->city_id, 'code' => '52.71.01', 'name' => 'Ganda'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('code');
    }
}