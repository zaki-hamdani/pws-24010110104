<?php

namespace Tests\Feature;

class RestoreTest extends WilayahTestCase
{
    public function test_operator_tidak_bisa_memulihkan_city(): void
    {
        $city = $this->buatCity();
        $city->delete();
        $this->loginSebagai('operator');

        $this->postJson("/api/cities/{$city->id}/restore")->assertForbidden();

        $this->assertSoftDeleted($city);
    }

    public function test_city_tidak_bisa_dipulihkan_jika_province_terhapus(): void
    {
        $city = $this->buatCity();
        $city->delete();
        $city->province->delete();
        $this->loginSebagai('admin');

        $this->postJson("/api/cities/{$city->id}/restore")->assertStatus(409);
    }

    public function test_district_tidak_bisa_dipulihkan_jika_city_terhapus(): void
    {
        $district = $this->buatDistrict();
        $district->delete();
        $district->city->delete();
        $this->loginSebagai('admin');

        $this->postJson("/api/districts/{$district->id}/restore")->assertStatus(409);
    }
}