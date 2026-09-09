<?php

namespace Tests\Feature;

use Tests\TestCase;
use Livewire\Livewire;
use App\Livewire\QuestionnaireForm;
use App\Models\District;
use App\Models\Village;
use App\Models\Respondent;
use App\Models\Aspiration;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class AdminPersistenceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
        $district = District::create(['name' => 'Kecamatan Kanigoro']);
        Village::create(['district_id' => $district->id, 'name' => 'Desa Kanigoro']);
    }

    public function test_form_submission_persists_to_db_and_renders_in_admin()
    {
        $district = District::first();
        $village = Village::where('district_id', $district->id)->first();

        $uniqueName = 'Anak Test Verifikasi Admin Persistensi';
        $cleanHabitData = [
            'Ayah' => 'Tidak Pernah',
            'Ibu' => 'Sering',
            'Keluarga Lainnya' => 'Kadang-kadang',
            'Lingkungan Sekitar' => 'Jarang',
        ];
        $studySupportData = [
            'Ayah' => 'Sering',
            'Ibu' => 'Selalu',
            'Keluarga Lainnya' => 'Kadang-kadang',
            'Lingkungan Sekitar' => 'Jarang',
        ];
        $leisureSupportData = [
            'Ayah' => 'Kadang-kadang',
            'Ibu' => 'Sering',
            'Keluarga Lainnya' => 'Jarang',
            'Lingkungan Sekitar' => 'Tidak Pernah',
        ];
        $worshipData = [
            'Ayah' => 'Selalu',
            'Ibu' => 'Selalu',
            'Lingkungan Sekitar' => 'Sering',
        ];
        $opinionData = [
            'Ayah' => 'Sering',
            'Ibu' => 'Selalu',
            'Lingkungan Sekitar' => 'Kadang-kadang',
        ];
        $choresData = [
            'Ayah' => 'Kadang-kadang',
            'Ibu' => 'Sering',
            'Lingkungan Sekitar' => 'Jarang',
        ];
        $gadgetImpactData = [
            'Ayah' => 'Sering',
            'Ibu' => 'Selalu',
            'Lingkungan Sekitar' => 'Kadang-kadang',
        ];
        $gadgetAccompaniedData = [
            'Ayah' => 'Kadang-kadang',
            'Ibu' => 'Sering',
            'Lingkungan Sekitar' => 'Tidak Pernah',
        ];

        $internetExperiencesData = [
            'Melihat iklan judi' => 'Ya',
            'Melihat tayangan atau iklan tidak sopan' => 'Tidak',
            'Ditipu' => 'Tidak',
            'Dibully' => 'Ya',
            'Dimintai uang/pulsa' => 'Tidak',
            'Diancam' => 'Tidak',
            'Diajak bertemu' => 'Tidak',
            'Diperlihatkan atau dikirimi gambar/foto/ video tidak sopan' => 'Ya',
            'Diminta mengirim/ membuat foto/ video tidak sopan' => 'Tidak',
        ];

        $physicalViolenceData = [
            'Dicubit' => 'Ya',
            'Dijewer' => 'Ya',
            'Dijambak (ditarik rambutnya)' => 'Tidak',
            'Dipukul' => 'Ya',
            'Ditendang' => 'Tidak',
            'Diinjak' => 'Tidak',
            'Ditampar' => 'Tidak',
            'Didorong' => 'Ya',
            'Dikurung' => 'Tidak',
            'Ditarik' => 'Tidak',
        ];

        $psychologicalViolenceData = [
            'Dibandingkan dengan anak lain' => 'Ya',
            'Dibully' => 'Ya',
            'Dipelototin' => 'Tidak',
            'Dibentak' => 'Ya',
            'Dimarahi' => 'Ya',
            'Dihina' => 'Tidak',
            'Diusir' => 'Tidak',
            'Dipermalukan' => 'Ya',
        ];

        $violenceActorsData = ['Ayah', 'Ibu', 'Teman'];
        $psychActorsData = ['Ayah', 'Lingkungan sekitar'];
        $customSituation = 'Saat ini sedang fokus belajar mandiri dan wirausaha';

        Livewire::test(QuestionnaireForm::class)
            ->set('step', 5)
            ->set('district_id', $district->id)
            ->set('village_id', $village->id)
            ->set('name', $uniqueName)
            ->set('gender', 'Laki-laki')
            ->set('dob', '2010-05-15')
            ->set('profile', [
                'education_status' => 'Bersekolah',
                'education_type' => 'Formal',
                'formal_level' => 'SMP / MTs',
                'school_name' => 'SMPN 1 Blitar',
                'last_class' => 'Kelas 8',
            ])
            ->set('civil_rights', [
                'has_akta' => 'Ya',
                'id_card' => 'Punya KIA (Kartu Identitas Anak)',
                'benefit' => 'Memudahkan pendaftaran sekolah & bansos',
                'knows_kia' => 'Ya',
                'has_kia' => 'Ya',
                'who_explained' => 'Guru dan Orang Tua',
            ])
            ->set('child_participation', [
                'joined_org' => 'Ya',
                'active_in_org' => 'Ya',
                'org_field' => 'OSIS / Forum Anak',
                'where_involved' => 'Sekolah',
                'opinion_opportunity' => 'Sering',
                'is_disabled' => 'Tidak',
                'info_needed' => ['Pendidikan / Beasiswa', 'Kesehatan Anak'],
                'info_source' => ['Media Sosial', 'Guru'],
            ])
            ->set('family_environment', [
                'knows_child_rights' => 'Tahu',
                'feel_comfortable' => 'Ya',
                'violence_forms' => ['Verbal'],
                'parent_knowledge_needed' => ['Pola Asuh Positif'],
            ])
            ->set('early_marriage_prevention', [
                'knows_dispensation' => 'Tahu',
                'cause_marriage' => ['Faktor Ekonomi'],
                'effort_marriage' => ['Edukasi remaja'],
                'knows_2p' => 'Tahu',
                'involved_in_2p' => 'Ya',
                'activity_2p' => 'Sosialisasi sebaya',
            ])
            ->set('child_friendly_public_space', [
                'visited_rbra' => 'Pernah',
                'has_cfd' => 'Ya',
                'play_space_input' => 'Taman bermain ramah anak ditambah fasilitas WiFi edukasi',
                'transport_to_school' => 'Sepeda',
                'has_crossing_officer' => 'Ada',
                'has_safe_sidewalk' => 'Ada',
            ])
            ->set('health_and_welfare', [
                'access_easy' => 'Mudah',
                'main_issue' => 'Kesehatan Mental / Stres',
                'service_to_improve' => 'Konseling remaja gratis',
                'clean_habit_reminded' => $cleanHabitData,
                'smokes' => 'Tidak',
                'study_support' => $studySupportData,
                'leisure_support' => $leisureSupportData,
                'support_types' => ['Uang Saku', 'Bimbingan Belajar'],
                'worship_encouraged' => $worshipData,
                'opinion_encouraged' => $opinionData,
                'chores_encouraged' => $choresData,
            ])
            ->set('education_and_culture', [
                'has_adequate_facilities' => 'Cukup',
                'comfortable_at_school' => 'Ya, sangat nyaman',
                'school_facility_to_improve' => 'Toilet dan Sanitasi',
                'gadget_impact_explained' => $gadgetImpactData,
                'frequent_leisure_activity' => 'Bermain game / Berselancar di medsos',
                'gadget_allowed' => 'Boleh',
                'gadget_main_usage' => 'Belajar & Hiburan',
                'game_genres' => ['Petualangan / Edukasi'],
                'gov_activity_desired' => 'Festival Minat Bakat Anak',
            ])
            ->set('special_protection', [
                'feel_safe' => 'Selalu',
                'unsafe_place' => 'Internet/media sosial',
                'has_gadget_rules' => 'Ya',
                'gadget_accompanied' => $gadgetAccompaniedData,
                'gadget_usage_duration' => '1-2 jam sehari',
                'internet_experiences' => $internetExperiencesData,
                'experienced_violence' => 'Ya',
                'physical_violence' => $physicalViolenceData,
                'violence_actors' => $violenceActorsData,
                'psychological_violence' => $psychologicalViolenceData,
                'psychological_actors' => $psychActorsData,
                'current_situation' => 'Kondisi di atas tidak menggambarkan kondisi saya',
                'current_situation_custom' => $customSituation,
                'report_to' => 'UPTD PPA',
                'wishes' => 'Semoga Blitar makin ramah anak dan banyak ruang terbuka hijau gratis.',
            ])
            ->call('submit')
            ->assertHasNoErrors();

        $saved = Respondent::where('name', $uniqueName)->first();
        $this->assertNotNull($saved, 'Responden harus tersimpan di database');

        $aspiration = $saved->aspiration;
        $this->assertNotNull($aspiration, 'Aspirasi harus tersimpan di database');

        $this->assertEquals($cleanHabitData, $aspiration->health_and_welfare['clean_habit_reminded']);
        $this->assertEquals($studySupportData, $aspiration->health_and_welfare['study_support']);
        $this->assertEquals($leisureSupportData, $aspiration->health_and_welfare['leisure_support']);
        $this->assertEquals($worshipData, $aspiration->health_and_welfare['worship_encouraged']);
        $this->assertEquals($opinionData, $aspiration->health_and_welfare['opinion_encouraged']);
        $this->assertEquals($choresData, $aspiration->health_and_welfare['chores_encouraged']);
        $this->assertEquals($gadgetImpactData, $aspiration->education_and_culture['gadget_impact_explained']);
        $this->assertEquals($gadgetAccompaniedData, $aspiration->special_protection['gadget_accompanied']);

        // Check Special Protection DB Persistence
        $this->assertEquals($internetExperiencesData, $aspiration->special_protection['internet_experiences']);
        $this->assertEquals('Ya', $aspiration->special_protection['experienced_violence']);
        $this->assertEquals($physicalViolenceData, $aspiration->special_protection['physical_violence']);
        $this->assertEquals($violenceActorsData, $aspiration->special_protection['violence_actors']);
        $this->assertEquals($psychologicalViolenceData, $aspiration->special_protection['psychological_violence']);
        $this->assertEquals($psychActorsData, $aspiration->special_protection['psychological_actors']);
        $this->assertEquals('Kondisi di atas tidak menggambarkan kondisi saya', $aspiration->special_protection['current_situation']);
        $this->assertEquals($customSituation, $aspiration->special_protection['current_situation_custom']);
        $this->assertEquals('UPTD PPA', $aspiration->special_protection['report_to']);

        // Check view rendering
        $viewResp = view('admin.respondents.show', ['respondent' => $saved])->render();
        $this->assertStringContainsString('Dukungan Belajar & Tugas Sekolah:', $viewResp);
        $this->assertStringContainsString('Dukungan Minat/Bakat/Waktu Luang:', $viewResp);
        $this->assertStringContainsString('Dorongan Beribadah:', $viewResp);
        $this->assertStringContainsString('Penjelasan Manfaat & Dampak Negatif Gadget:', $viewResp);
        $this->assertStringContainsString('Pendampingan Saat Main Gadget:', $viewResp);
        $this->assertStringContainsString('Pengalaman Selama Menggunakan Internet (No. 6):', $viewResp);
        $this->assertStringContainsString('Melihat iklan judi', $viewResp);
        $this->assertStringContainsString('Detail Bentuk &amp; Pelaku Kekerasan yang Dialami:', $viewResp);
        $this->assertStringContainsString('Dicubit', $viewResp);
        $this->assertStringContainsString('UPTD PPA', $viewResp);
        $this->assertStringContainsString($customSituation, $viewResp);

        $viewAsp = view('admin.aspirations.show', ['respondent' => $saved])->render();
        $this->assertStringContainsString('Dukungan Belajar & Tugas Sekolah:', $viewAsp);
        $this->assertStringContainsString('Pendampingan Saat Main Gadget:', $viewAsp);
        $this->assertStringContainsString('Pengalaman Selama Menggunakan Internet (No. 6):', $viewAsp);
        $this->assertStringContainsString('Detail Bentuk &amp; Pelaku Kekerasan yang Dialami:', $viewAsp);
        $this->assertStringContainsString('Semoga Blitar makin ramah anak', $viewAsp);
        $this->assertStringContainsString($customSituation, $viewAsp);

        $controller = new \App\Http\Controllers\Admin\AdminDashboardController();
        $viewDash = $controller->index()->render();
        $this->assertStringContainsString($uniqueName, $viewDash);
    }

    public function test_support_types_checkbox_selection_and_behavior()
    {
        $test = Livewire::test(QuestionnaireForm::class)
            ->set('step', 4);

        // Verify initial state is empty array, NOT string or boolean
        $hw = $test->get('health_and_welfare');
        $this->assertIsArray($hw['support_types']);
        $this->assertEmpty($hw['support_types']);

        // 1. Select one option: only that option is selected (NOT ALL options!)
        $test->set('health_and_welfare.support_types', ['Didampingi saat belajar']);
        $hw = $test->get('health_and_welfare');
        $this->assertCount(1, $hw['support_types']);
        $this->assertEquals(['Didampingi saat belajar'], $hw['support_types']);

        // 2. Select two options
        $test->set('health_and_welfare.support_types', ['Didampingi saat belajar', 'Diberi semangat atau motivasi']);
        $hw = $test->get('health_and_welfare');
        $this->assertCount(2, $hw['support_types']);

        // 3. Select 'Belum pernah mendapat dukungan': should clear other options
        $test->set('health_and_welfare.support_types', [
            'Didampingi saat belajar',
            'Diberi semangat atau motivasi',
            'Belum pernah mendapat dukungan'
        ]);
        $hw = $test->get('health_and_welfare');
        $this->assertEquals(['Belum pernah mendapat dukungan'], $hw['support_types']);

        // 4. Selecting another option after 'Belum pernah mendapat dukungan' clears 'Belum pernah mendapat dukungan'
        $test->set('health_and_welfare.support_types', [
            'Belum pernah mendapat dukungan',
            'Disediakan buku atau alat belajar'
        ]);
        $hw = $test->get('health_and_welfare');
        $this->assertEquals(['Disediakan buku atau alat belajar'], $hw['support_types']);

        // 5. Selecting more than 3 options is capped at max 3
        $test->set('health_and_welfare.support_types', [
            'Didampingi saat belajar',
            'Diberi semangat atau motivasi',
            'Disediakan buku atau alat belajar',
            'Diikutkan les atau bimbingan belajar'
        ]);
        $hw = $test->get('health_and_welfare');
        $this->assertCount(3, $hw['support_types']);

        // 6. Interactive toggleSupportType tests
        $test->set('health_and_welfare.support_types', []);
        $test->call('toggleSupportType', 'Didampingi saat belajar');
        $this->assertCount(1, $test->get('health_and_welfare.support_types'));

        $test->call('toggleSupportType', 'Diberi semangat atau motivasi');
        $this->assertCount(2, $test->get('health_and_welfare.support_types'));

        $test->call('toggleSupportType', 'Disediakan buku atau alat belajar');
        $this->assertCount(3, $test->get('health_and_welfare.support_types'));
        $this->assertEquals([
            'Didampingi saat belajar',
            'Diberi semangat atau motivasi',
            'Disediakan buku atau alat belajar'
        ], $test->get('health_and_welfare.support_types'));

        // Uncheck one option
        $test->call('toggleSupportType', 'Diberi semangat atau motivasi');
        $this->assertCount(2, $test->get('health_and_welfare.support_types'));
        $this->assertEquals([
            'Didampingi saat belajar',
            'Disediakan buku atau alat belajar'
        ], $test->get('health_and_welfare.support_types'));

        // Toggle 'Belum pernah mendapat dukungan'
        $test->call('toggleSupportType', 'Belum pernah mendapat dukungan');
        $this->assertCount(1, $test->get('health_and_welfare.support_types'));
        $this->assertEquals(['Belum pernah mendapat dukungan'], $test->get('health_and_welfare.support_types'));
    }

    public function test_special_protection_interactive_behavior_and_validation()
    {
        $test = Livewire::test(QuestionnaireForm::class)
            ->set('step', 5);

        // 1. Test setAllInternetExperiencesToNo
        $test->call('setAllInternetExperiencesToNo');
        $sp = $test->get('special_protection');
        $this->assertCount(9, $sp['internet_experiences']);
        foreach ($sp['internet_experiences'] as $val) {
            $this->assertEquals('Tidak', $val);
        }

        // 2. Test toggling experienced_violence from Ya to Tidak resets details
        $test->set('special_protection.experienced_violence', 'Ya')
            ->set('special_protection.physical_violence.Dicubit', 'Ya')
            ->set('special_protection.violence_actors', ['Ayah', 'Ibu'])
            ->set('special_protection.psychological_violence.Dibentak', 'Ya')
            ->set('special_protection.psychological_actors', ['Teman']);

        $sp = $test->get('special_protection');
        $this->assertEquals('Ya', $sp['physical_violence']['Dicubit']);
        $this->assertEquals(['Ayah', 'Ibu'], $sp['violence_actors']);

        // Now set to Tidak via component update
        $test->set('special_protection.experienced_violence', 'Tidak');
        $sp = $test->get('special_protection');
        $this->assertEquals('', $sp['physical_violence']['Dicubit']);
        $this->assertEmpty($sp['violence_actors']);
        $this->assertEquals('', $sp['psychological_violence']['Dibentak']);
        $this->assertEmpty($sp['psychological_actors']);

        // 3. Test current_situation custom text reset when another option is picked
        $test->set('special_protection.current_situation', 'Kondisi di atas tidak menggambarkan kondisi saya')
            ->set('special_protection.current_situation_custom', 'Kondisi khusus tertentu');

        $this->assertEquals('Kondisi khusus tertentu', $test->get('special_protection')['current_situation_custom']);

        $test->set('special_protection.current_situation', 'Senang lebih dekat dengan orang tua');
        $this->assertEquals('', $test->get('special_protection')['current_situation_custom']);

        // 4. Test Q9 is hidden when no physical violence is Ya, and appears when Ya is chosen
        $test->set('special_protection.experienced_violence', 'Ya');
        $this->assertFalse($test->instance()->hasPhysicalViolenceYes());
        $test->assertDontSee('block-violence-actors');

        $test->set('special_protection.physical_violence.Dipukul', 'Ya');
        $this->assertTrue($test->instance()->hasPhysicalViolenceYes());
        $test->assertSee('block-violence-actors');
        $test->assertSee('pada no 8, siapa yang paling sering melakukannya');

        // Reset Dipukul to Tidak -> Q9 hides and actors reset
        $test->set('special_protection.violence_actors', ['Ayah']);
        $test->set('special_protection.physical_violence.Dipukul', 'Tidak');
        $this->assertFalse($test->instance()->hasPhysicalViolenceYes());
        $this->assertEmpty($test->get('special_protection')['violence_actors']);
        $test->assertDontSee('block-violence-actors');

        // 5. Test Q11 is hidden when no psychological violence is Ya, and appears when Ya is chosen
        $this->assertFalse($test->instance()->hasPsychologicalViolenceYes());
        $test->assertDontSee('block-psychological-actors');

        $test->set('special_protection.psychological_violence.Dibentak', 'Ya');
        $this->assertTrue($test->instance()->hasPsychologicalViolenceYes());
        $test->assertSee('block-psychological-actors');
        $test->assertSee('pada no 10 siapa yang melakukannya');

        // Reset Dibentak to '' -> Q11 hides and actors reset
        $test->set('special_protection.psychological_actors', ['Teman']);
        $test->set('special_protection.psychological_violence.Dibentak', '');
        $this->assertFalse($test->instance()->hasPsychologicalViolenceYes());
        $this->assertEmpty($test->get('special_protection')['psychological_actors']);
        $test->assertDontSee('block-psychological-actors');

        // 6. Test skippability: Q8 & Q10 can be left completely blank and still pass validation
        $test->call('setAllInternetExperiencesToNo');
        $test->set('education_and_culture', [
            'comfortable_at_school' => 'Ya',
            'school_facility_to_improve' => 'Toilet',
            'gadget_allowed' => 'Tidak',
            'gadget_impact_explained' => ['Ayah' => 'Ya'],
            'frequent_leisure_activity' => 'Membaca',
            'gadget_main_usage' => 'Belajar',
            'gov_activity_desired' => 'Pelatihan',
        ]);
        $test->set('special_protection.feel_safe', 'Ya')
            ->set('special_protection.unsafe_place', 'Jalan sepi')
            ->set('special_protection.has_gadget_rules', 'Ya')
            ->set('special_protection.gadget_usage_duration', '1 - 2 Jam')
            ->set('special_protection.gadget_accompanied', ['Ibu' => 'Ya'])
            ->set('special_protection.experienced_violence', 'Ya')
            // Leave physical_violence and psychological_violence completely blank (skipped)
            ->set('special_protection.current_situation', 'Senang belajar')
            ->set('special_protection.report_to', 'Orang tua')
            ->set('special_protection.wishes', 'Semoga anak Blitar semakin bahagia dan terlindungi.');

        $this->assertTrue($test->instance()->validateStep());

        // 7. Test wishes (No. 14) is optional/nullable
        $test->set('special_protection.wishes', '');
        $this->assertTrue($test->instance()->validateStep());
        $test->assertHasNoErrors(['special_protection.wishes']);
    }

    public function test_submit_with_unanswered_questions_fails_and_dispatches_error()
    {
        $initialRespondents = Respondent::count();
        $test = Livewire::test(QuestionnaireForm::class)
            ->set('step', 5);

        try {
            $test->call('submit');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Expected
        }

        $test->assertDispatched('show-error');
        $test->assertDispatched('scroll-to-first-error');
        $this->assertEquals($initialRespondents, Respondent::count(), 'Respondent must NOT be created when validation fails.');
    }

    public function test_request_final_submit_with_unanswered_questions_dispatches_error_and_does_not_prompt_confirmation()
    {
        $test = Livewire::test(QuestionnaireForm::class)
            ->set('step', 5);

        try {
            $test->call('requestFinalSubmit');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Expected
        }

        $test->assertDispatched('show-error');
        $test->assertDispatched('scroll-to-first-error');
        $test->assertNotDispatched('prompt-final-confirmation');
    }

    public function test_post_submission_cleans_session_and_mounts_at_step_one()
    {
        $district = District::first();
        $village = Village::where('district_id', $district->id)->first();

        // 1. Simulasikan pengisian lengkap dan submit berhasil
        $uniqueName = 'Anak Test Post Submit Reset ' . uniqid();
        $component = Livewire::test(QuestionnaireForm::class)
            ->set('step', 5)
            ->set('district_id', $district->id)
            ->set('village_id', $village->id)
            ->set('name', $uniqueName)
            ->set('gender', 'Perempuan')
            ->set('dob', '2011-08-20')
            ->set('profile', [
                'education_status' => 'Bersekolah',
                'education_type' => 'Formal',
                'formal_level' => 'SMP / MTs',
                'school_name' => 'SMPN 2 Blitar',
                'last_class' => 'Kelas 7',
            ])
            ->set('civil_rights', [
                'has_akta' => 'Ya',
                'id_card' => 'Punya KIA (Kartu Identitas Anak)',
                'benefit' => 'Memudahkan layanan publik',
                'knows_kia' => 'Ya',
                'has_kia' => 'Ya',
                'who_explained' => 'Orang Tua',
            ])
            ->set('child_participation', [
                'joined_org' => 'Tidak',
                'active_in_org' => 'Tidak',
                'opinion_opportunity' => 'Sering',
                'is_disabled' => 'Tidak',
                'info_needed' => ['Pendidikan / Beasiswa'],
                'info_source' => ['Guru'],
            ])
            ->set('family_environment', [
                'knows_child_rights' => 'Tahu',
                'feel_comfortable' => 'Ya',
                'violence_forms' => ['Verbal'],
                'parent_knowledge_needed' => ['Pola Asuh Positif'],
            ])
            ->set('early_marriage_prevention', [
                'knows_dispensation' => 'Tahu',
                'cause_marriage' => ['Faktor Ekonomi'],
                'effort_marriage' => ['Edukasi'],
                'knows_2p' => 'Tahu',
                'involved_in_2p' => 'Tidak',
            ])
            ->set('child_friendly_public_space', [
                'visited_rbra' => 'Pernah',
                'has_cfd' => 'Ya',
                'transport_to_school' => 'Jalan Kaki',
                'has_crossing_officer' => 'Ada',
                'has_safe_sidewalk' => 'Ada',
            ])
            ->set('health_and_welfare', [
                'access_easy' => 'Mudah',
                'main_issue' => 'Kesehatan Mental',
                'service_to_improve' => 'Puskesmas Ramah Anak',
                'clean_habit_reminded' => ['Ayah' => 'Sering', 'Ibu' => 'Selalu', 'Keluarga Lainnya' => 'Jarang', 'Lingkungan Sekitar' => 'Jarang'],
                'smokes' => 'Tidak',
                'study_support' => ['Ayah' => 'Sering', 'Ibu' => 'Selalu', 'Keluarga Lainnya' => 'Jarang', 'Lingkungan Sekitar' => 'Jarang'],
                'leisure_support' => ['Ayah' => 'Sering', 'Ibu' => 'Selalu', 'Keluarga Lainnya' => 'Jarang', 'Lingkungan Sekitar' => 'Jarang'],
                'support_types' => ['Belum pernah mendapat dukungan'],
                'worship_encouraged' => ['Ayah' => 'Selalu', 'Ibu' => 'Selalu', 'Lingkungan Sekitar' => 'Sering'],
                'opinion_encouraged' => ['Ayah' => 'Selalu', 'Ibu' => 'Selalu', 'Lingkungan Sekitar' => 'Sering'],
                'chores_encouraged' => ['Ayah' => 'Selalu', 'Ibu' => 'Selalu', 'Lingkungan Sekitar' => 'Sering'],
            ])
            ->set('education_and_culture', [
                'has_adequate_facilities' => 'Cukup',
                'comfortable_at_school' => 'Ya',
                'school_facility_to_improve' => 'Perpustakaan',
                'gadget_impact_explained' => ['Ayah' => 'Sering', 'Ibu' => 'Selalu', 'Lingkungan Sekitar' => 'Jarang'],
                'frequent_leisure_activity' => 'Membaca',
                'gadget_allowed' => 'Boleh',
                'gadget_main_usage' => 'Belajar',
                'game_genres' => ['Petualangan / Edukasi'],
                'gov_activity_desired' => 'Lomba Karya Tulis',
            ])
            ->set('special_protection', [
                'feel_safe' => 'Selalu',
                'unsafe_place' => 'Jalanan Sepi',
                'has_gadget_rules' => 'Ya',
                'gadget_accompanied' => ['Ayah' => 'Sering', 'Ibu' => 'Selalu', 'Lingkungan Sekitar' => 'Jarang'],
                'gadget_usage_duration' => '1 jam',
                'internet_experiences' => [
                    'Melihat iklan judi' => 'Tidak',
                    'Melihat tayangan atau iklan tidak sopan' => 'Tidak',
                    'Ditipu' => 'Tidak',
                    'Dibully' => 'Tidak',
                    'Dimintai uang/pulsa' => 'Tidak',
                    'Diancam' => 'Tidak',
                    'Diajak bertemu' => 'Tidak',
                    'Diperlihatkan atau dikirimi gambar/foto/ video tidak sopan' => 'Tidak',
                    'Diminta mengirim/ membuat foto/ video tidak sopan' => 'Tidak',
                ],
                'experienced_violence' => 'Tidak',
                'physical_violence' => [
                    'Dicubit' => '', 'Dijewer' => '', 'Dijambak (ditarik rambutnya)' => '', 'Dipukul' => '', 'Ditendang' => '',
                    'Diinjak' => '', 'Ditampar' => '', 'Didorong' => '', 'Dikurung' => '', 'Ditarik' => '',
                ],
                'violence_actors' => [],
                'psychological_violence' => [
                    'Dibandingkan dengan anak lain' => '', 'Dibully' => '', 'Dipelototin' => '', 'Dibentak' => '',
                    'Dimarahi' => '', 'Dihina' => '', 'Diusir' => '', 'Dipermalukan' => '',
                ],
                'psychological_actors' => [],
                'current_situation' => 'Pelajar aktif',
                'report_to' => 'Guru BK',
                'wishes' => 'Semoga semua anak di Blitar terlindungi dengan baik.',
            ])
            ->call('submit');

        $component->assertDispatched('form-submitted');
        $component->assertSet('isSubmitted', true);

        // 2. Pastikan session questionnaire_form_data kosong & questionnaire_step di-reset ke 1
        $this->assertNull(session('questionnaire_form_data'));
        $this->assertEquals(1, session('questionnaire_step'));

        // 3. Simulasikan responden membuka kembali formulir kuesioner dari beranda
        $newVisit = Livewire::test(QuestionnaireForm::class);
        $this->assertEquals(1, $newVisit->get('step'), 'Saat dibuka kembali, kuesioner wajib langsung berada di Halaman 1');
        $this->assertEmpty($newVisit->get('name'), 'Nama harus dalam keadaan kosong');
    }

    public function test_admin_can_login_with_username_only()
    {
        $this->artisan('db:seed', ['--class' => 'DatabaseSeeder']);

        // 1. Coba login dengan username supersijarik
        $response = $this->post(route('admin.login.post'), [
            'username' => 'supersijarik',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();

        // Logout
        $this->post(route('admin.logout'));
        $this->assertGuest();

        // 2. Coba login dengan username adminsijarik
        $response2 = $this->post(route('admin.login.post'), [
            'username' => 'adminsijarik',
            'password' => 'password',
        ]);

        $response2->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_duplicate_respondent_detection_realtime_and_next_step()
    {
        $district = District::first();
        $village = Village::where('district_id', $district->id)->first();

        $existingName = 'Budi Santoso';
        $existingDob = '2015-05-10';
        $hash = hash('sha256', strtolower(trim($existingName)) . '|' . $existingDob . '|' . $village->id);

        Respondent::create([
            'name' => $existingName,
            'dob' => $existingDob,
            'gender' => 'L',
            'district_id' => $district->id,
            'village_id' => $village->id,
            'education_status' => 'Bersekolah',
            'session_hash' => $hash,
        ]);

        // 1. Realtime duplicate check saat data identitas diinput
        $component = Livewire::test(QuestionnaireForm::class)
            ->set('name', 'Budi Santoso')
            ->set('district_id', $district->id)
            ->set('village_id', $village->id)
            ->set('dob', '2015-05-10');

        $component->assertDispatched('show-duplicate-error');
        $component->assertHasErrors(['name', 'village_id']);

        // 2. Blokir perpindahan langkah ke Halaman 2 jika duplikat
        $component->call('nextStep');
        $this->assertEquals(1, $component->get('step'));

        // 3. Mengubah nama menjadi unik langsung membersihkan error seketika
        $component->set('name', 'Budi Santoso Pratama');
        $component->assertHasNoErrors(['name', 'village_id']);
    }

    public function test_duplicate_respondent_detection_requires_exact_name_dob_district_and_village()
    {
        $district = District::first();
        $village1 = Village::where('district_id', $district->id)->first();
        $village2 = Village::where('district_id', $district->id)->where('id', '!=', $village1->id)->first();
        if (!$village2) {
            $village2 = Village::create([
                'district_id' => $district->id,
                'name' => 'Desa Uji Dua'
            ]);
        }

        // Responden terdaftar di Desa 1 dengan tanggal lahir 2016-06-05
        Respondent::create([
            'name' => 'Enno Penas',
            'dob' => '2016-06-05',
            'gender' => 'L',
            'district_id' => $district->id,
            'village_id' => $village1->id,
            'education_status' => 'Bersekolah',
            'session_hash' => hash('sha256', 'enno penas|2016-06-05|' . $village1->id),
        ]);

        // 1. Kasus: Nama, tgl lahir, dan kecamatan sama, TAPI DESA BERBEDA -> BUKAN DUPLIKAT
        $componentDiffVillage = Livewire::test(QuestionnaireForm::class)
            ->set('name', 'Enno Penas')
            ->set('district_id', $district->id)
            ->set('village_id', $village2->id)
            ->set('dob', '2016-06-05');

        $componentDiffVillage->assertNotDispatched('show-duplicate-error');
        $componentDiffVillage->assertHasNoErrors(['name', 'village_id']);

        // 2. Kasus: Nama, kecamatan, dan desa sama, TAPI TGL LAHIR BERBEDA -> BUKAN DUPLIKAT
        $componentDiffDob = Livewire::test(QuestionnaireForm::class)
            ->set('name', 'Enno Penas')
            ->set('district_id', $district->id)
            ->set('village_id', $village1->id)
            ->set('dob', '2016-09-05');

        $componentDiffDob->assertNotDispatched('show-duplicate-error');
        $componentDiffDob->assertHasNoErrors(['name', 'village_id']);

        // 3. Kasus: Nama, tanggal lahir, kecamatan, DAN desa BENAR-BENAR SAMA -> DUPLIKAT
        $componentExact = Livewire::test(QuestionnaireForm::class)
            ->set('name', 'Enno Penas')
            ->set('district_id', $district->id)
            ->set('village_id', $village1->id)
            ->set('dob', '2016-06-05');

        $componentExact->assertDispatched('show-duplicate-error');
        $componentExact->assertHasErrors(['name', 'village_id']);

        // Gagal lanjut ke langkah berikutnya
        $componentExact->call('nextStep');
        $this->assertEquals(1, $componentExact->get('step'));
    }

    public function test_delete_respondent_redirects_to_index_list()
    {
        $district = District::first();
        $village = Village::where('district_id', $district->id)->first();

        $admin = \App\Models\User::firstOrCreate(
            ['username' => 'testadmin'],
            ['name' => 'Test Admin', 'email' => 'admin@test.com', 'password' => bcrypt('password')]
        );
        $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Super Admin']);
        $admin->assignRole($role);

        $respondent = Respondent::create([
            'name' => 'Responden Untuk Dihapus',
            'gender' => 'Laki-laki',
            'dob' => '2015-01-01',
            'district_id' => $district->id,
            'village_id' => $village->id,
            'education_status' => 'Sedang Bersekolah',
        ]);

        $aspiration = Aspiration::create([
            'respondent_id' => $respondent->id,
            'special_protection' => ['wish' => 'Semoga aman'],
        ]);

        // Simulasikan penghapusan dari halaman detail (referrer: show page)
        $response = $this->actingAs($admin)
            ->from(route('admin.respondents.show', $respondent))
            ->delete(route('admin.respondents.destroy', $respondent));

        // Pastikan me-redirect ke list responden, bukan back ke detail yang menyebabkan 404
        $response->assertRedirect(route('admin.respondents.index'));
        $response->assertSessionHas('success', 'Data responden berhasil dihapus.');

        // Pastikan model benar-benar terhapus
        $this->assertDatabaseMissing('respondents', ['id' => $respondent->id]);
        $this->assertDatabaseMissing('aspirations', ['id' => $aspiration->id]);
    }

    public function test_delete_aspiration_redirects_to_index_list()
    {
        $district = District::first();
        $village = Village::where('district_id', $district->id)->first();

        $admin = \App\Models\User::firstOrCreate(
            ['username' => 'testadmin'],
            ['name' => 'Test Admin', 'email' => 'admin@test.com', 'password' => bcrypt('password')]
        );
        $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Super Admin']);
        $admin->assignRole($role);

        $respondent = Respondent::create([
            'name' => 'Responden Untuk Dihapus Aspirasinya',
            'gender' => 'Perempuan',
            'dob' => '2016-02-02',
            'district_id' => $district->id,
            'village_id' => $village->id,
            'education_status' => 'Sedang Bersekolah',
        ]);

        $aspiration = Aspiration::create([
            'respondent_id' => $respondent->id,
            'special_protection' => ['wish' => 'Semoga maju'],
        ]);

        // Simulasikan penghapusan dari halaman detail aspirasi (referrer: aspirations.show)
        $response = $this->actingAs($admin)
            ->from(route('admin.aspirations.show', $aspiration))
            ->delete(route('admin.aspirations.destroy', $aspiration));

        // Pastikan me-redirect ke list aspirasi, bukan back ke detail yang menyebabkan 404
        $response->assertRedirect(route('admin.aspirations.index'));
        $response->assertSessionHas('success', 'Data aspirasi berhasil dihapus.');

        // Pastikan aspirasi terhapus
        $this->assertDatabaseMissing('aspirations', ['id' => $aspiration->id]);
    }

    public function test_respondents_and_aspirations_pagination_and_complex_date_filters()
    {
        $district = District::first();
        $village = Village::where('district_id', $district->id)->first();

        $admin = \App\Models\User::firstOrCreate(
            ['username' => 'testadmin'],
            ['name' => 'Test Admin', 'email' => 'admin@test.com', 'password' => bcrypt('password')]
        );

        // Buat data responden dengan berbagai tanggal dan umur
        $r1 = Respondent::create([
            'name' => 'Anak Tahun Lalu',
            'gender' => 'Laki-laki',
            'dob' => '2015-05-10', // Umur ~11 tahun (6-12)
            'district_id' => $district->id,
            'village_id' => $village->id,
            'education_status' => 'Bersekolah',
            'created_at' => now()->subYear(),
        ]);

        $r2 = Respondent::create([
            'name' => 'Anak Hari Ini',
            'gender' => 'Perempuan',
            'dob' => '2022-01-01', // Umur ~4 tahun (<6)
            'district_id' => $district->id,
            'village_id' => $village->id,
            'education_status' => 'Belum pernah bersekolah',
            'created_at' => now(),
        ]);

        Aspiration::create([
            'respondent_id' => $r1->id,
            'civil_rights' => ['has_akta' => 'Ya'],
            'created_at' => now()->subYear(),
        ]);

        Aspiration::create([
            'respondent_id' => $r2->id,
            'civil_rights' => ['has_akta' => 'Tidak'],
            'created_at' => now(),
        ]);

        // 1. Uji halaman responden index memuat filter dan kontrol paginasi
        $resp = $this->actingAs($admin)->get(route('admin.respondents.index'));
        $resp->assertOk();
        $resp->assertSeeText('Filter Tanggal & Waktu', false);
        $resp->assertSeeText('Data Per Halaman');
        $resp->assertSeeText('Anak Hari Ini');
        $resp->assertSeeText('Anak Tahun Lalu');

        // 2. Uji filter pagination per_page = 10
        $respPag = $this->actingAs($admin)->get(route('admin.respondents.index', ['per_page' => 10]));
        $respPag->assertOk();
        $this->assertEquals(10, $respPag->viewData('respondents')->perPage());

        // 3. Uji filter tahun kuesioner sekarang
        $respYear = $this->actingAs($admin)->get(route('admin.respondents.index', ['year' => now()->year]));
        $respYear->assertOk();
        $respYear->assertSeeText('Anak Hari Ini');
        $respYear->assertDontSeeText('Anak Tahun Lalu');

        // 4. Uji filter period = today
        $respToday = $this->actingAs($admin)->get(route('admin.respondents.index', ['period' => 'today']));
        $respToday->assertOk();
        $respToday->assertSeeText('Anak Hari Ini');
        $respToday->assertDontSeeText('Anak Tahun Lalu');

        // 5. Uji filter kelompok usia under_6
        $respAge = $this->actingAs($admin)->get(route('admin.respondents.index', ['age_group' => 'under_6']));
        $respAge->assertOk();
        $respAge->assertSeeText('Anak Hari Ini');
        $respAge->assertDontSeeText('Anak Tahun Lalu');

        // 6. Uji halaman aspirasi index memuat filter dan kontrol paginasi
        $aspResp = $this->actingAs($admin)->get(route('admin.aspirations.index'));
        $aspResp->assertOk();
        $aspResp->assertSeeText('Filter Tanggal & Waktu', false);
        $aspResp->assertSeeText('Data Per Halaman');

        // 7. Uji filter tahun aspirasi
        $aspYear = $this->actingAs($admin)->get(route('admin.aspirations.index', ['year' => now()->year]));
        $aspYear->assertOk();
        $aspYear->assertSeeText('Anak Hari Ini');
        $aspYear->assertDontSeeText('Anak Tahun Lalu');
    }

    public function test_date_of_birth_validation_and_boundary_checks()
    {
        $district = District::first();
        $village = Village::where('district_id', $district->id)->first();

        // 1. Tahun masa depan / luar batas (misal: 2026 jika sekarang usia < 10)
        $test = Livewire::test(QuestionnaireForm::class)
            ->set('name', 'Anak Tes DOB')
            ->set('gender', 'L')
            ->set('district_id', $district->id)
            ->set('village_id', $village->id)
            ->set('profile.education_status', 'Belum pernah bersekolah')
            ->set('profile.reason_never_school', 'Belum cukup umur')
            ->set('dob', '2026-09-30');

        $test->assertHasErrors(['dob']);

        // 2. Tahun valid (misal: 2014 / usia 12 tahun)
        $test->set('dob', '2014-05-15');
        $test->assertHasNoErrors(['dob']);
        $this->assertTrue($test->instance()->validateStep());

        // 3. Tahun terlalu tua (misal: 2000 / usia 26 tahun)
        $test->set('dob', '2000-01-01');
        $test->assertHasErrors(['dob']);
    }

    public function test_year_boundaries_adapt_automatically_in_future_years()
    {
        $district = District::first();
        $village = Village::where('district_id', $district->id)->first();

        // Simulasikan website berjalan di tahun 2027
        \Carbon\Carbon::setTestNow('2027-06-15');

        try {
            $test = Livewire::test(QuestionnaireForm::class)
                ->set('name', 'Anak Masa Depan')
                ->set('gender', 'P')
                ->set('district_id', $district->id)
                ->set('village_id', $village->id)
                ->set('profile.education_status', 'Belum pernah bersekolah')
                ->set('profile.reason_never_school', 'Belum cukup umur');

            // Di tahun 2027:
            // Kelahiran 2017 -> Usia 10 tahun (VALID)
            $test->set('dob', '2017-03-20');
            $test->assertHasNoErrors(['dob']);
            $this->assertTrue($test->instance()->validateStep());

            // Kelahiran 2007 -> Di tahun 2027 sudah 20 tahun (INVALID / > 18 tahun)
            $test->set('dob', '2007-01-01');
            $test->assertHasErrors(['dob']);

            // Di tahun 2027, dropdown HTML otomatis memuat tahun 2017 dan batas minimal 2008
            $test->assertSee('value="2017"', false);
            $test->assertDontSee('value="2006"', false);
        } finally {
            \Carbon\Carbon::setTestNow();
        }
    }
}


