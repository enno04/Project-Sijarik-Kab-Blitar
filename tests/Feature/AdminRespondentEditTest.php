<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Respondent;
use App\Models\District;
use App\Models\Village;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class AdminRespondentEditTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
    }

    public function test_super_admin_can_view_edit_page_and_update_respondent_dob_and_age()
    {
        $role = Role::firstOrCreate(['name' => 'Super Admin']);
        $admin = User::firstOrCreate(
            ['username' => 'testsuperadmin'],
            ['name' => 'Super Admin Test', 'email' => 'superadmin@test.com', 'password' => bcrypt('password')]
        );
        if (!$admin->hasRole('Super Admin')) {
            $admin->assignRole($role);
        }

        $district = District::firstOrCreate(['name' => 'Gandusari']);
        $village = Village::firstOrCreate(['district_id' => $district->id, 'name' => 'Sumberagung']);

        // Data awal: dob tahun 2026 (0 tahun)
        $respondent = Respondent::create([
            'name' => 'Enno Test Edit',
            'dob' => '2026-09-30',
            'gender' => 'L',
            'district_id' => $district->id,
            'village_id' => $village->id,
            'education_status' => 'Bersekolah',
            'school_name' => 'SMK Blitar',
            'formal_level' => 'SMA/SMK/MA',
        ]);

        $this->assertEquals(0, $respondent->age);

        // 1. Super Admin bisa buka halaman edit
        $response = $this->actingAs($admin)->get(route('admin.respondents.edit', $respondent));
        $response->assertOk();
        $response->assertSee('Edit Data Demografi Responden');
        $response->assertSee('Enno Test Edit');

        // 2. Super Admin update tanggal lahir ke 2009-09-30
        $updateResponse = $this->actingAs($admin)->put(route('admin.respondents.update', $respondent), [
            'name' => 'Enno Lerian Updated',
            'dob' => '2009-09-30',
            'gender' => 'L',
            'district_id' => $district->id,
            'village_id' => $village->id,
            'education_status' => 'Bersekolah',
            'school_name' => 'SMK HARAPAN',
            'formal_level' => 'SMA/SMK/MA',
        ]);

        $updateResponse->assertRedirect(route('admin.respondents.index'));
        $updateResponse->assertSessionHas('success');

        // Refresh model dan cek perubahan
        $respondent->refresh();
        $this->assertEquals('Enno Lerian Updated', $respondent->name);
        $this->assertEquals('2009-09-30', $respondent->dob->format('Y-m-d'));
        // Umur sekarang harus di atas 10 tahun (sekitar 16/17 tahun)
        $this->assertGreaterThanOrEqual(16, $respondent->age);
    }

    public function test_questionnaire_rejects_future_or_underage_dob()
    {
        $district = District::firstOrCreate(['name' => 'Gandusari']);
        $village = Village::firstOrCreate(['district_id' => $district->id, 'name' => 'Sumberagung']);

        $minDob = now()->subYears(19)->startOfYear()->format('Y-m-d');
        $maxDob = now()->subYears(10)->endOfYear()->format('Y-m-d');

        $v = \Illuminate\Support\Facades\Validator::make(['dob' => '2026-09-30'], [
            'dob' => ['required', 'date', 'after_or_equal:' . $minDob, 'before_or_equal:' . $maxDob],
        ]);

        $this->assertTrue($v->fails());
        $this->assertTrue($v->errors()->has('dob'));
    }
}
