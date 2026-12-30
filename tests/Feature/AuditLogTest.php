<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;

class AuditLogTest extends WilayahTestCase
{
    public function test_perubahan_city_tercatat_di_audit_log(): void
    {
        $city = $this->buatCity();
        $operator = $this->loginSebagai('operator');
        $log = $this->captureLog('audit');

        $response = $this->patchJson("/api/cities/{$city->id}", ['name' => 'Kota Mataram'])->assertOk();

        $lines = $this->logLines($log);
        $this->assertCount(1, $lines);
        $this->assertSame('city.updated', $lines[0]['message']);
        $this->assertSame($operator->id, $lines[0]['context']['user_id']);
        $this->assertSame($city->id, $lines[0]['context']['id']);
        $this->assertSame(['name' => ['old' => 'Mataram', 'new' => 'Kota Mataram']], $lines[0]['context']['changes']);
        $this->assertSame($response->headers->get('X-Request-Id'), $lines[0]['extra']['request_id']);
    }

    public function test_hapus_district_mencatat_nilai_lama(): void
    {
        $district = $this->buatDistrict();
        $this->loginSebagai('admin');
        $log = $this->captureLog('audit');

        $this->deleteJson("/api/districts/{$district->id}")->assertNoContent();

        $lines = $this->logLines($log);
        $this->assertCount(1, $lines);
        $this->assertSame('district.deleted', $lines[0]['message']);
        $this->assertEqualsCanonicalizing(['city_id', 'code', 'name'], array_keys($lines[0]['context']['changes']));
        $this->assertSame(['old' => 'Ampenan', 'new' => null], $lines[0]['context']['changes']['name']);
    }

    public function test_restore_hanya_menulis_satu_baris(): void
    {
        $city = $this->buatCity();
        $city->delete();
        $this->loginSebagai('admin');
        $log = $this->captureLog('audit');

        $this->postJson("/api/cities/{$city->id}/restore")->assertOk();

        $lines = $this->logLines($log);
        $this->assertCount(1, $lines);
        $this->assertSame('city.restored', $lines[0]['message']);
        $this->assertSame(['old' => null, 'new' => 'Mataram'], $lines[0]['context']['changes']['name']);
    }

    public function test_perubahan_tanpa_login_mencatat_user_id_null(): void
    {
        $log = $this->captureLog('audit');

        $this->buatCity();

        $lines = $this->logLines($log);
        $this->assertSame(['province.created', 'city.created'], array_column($lines, 'message'));
        $this->assertNull($lines[0]['context']['user_id']);
    }

    public function test_request_ditolak_tidak_menulis_audit_log(): void
    {
        $city = $this->buatCity();
        $this->loginSebagai('operator');
        $log = $this->captureLog('audit');

        $this->patchJson("/api/cities/{$city->id}", ['name' => ''])->assertUnprocessable();

        $this->assertSame([], $this->logLines($log));
    }

    public function test_seeder_tidak_menulis_audit_log(): void
    {
        $log = $this->captureLog('audit');

        $this->seed(DatabaseSeeder::class);

        $this->assertSame([], $this->logLines($log));
    }
}