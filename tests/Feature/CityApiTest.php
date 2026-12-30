<?php

namespace Tests\Feature;

use App\Models\Province;

class CityApiTest extends WilayahTestCase
{
    public function test_tamu_tidak_bisa_melihat_daftar_city(): void
    {
        $this->getJson('/api/cities')->assertUnauthorized();
    }

    public function test_operator_bisa_menambah_city(): void
    {
        $province = Province::create(['code' => 'NTB', 'name' => 'Nusa Tenggara Barat']);
        $this->loginSebagai('operator');

        $this->postJson('/api/cities', ['province_id' => $province->id, 'code' => '52.72', 'name' => 'Kota Bima'])
            ->assertCreated()
            ->assertHeader('X-Request-Id');

        $this->assertDatabaseHas('cities', ['code' => '52.72']);
    }

    public function test_user_biasa_tidak_bisa_mengubah_city(): void
    {
        $city = $this->buatCity();
        $this->loginSebagai('user');

        $this->patchJson("/api/cities/{$city->id}", ['name' => 'Lain'])->assertForbidden();

        $this->assertDatabaseHas('cities', ['id' => $city->id, 'name' => 'Mataram']);
    }

    public function test_city_yang_masih_punya_district_tidak_bisa_dihapus(): void
    {
        $district = $this->buatDistrict();
        $this->loginSebagai('admin');

        $this->deleteJson("/api/cities/{$district->city_id}")->assertStatus(409);
    }

    public function test_province_yang_masih_punya_city_tidak_bisa_dihapus(): void
    {
        $city = $this->buatCity();
        $this->loginSebagai('admin');

        $this->deleteJson("/api/provinces/{$city->province_id}")->assertStatus(409);
    }
}