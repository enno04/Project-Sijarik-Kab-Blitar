<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Respondent;
use App\Models\District;
use App\Models\Village;
use App\Models\Aspiration;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class QuestionnaireForm extends Component
{
        public $step = 1;
    public $maxSteps = 5;
    public $isSubmitted = false;
    public $maxStepReached = 1;
    public $allFormsReset = false;

    // Data Diri
        public $name;
        public $dob;
        public $gender;
        public $district_id;
        public $village_id;

    // Arrays untuk menyimpan jawaban per kategori
    public $profile = [];
    public $civil_rights = [];
    public $child_participation = [];
    public $family_environment = [];
    public $early_marriage_prevention = [];
    public $child_friendly_public_space = [];
    public $health_and_welfare = [
        'support_types' => [],
    ];
    public $education_and_culture = [
        'game_genres' => [],
    ];
    public $special_protection = [
        'internet_experiences' => [],
        'physical_violence' => [],
        'violence_actors' => [],
        'psychological_violence' => [],
        'psychological_actors' => [],
    ];

    public function hydrate()
    {
        // Pastikan properti bertipe array tidak pernah rusak menjadi boolean atau string akibat deserialisasi Livewire
        if (!isset($this->health_and_welfare['support_types']) || !is_array($this->health_and_welfare['support_types'])) {
            $raw = $this->health_and_welfare['support_types'] ?? null;
            $this->health_and_welfare['support_types'] = (is_string($raw) && !empty($raw) && $raw !== '1' && $raw !== 'true') ? [$raw] : [];
        }
        if (!isset($this->education_and_culture['game_genres']) || !is_array($this->education_and_culture['game_genres'])) {
            $raw = $this->education_and_culture['game_genres'] ?? null;
            $this->education_and_culture['game_genres'] = (is_string($raw) && !empty($raw) && $raw !== '1' && $raw !== 'true') ? [$raw] : [];
        }
        foreach (['violence_actors', 'psychological_actors'] as $k) {
            if (!isset($this->special_protection[$k]) || !is_array($this->special_protection[$k])) {
                $this->special_protection[$k] = [];
            }
        }
        foreach (['internet_experiences', 'physical_violence', 'psychological_violence'] as $k) {
            if (!isset($this->special_protection[$k]) || !is_array($this->special_protection[$k])) {
                $this->special_protection[$k] = [];
            }
        }
    }

    public function mount()
    {
        $hasSavedData = session()->has('questionnaire_form_data') && !empty(session('questionnaire_form_data'));
        if (!$hasSavedData) {
            $this->step = 1;
            session(['questionnaire_step' => 1]);
        } else {
            $this->step = (int) session('questionnaire_step', 1);
            if ($this->step < 1 || $this->step > $this->maxSteps) {
                $this->step = 1;
            }
        }

        if (!empty($this->dob)) {
            $minDob = now()->subYears(19)->startOfYear()->format('Y-m-d');
            $maxDob = now()->subYears(10)->endOfYear()->format('Y-m-d');
            if ($this->dob < $minDob || $this->dob > $maxDob) {
                $this->dob = null;
            }
        }

        $this->profile = array_merge([
            'education_status' => '',
            'education_type' => '',
            'formal_level' => '',
            'school_name' => '',
            'equality_program' => '',
            'reason_never_school' => '',
            'last_level' => '',
            'last_class' => '',
            'reason_dropout' => '',
        ], $this->profile ?? []);

        $this->civil_rights = array_merge([
            'has_akta' => '',
            'id_card' => '',
            'reason_no_id' => '',
            'importance_level' => '',
            'benefit' => '',
            'got_explanation' => '',
            'who_explained' => '',
        ], $this->civil_rights ?? []);

        $this->child_participation = array_merge([
            'knows_forum_anak' => '',
            'active_in_org' => '',
            'where_involved' => '',
            'org_field' => '',
            'org_name' => '',
            'opinion_opportunity' => '',
            'desired_media' => '',
            'priority_improvement' => '',
            'is_disabled' => '',
            'public_access_good' => '',
            'facility_to_improve' => '',
            'info_facility_used' => '',
            'facility_condition' => '',
            'info_needed' => '',
            'info_source' => '',
        ], $this->child_participation ?? []);

        $this->family_environment = array_merge([
            'lives_with' => '',
            'feel_comfortable' => '',
            'confide_to' => '',
            'parent_knowledge_needed' => '',
        ], $this->family_environment ?? []);

        $this->early_marriage_prevention = array_merge([
            'ideal_marriage_age' => '',
            'cause_child_marriage' => '',
            'knows_2p' => '',
            'involved_in_2p' => '',
            'activity_2p' => '',
        ], $this->early_marriage_prevention ?? []);

        $this->child_friendly_public_space = array_merge([
            'is_play_space_friendly' => '',
            'play_space_condition' => '',
            'play_space_input' => '',
            'transport_to_school' => '',
            'has_crossing_officer' => '',
            'has_safe_sidewalk' => '',
        ], $this->child_friendly_public_space ?? []);

        $default4Subjects = [
            'Ayah' => '',
            'Ibu' => '',
            'Keluarga Lainnya' => '',
            'Lingkungan Sekitar' => '',
        ];

        $default3Subjects = [
            'Ayah' => '',
            'Ibu' => '',
            'Lingkungan Sekitar' => '',
        ];

        $ensureMatrix = function($raw, $default) {
            return is_array($raw) ? array_merge($default, $raw) : $default;
        };

        $cleanHabit = $ensureMatrix($this->health_and_welfare['clean_habit_reminded'] ?? null, $default4Subjects);
        $studySupport = $ensureMatrix($this->health_and_welfare['study_support'] ?? null, $default4Subjects);
        $leisureSupport = $ensureMatrix($this->health_and_welfare['leisure_support'] ?? null, $default4Subjects);
        $worshipEncouraged = $ensureMatrix($this->health_and_welfare['worship_encouraged'] ?? null, $default3Subjects);
        $opinionEncouraged = $ensureMatrix($this->health_and_welfare['opinion_encouraged'] ?? null, $default3Subjects);
        $choresEncouraged = $ensureMatrix($this->health_and_welfare['chores_encouraged'] ?? null, $default3Subjects);
        $gadgetImpact = $ensureMatrix($this->education_and_culture['gadget_impact_explained'] ?? null, $default3Subjects);
        $gadgetAccompanied = $ensureMatrix($this->special_protection['gadget_accompanied'] ?? null, $default3Subjects);

        $this->health_and_welfare = array_merge([
            'access_easy' => '',
            'main_issue' => '',
            'service_to_improve' => '',
            'clean_habit_reminded' => $cleanHabit,
            'smokes' => '',
            'study_support' => $studySupport,
            'leisure_support' => $leisureSupport,
            'support_types' => [],
            'worship_encouraged' => $worshipEncouraged,
            'opinion_encouraged' => $opinionEncouraged,
            'chores_encouraged' => $choresEncouraged,
        ], $this->health_and_welfare ?? []);
        $this->health_and_welfare['clean_habit_reminded'] = $cleanHabit;
        $this->health_and_welfare['study_support'] = $studySupport;
        $this->health_and_welfare['leisure_support'] = $leisureSupport;
        $this->health_and_welfare['worship_encouraged'] = $worshipEncouraged;
        $this->health_and_welfare['opinion_encouraged'] = $opinionEncouraged;
        $this->health_and_welfare['chores_encouraged'] = $choresEncouraged;

        $this->education_and_culture = array_merge([
            'comfortable_at_school' => '',
            'school_facility_to_improve' => '',
            'gadget_allowed' => '',
            'gadget_ownership' => '',
            'gadget_impact_explained' => $gadgetImpact,
            'frequent_leisure_activity' => '',
            'gadget_main_usage' => '',
            'game_genres' => [],
            'gov_activity_desired' => '',
        ], $this->education_and_culture ?? []);
        $defaultInternetExp = [
            'Melihat iklan judi' => '',
            'Melihat tayangan atau iklan tidak sopan' => '',
            'Ditipu' => '',
            'Dibully' => '',
            'Dimintai uang/pulsa' => '',
            'Diancam' => '',
            'Diajak bertemu' => '',
            'Diperlihatkan atau dikirimi gambar/foto/ video tidak sopan' => '',
            'Diminta mengirim/ membuat foto/ video tidak sopan' => '',
        ];

        $defaultPhysicalViolence = [
            'Dicubit' => '',
            'Dijewer' => '',
            'Dijambak (ditarik rambutnya)' => '',
            'Dipukul' => '',
            'Ditendang' => '',
            'Diinjak' => '',
            'Ditampar' => '',
            'Didorong' => '',
            'Dikurung' => '',
            'Ditarik' => '',
        ];

        $defaultPsychologicalViolence = [
            'Dibandingkan dengan anak lain' => '',
            'Dibully' => '',
            'Dipelototin' => '',
            'Dibentak' => '',
            'Dimarahi' => '',
            'Dihina' => '',
            'Diusir' => '',
            'Dipermalukan' => '',
        ];

        $this->education_and_culture['gadget_impact_explained'] = $gadgetImpact;

        $this->special_protection = array_merge([
            'feel_safe' => '',
            'unsafe_place' => '',
            'has_gadget_rules' => '',
            'gadget_usage_duration' => '',
            'gadget_accompanied' => $gadgetAccompanied,
            'internet_experiences' => $defaultInternetExp,
            'experienced_violence' => '',
            'physical_violence' => $defaultPhysicalViolence,
            'violence_actors' => [],
            'psychological_violence' => $defaultPsychologicalViolence,
            'psychological_actors' => [],
            'current_situation' => '',
            'current_situation_custom' => '',
            'report_to' => '',
            'wishes' => '',
        ], $this->special_protection ?? []);
        $this->special_protection['gadget_accompanied'] = $gadgetAccompanied;
        $this->special_protection['internet_experiences'] = $ensureMatrix($this->special_protection['internet_experiences'] ?? null, $defaultInternetExp);
        $this->special_protection['physical_violence'] = $ensureMatrix($this->special_protection['physical_violence'] ?? null, $defaultPhysicalViolence);
        $this->special_protection['psychological_violence'] = $ensureMatrix($this->special_protection['psychological_violence'] ?? null, $defaultPsychologicalViolence);

        // Restore data isian yang tersimpan di sesi perangkat
        $savedData = session('questionnaire_form_data', []);
        if (!empty($savedData)) {
            $this->name = $savedData['name'] ?? $this->name;
            $this->dob = $savedData['dob'] ?? $this->dob;
            $this->gender = $savedData['gender'] ?? $this->gender;
            $this->district_id = $savedData['district_id'] ?? $this->district_id;
            if (!empty($this->district_id)) {
                $this->villages = \App\Models\Village::where('district_id', $this->district_id)->orderBy('name')->get();
            }
            $this->village_id = $savedData['village_id'] ?? $this->village_id;

            foreach (['profile', 'civil_rights', 'child_participation', 'family_environment', 'early_marriage_prevention', 'child_friendly_public_space', 'health_and_welfare', 'education_and_culture', 'special_protection'] as $key) {
                if (!empty($savedData[$key]) && is_array($savedData[$key])) {
                    $this->{$key} = array_merge($this->{$key}, $savedData[$key]);
                }
            }

            // Normalisasi seluruh matriks agar selalu bertipe array
            $this->health_and_welfare['clean_habit_reminded'] = $ensureMatrix($this->health_and_welfare['clean_habit_reminded'] ?? null, $default4Subjects);
            $this->health_and_welfare['study_support'] = $ensureMatrix($this->health_and_welfare['study_support'] ?? null, $default4Subjects);
            $this->health_and_welfare['leisure_support'] = $ensureMatrix($this->health_and_welfare['leisure_support'] ?? null, $default4Subjects);
            $this->health_and_welfare['worship_encouraged'] = $ensureMatrix($this->health_and_welfare['worship_encouraged'] ?? null, $default3Subjects);
            $this->health_and_welfare['opinion_encouraged'] = $ensureMatrix($this->health_and_welfare['opinion_encouraged'] ?? null, $default3Subjects);
            $this->health_and_welfare['chores_encouraged'] = $ensureMatrix($this->health_and_welfare['chores_encouraged'] ?? null, $default3Subjects);
            $this->education_and_culture['gadget_impact_explained'] = $ensureMatrix($this->education_and_culture['gadget_impact_explained'] ?? null, $default3Subjects);
            $this->special_protection['gadget_accompanied'] = $ensureMatrix($this->special_protection['gadget_accompanied'] ?? null, $default3Subjects);

            // Normalisasi matriks perlindungan khusus (hanya jika data lama benar-benar berupa daftar string yang tidak kosong)
            if (isset($this->special_protection['internet_experiences']) && is_array($this->special_protection['internet_experiences']) && !empty($this->special_protection['internet_experiences']) && array_is_list($this->special_protection['internet_experiences'])) {
                $rawNet = $this->special_protection['internet_experiences'];
                $migratedNet = $defaultInternetExp;
                foreach ($defaultInternetExp as $item => $v) {
                    $migratedNet[$item] = in_array($item, $rawNet) ? 'Ya' : '';
                }
                $this->special_protection['internet_experiences'] = $migratedNet;
            } else {
                $this->special_protection['internet_experiences'] = $ensureMatrix($this->special_protection['internet_experiences'] ?? null, $defaultInternetExp);
            }

            if (isset($this->special_protection['physical_violence']) && is_array($this->special_protection['physical_violence']) && !empty($this->special_protection['physical_violence']) && array_is_list($this->special_protection['physical_violence'])) {
                $rawPhy = $this->special_protection['physical_violence'];
                $migratedPhy = $defaultPhysicalViolence;
                foreach ($defaultPhysicalViolence as $item => $v) {
                    $migratedPhy[$item] = in_array($item, $rawPhy) ? 'Ya' : '';
                }
                $this->special_protection['physical_violence'] = $migratedPhy;
            } else {
                $this->special_protection['physical_violence'] = $ensureMatrix($this->special_protection['physical_violence'] ?? null, $defaultPhysicalViolence);
            }

            if (isset($this->special_protection['psychological_violence']) && is_array($this->special_protection['psychological_violence']) && !empty($this->special_protection['psychological_violence']) && array_is_list($this->special_protection['psychological_violence'])) {
                $rawPsy = $this->special_protection['psychological_violence'];
                $migratedPsy = $defaultPsychologicalViolence;
                foreach ($defaultPsychologicalViolence as $item => $v) {
                    $migratedPsy[$item] = in_array($item, $rawPsy) ? 'Ya' : '';
                }
                $this->special_protection['psychological_violence'] = $migratedPsy;
            } else {
                $this->special_protection['psychological_violence'] = $ensureMatrix($this->special_protection['psychological_violence'] ?? null, $defaultPsychologicalViolence);
            }

            if (!isset($this->special_protection['violence_actors']) || !is_array($this->special_protection['violence_actors'])) {
                $rawVA = $this->special_protection['violence_actors'] ?? null;
                $this->special_protection['violence_actors'] = (is_string($rawVA) && !empty($rawVA) && $rawVA !== '1' && $rawVA !== 'true') ? [$rawVA] : [];
            }
            if (!isset($this->special_protection['psychological_actors']) || !is_array($this->special_protection['psychological_actors'])) {
                $rawPA = $this->special_protection['psychological_actors'] ?? null;
                $this->special_protection['psychological_actors'] = (is_string($rawPA) && !empty($rawPA) && $rawPA !== '1' && $rawPA !== 'true') ? [$rawPA] : [];
            }
            if (!isset($this->special_protection['current_situation_custom'])) {
                $this->special_protection['current_situation_custom'] = '';
            }

            // Normalisasi checkbox array agar tidak rusak menjadi boolean atau string
            if (!isset($this->health_and_welfare['support_types']) || !is_array($this->health_and_welfare['support_types'])) {
                $rawSupport = $this->health_and_welfare['support_types'] ?? null;
                $this->health_and_welfare['support_types'] = (is_string($rawSupport) && !empty($rawSupport) && $rawSupport !== '1' && $rawSupport !== 'true') ? [$rawSupport] : [];
            }
            if (!isset($this->education_and_culture['game_genres']) || !is_array($this->education_and_culture['game_genres'])) {
                $rawG = $this->education_and_culture['game_genres'] ?? null;
                $this->education_and_culture['game_genres'] = (is_string($rawG) && !empty($rawG) && $rawG !== '1' && $rawG !== 'true') ? [$rawG] : [];
            }
        }
    }

    public function toggleSupportType($type)
    {
        if (!isset($this->health_and_welfare['support_types']) || !is_array($this->health_and_welfare['support_types'])) {
            $this->health_and_welfare['support_types'] = [];
        }

        $current = array_values(array_filter((array) $this->health_and_welfare['support_types'], fn($i) => is_string($i) && !empty($i)));

        if ($type === 'Belum pernah mendapat dukungan') {
            if (in_array($type, $current)) {
                $current = [];
            } else {
                $current = ['Belum pernah mendapat dukungan'];
            }
        } else {
            // Hapus 'Belum pernah mendapat dukungan' jika sebelumnya terpilih
            $current = array_values(array_filter($current, fn($i) => $i !== 'Belum pernah mendapat dukungan'));

            if (in_array($type, $current)) {
                // Jika sudah dipilih -> batalkan pilihan (uncheck)
                $current = array_values(array_filter($current, fn($i) => $i !== $type));
            } else {
                // Jika belum dipilih -> tambahkan
                if (count($current) >= 3) {
                    // Geser pilihan tertua agar tetap pas maksimal 3 pilihan
                    array_shift($current);
                }
                $current[] = $type;
            }
        }

        $this->health_and_welfare['support_types'] = array_values($current);
        $this->resetValidation('health_and_welfare.support_types');
        $this->cleanFilledErrors();
        $this->saveFormDataToSession();
    }

    public function updatedHealthAndWelfareSupportTypes($value)
    {
        if (!is_array($value)) {
            $current = is_array($this->health_and_welfare['support_types'] ?? null) ? $this->health_and_welfare['support_types'] : [];
            if (is_string($value) && !empty($value) && $value !== '1' && $value !== 'true') {
                if (!in_array($value, $current)) {
                    $current[] = $value;
                }
                $value = $current;
            } else {
                $value = $current;
            }
        }

        $value = array_values(array_filter((array) $value, fn($i) => is_string($i) && !empty($i)));

        // Saling mengecualikan antara 'Belum pernah mendapat dukungan' dengan opsi lainnya
        $lastItem = end($value);
        if ($lastItem === 'Belum pernah mendapat dukungan') {
            $value = ['Belum pernah mendapat dukungan'];
        } elseif (in_array('Belum pernah mendapat dukungan', $value) && count($value) > 1) {
            $value = array_values(array_filter($value, fn($item) => $item !== 'Belum pernah mendapat dukungan'));
        }

        // Maksimal 3 pilihan sesuai ketentuan di kuesioner
        if (count($value) > 3) {
            $value = array_slice($value, -3);
        }

        $this->health_and_welfare['support_types'] = array_values($value);
        $this->resetValidation('health_and_welfare.support_types');
        $this->cleanFilledErrors();
        $this->saveFormDataToSession();
    }

    public function updatedSpecialProtectionExperiencedViolence($value)
    {
        if ($value === 'Tidak') {
            $defaultPhy = [
                'Dicubit' => '', 'Dijewer' => '', 'Dijambak (ditarik rambutnya)' => '', 'Dipukul' => '',
                'Ditendang' => '', 'Diinjak' => '', 'Ditampar' => '', 'Didorong' => '', 'Dikurung' => '', 'Ditarik' => ''
            ];
            $defaultPsy = [
                'Dibandingkan dengan anak lain' => '', 'Dibully' => '', 'Dipelototin' => '', 'Dibentak' => '',
                'Dimarahi' => '', 'Dihina' => '', 'Diusir' => '', 'Dipermalukan' => ''
            ];
            $this->special_protection['physical_violence'] = $defaultPhy;
            $this->special_protection['violence_actors'] = [];
            $this->special_protection['psychological_violence'] = $defaultPsy;
            $this->special_protection['psychological_actors'] = [];
        }
        $this->resetValidation('special_protection.experienced_violence');
        $this->cleanFilledErrors();
        $this->saveFormDataToSession();
    }

    public function updatedSpecialProtectionCurrentSituation($value)
    {
        if ($value !== 'Kondisi di atas tidak menggambarkan kondisi saya') {
            $this->special_protection['current_situation_custom'] = '';
            $this->resetValidation('special_protection.current_situation_custom');
        }
        $this->resetValidation('special_protection.current_situation');
        $this->cleanFilledErrors();
        $this->saveFormDataToSession();
    }

    public function setAllInternetExperiencesToNo()
    {
        $netItems = [
            'Melihat iklan judi',
            'Melihat tayangan atau iklan tidak sopan',
            'Ditipu',
            'Dibully',
            'Dimintai uang/pulsa',
            'Diancam',
            'Diajak bertemu',
            'Diperlihatkan atau dikirimi gambar/foto/ video tidak sopan',
            'Diminta mengirim/ membuat foto/ video tidak sopan'
        ];
        foreach ($netItems as $k) {
            $this->special_protection['internet_experiences'][$k] = 'Tidak';
        }
        $this->resetValidation('special_protection.internet_experiences');
        $this->cleanFilledErrors();
        $this->saveFormDataToSession();
    }

    public function hasPhysicalViolenceYes(): bool
    {
        $pv = $this->special_protection['physical_violence'] ?? [];
        if (!is_array($pv)) return false;
        foreach ($pv as $val) {
            if ($val === 'Ya') return true;
        }
        return false;
    }

    public function hasPsychologicalViolenceYes(): bool
    {
        $psv = $this->special_protection['psychological_violence'] ?? [];
        if (!is_array($psv)) return false;
        foreach ($psv as $val) {
            if ($val === 'Ya') return true;
        }
        return false;
    }

    public function updatedStep($value)
    {
        session(['questionnaire_step' => (int) $value]);
    }

    public function updated($propertyName, $value = null)
    {
        // Bersihkan error secara menyeluruh untuk setiap field yang sudah memiliki isian
        $this->resetValidation($propertyName);
        $matrixProps = [
            'health_and_welfare.clean_habit_reminded',
            'health_and_welfare.study_support',
            'health_and_welfare.leisure_support',
            'health_and_welfare.worship_encouraged',
            'health_and_welfare.opinion_encouraged',
            'health_and_welfare.chores_encouraged',
            'education_and_culture.gadget_impact_explained',
            'special_protection.gadget_accompanied',
            'special_protection.internet_experiences',
            'special_protection.physical_violence',
            'special_protection.psychological_violence',
        ];
        foreach ($matrixProps as $mp) {
            if (str_starts_with($propertyName, $mp)) {
                $this->resetValidation($mp);
            }
        }

        // Reset pelaku kekerasan fisik jika tidak ada satupun opsi fisik yang bernilai "Ya"
        if (str_starts_with($propertyName, 'special_protection.physical_violence')) {
            if (!$this->hasPhysicalViolenceYes()) {
                $this->special_protection['violence_actors'] = [];
            }
        }

        // Reset pelaku kekerasan psikis jika tidak ada satupun opsi psikis yang bernilai "Ya"
        if (str_starts_with($propertyName, 'special_protection.psychological_violence')) {
            if (!$this->hasPsychologicalViolenceYes()) {
                $this->special_protection['psychological_actors'] = [];
            }
        }

        $this->cleanFilledErrors();
        $this->saveFormDataToSession();


        // Sanitasi nama secara realtime (hanya huruf dan spasi)
        if ($propertyName === 'name') {
            $cleaned = preg_replace('/[^a-zA-Z\s]/', '', $value ?? '');
            if ($cleaned !== $value) {
                $this->name = $cleaned;
            }
        }

        // Pengecekan realtime duplikasi data anak seketika saat nama, tanggal lahir, jenis kelamin, atau wilayah diubah
        if (in_array($propertyName, ['name', 'dob', 'gender', 'district_id', 'village_id'])) {
            $this->validateDuplicateRealtime();
        }
    }

    public function updatedGender($value)
    {
        $this->saveFormDataToSession();
        $this->validateDuplicateRealtime();
    }

    public function updatedProfileEducationStatus($value)
    {
        // Hanya reset pilihan yang TIDAK RELEVAN dengan status yang dipilih
        if ($value === 'Bersekolah') {
            $this->profile['reason_never_school'] = '';
            $this->profile['last_level'] = '';
            $this->profile['last_class'] = '';
            $this->profile['reason_dropout'] = '';
        } elseif ($value === 'Belum pernah bersekolah') {
            $this->profile['education_type'] = '';
            $this->profile['formal_level'] = '';
            $this->profile['school_name'] = '';
            $this->profile['equality_program'] = '';
            $this->profile['last_level'] = '';
            $this->profile['last_class'] = '';
            $this->profile['reason_dropout'] = '';
        } elseif ($value === 'Putus sekolah') {
            $this->profile['education_type'] = '';
            $this->profile['formal_level'] = '';
            $this->profile['school_name'] = '';
            $this->profile['equality_program'] = '';
            $this->profile['reason_never_school'] = '';
        }
        $this->cleanFilledErrors();
        $this->saveFormDataToSession();
    }

    public function updatedProfileEducationType($value)
    {
        if ($value === 'Formal') {
            $this->profile['equality_program'] = '';
        } elseif ($value === 'Pendidikan Kesetaraan') {
            $this->profile['formal_level'] = '';
            $this->profile['school_name'] = '';
        }
        $this->cleanFilledErrors();
        $this->saveFormDataToSession();
    }

    public function updatedProfileLastLevel($value)
    {
        $kelasMap = [
            'SD/MI' => ['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5', 'Kelas 6'],
            'SMP/MTs' => ['Kelas 7', 'Kelas 8', 'Kelas 9'],
            'SMA/SMK/MA' => ['Kelas 10', 'Kelas 11', 'Kelas 12'],
            'Paket A' => ['Kelas 5', 'Kelas 6'],
            'Paket B' => ['Kelas 7', 'Kelas 8', 'Kelas 9'],
            'Paket C' => ['Kelas 10', 'Kelas 11', 'Kelas 12'],
            'PAUD/ TK' => ['PAUD/ TK'],
        ];
        $valid = $kelasMap[$value] ?? [];
        if (!in_array($this->profile['last_class'] ?? '', $valid)) {
            $this->profile['last_class'] = '';
        }
        $this->cleanFilledErrors();
        $this->saveFormDataToSession();
    }

    public function updatedChildParticipationActiveInOrg($value)
    {
        if ($value !== 'Ya') {
            $this->child_participation['where_involved'] = '';
            $this->child_participation['org_field'] = '';
            $this->child_participation['org_name'] = '';
            $this->resetValidation([
                'child_participation.where_involved',
                'child_participation.org_field',
                'child_participation.org_name'
            ]);
        }
        $this->cleanFilledErrors();
        $this->saveFormDataToSession();
    }

    public function updatedChildParticipationIsDisabled($value)
    {
        if ($value !== 'Ya') {
            $this->child_participation['public_access_good'] = '';
            $this->child_participation['facility_to_improve'] = '';
            $this->resetValidation([
                'child_participation.public_access_good',
                'child_participation.facility_to_improve'
            ]);
        }
        $this->cleanFilledErrors();
        $this->saveFormDataToSession();
    }

    public function updatedChildParticipationPublicAccessGood($value)
    {
        if ($value !== 'Tidak') {
            $this->child_participation['facility_to_improve'] = '';
            $this->resetValidation(['child_participation.facility_to_improve']);
        }
        $this->cleanFilledErrors();
        $this->saveFormDataToSession();
    }

    public function updatedChildParticipationInfoFacilityUsed($value)
    {
        if ($value === 'Tidak ada satupun') {
            $this->child_participation['facility_condition'] = '';
            $this->resetValidation(['child_participation.facility_condition']);
        }
        $this->cleanFilledErrors();
        $this->saveFormDataToSession();
    }

    public function getAgeProperty()
    {
        if (!$this->dob) return 0;
        return Carbon::parse($this->dob)->age;
    }

    public function stepHasErrors($s = null)
    {
        $s = $s ?? $this->step;
        $errors = $this->getErrorBag();
        if ($errors->isEmpty()) {
            return false;
        }

        $stepFieldPrefixes = [
            1 => ['name', 'dob', 'gender', 'district_id', 'village_id', 'profile'],
            2 => ['civil_rights', 'child_participation'],
            3 => ['family_environment', 'early_marriage_prevention', 'child_friendly_public_space'],
            4 => ['health_and_welfare'],
            5 => ['education_and_culture', 'special_protection'],
        ];

        $prefixes = $stepFieldPrefixes[$s] ?? [];
        foreach ($errors->keys() as $key) {
            foreach ($prefixes as $prefix) {
                if ($key === $prefix || str_starts_with($key, $prefix . '.')) {
                    return true;
                }
            }
        }

        return false;
    }

    public function nextStep()
    {
        if ($this->validateStep()) {
            if ($this->step < $this->maxSteps) {
                $this->resetValidation(); // Bersihkan pesan error saat berhasil berpindah halaman
                $this->step++;
                session(['questionnaire_step' => $this->step]);
                if ($this->step > $this->maxStepReached) {
                    $this->maxStepReached = $this->step;
                }
                $this->saveFormDataToSession();
                $this->dispatch('step-changed');
            }
        }
    }

    public function prevStep()
    {
        $this->resetValidation(); // Bersihkan pesan error saat kembali ke halaman sebelumnya
        // Jika seluruh form dikosongkan (reset all), tombol kembali akan melompat jauh langsung ke Halaman 1 (Profil)!
        if ($this->allFormsReset) {
            $this->step = 1;
            $this->allFormsReset = false;
            session(['questionnaire_step' => 1]);
            $this->saveFormDataToSession();
            $this->dispatch('step-changed');
            return;
        }

        if ($this->step > 1) {
            $this->step--;
            session(['questionnaire_step' => $this->step]);
            $this->saveFormDataToSession();
            $this->dispatch('step-changed');
        }
    }

    public function resetCurrentStep()
    {
        if ($this->step === 1) {
            $this->name = '';
            $this->dob = '';
            $this->gender = '';
            $this->district_id = '';
            $this->village_id = '';
            $this->profile = ['education_status' => ''];
            $this->resetErrorBag([
                'name', 'dob', 'gender', 'district_id', 'village_id', 'profile',
                'profile.education_status', 'profile.education_type', 'profile.formal_level',
                'profile.school_name', 'profile.equality_program', 'profile.reason_never_school',
                'profile.last_level', 'profile.last_class', 'profile.reason_dropout'
            ]);
        } elseif ($this->step === 2) {
            $this->civil_rights = [
                'has_akta' => '',
                'id_card' => '',
                'reason_no_id' => '',
                'importance_level' => '',
                'benefit' => '',
                'got_explanation' => '',
                'who_explained' => '',
            ];
            $this->child_participation = [
                'knows_forum_anak' => '',
                'active_in_org' => '',
                'where_involved' => '',
                'org_field' => '',
                'org_name' => '',
                'opinion_opportunity' => '',
                'desired_media' => '',
                'priority_improvement' => '',
                'is_disabled' => '',
                'public_access_good' => '',
                'facility_to_improve' => '',
                'info_facility_used' => '',
                'facility_condition' => '',
                'info_needed' => '',
                'info_source' => '',
            ];
            $this->resetErrorBag(['civil_rights', 'child_participation']);
        } elseif ($this->step === 3) {
            $this->family_environment = [];
            $this->early_marriage_prevention = [];
            $this->child_friendly_public_space = [];
            $this->resetErrorBag(['family_environment', 'early_marriage_prevention', 'child_friendly_public_space']);
        } elseif ($this->step === 4) {
            $default4 = ['Ayah' => '', 'Ibu' => '', 'Keluarga Lainnya' => '', 'Lingkungan Sekitar' => ''];
            $default3 = ['Ayah' => '', 'Ibu' => '', 'Lingkungan Sekitar' => ''];
            $this->health_and_welfare = [
                'access_easy' => '',
                'main_issue' => '',
                'service_to_improve' => '',
                'clean_habit_reminded' => $default4,
                'smokes' => '',
                'study_support' => $default4,
                'leisure_support' => $default4,
                'support_types' => [],
                'worship_encouraged' => $default3,
                'opinion_encouraged' => $default3,
                'chores_encouraged' => $default3,
            ];
            $this->resetErrorBag(['health_and_welfare']);
        } elseif ($this->step === 5) {
            $default3 = ['Ayah' => '', 'Ibu' => '', 'Lingkungan Sekitar' => ''];
            $defaultInternetExp = [
                'Melihat iklan judi' => '',
                'Melihat tayangan atau iklan tidak sopan' => '',
                'Ditipu' => '',
                'Dibully' => '',
                'Dimintai uang/pulsa' => '',
                'Diancam' => '',
                'Diajak bertemu' => '',
                'Diperlihatkan atau dikirimi gambar/foto/ video tidak sopan' => '',
                'Diminta mengirim/ membuat foto/ video tidak sopan' => '',
            ];
            $defaultPhysicalViolence = [
                'Dicubit' => '', 'Dijewer' => '', 'Dijambak (ditarik rambutnya)' => '', 'Dipukul' => '',
                'Ditendang' => '', 'Diinjak' => '', 'Ditampar' => '', 'Didorong' => '', 'Dikurung' => '', 'Ditarik' => ''
            ];
            $defaultPsychologicalViolence = [
                'Dibandingkan dengan anak lain' => '', 'Dibully' => '', 'Dipelototin' => '', 'Dibentak' => '',
                'Dimarahi' => '', 'Dihina' => '', 'Diusir' => '', 'Dipermalukan' => ''
            ];
            $this->education_and_culture = [
                'comfortable_at_school' => '',
                'school_facility_to_improve' => '',
                'gadget_allowed' => '',
                'gadget_ownership' => '',
                'gadget_impact_explained' => $default3,
                'frequent_leisure_activity' => '',
                'gadget_main_usage' => '',
                'game_genres' => [],
                'gov_activity_desired' => '',
            ];
            $this->special_protection = [
                'feel_safe' => '',
                'unsafe_place' => '',
                'has_gadget_rules' => '',
                'gadget_usage_duration' => '',
                'gadget_accompanied' => $default3,
                'internet_experiences' => $defaultInternetExp,
                'experienced_violence' => '',
                'physical_violence' => $defaultPhysicalViolence,
                'violence_actors' => [],
                'psychological_violence' => $defaultPsychologicalViolence,
                'psychological_actors' => [],
                'current_situation' => '',
                'current_situation_custom' => '',
                'report_to' => '',
                'wishes' => '',
            ];
            $this->resetErrorBag(['education_and_culture', 'special_protection']);
        }
        $this->saveFormDataToSession();
        $this->dispatch('step-changed');
    }

    public function resetAllForm()
    {
        $currentStep = $this->step;
        $this->reset();
        session()->forget('questionnaire_form_data');
        $this->mount();
        $this->step = $currentStep;
        session(['questionnaire_step' => $this->step]);
        $this->maxStepReached = 1;
        $this->allFormsReset = true;
        $this->resetValidation();
        $this->dispatch('step-changed');
    }

    public function updatedVillageId($value)
    {
        $this->saveFormDataToSession();
        $this->validateDuplicateRealtime();
    }

    public function updatedDob($value)
    {
        $minDob = now()->subYears(19)->startOfYear()->format('Y-m-d');
        $maxDob = now()->subYears(10)->endOfYear()->format('Y-m-d');

        if (!empty($value)) {
            if ($value < $minDob || $value > $maxDob) {
                $this->addError('dob', 'Usia responden harus dalam rentang 10 - 18 tahun (Kelahiran tahun ' . now()->subYears(19)->year . ' - ' . now()->subYears(10)->year . ').');
            } else {
                $this->resetErrorBag('dob');
            }
        }

        $this->saveFormDataToSession();
        $this->validateDuplicateRealtime();
    }

    public function updatedName($value)
    {
        // Sanitasi otomatis: hapus karakter non-huruf dan simbol jika ter-paste
        $cleaned = preg_replace('/[^a-zA-Z\s]/', '', $value ?? '');
        if ($cleaned !== $value) {
            $this->name = $cleaned;
        }

        $this->saveFormDataToSession();
        $this->validateDuplicateRealtime();
    }

    public function isStepCompleted($s)
    {
        $kelasMap = [
            'SD/MI' => ['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5', 'Kelas 6'],
            'SMP/MTs' => ['Kelas 7', 'Kelas 8', 'Kelas 9'],
            'SMA/SMK/MA' => ['Kelas 10', 'Kelas 11', 'Kelas 12'],
            'Paket A' => ['Kelas 5', 'Kelas 6'],
            'Paket B' => ['Kelas 7', 'Kelas 8', 'Kelas 9'],
            'Paket C' => ['Kelas 10', 'Kelas 11', 'Kelas 12'],
            'PAUD/ TK' => ['PAUD/ TK'],
        ];

        if ($s == 1) {
            $status = $this->profile['education_status'] ?? '';
            if (empty($this->name) || empty($this->dob) || empty($this->gender) || empty($this->district_id) || empty($this->village_id) || empty($status)) {
                return false;
            }
            if ($status === 'Bersekolah') {
                $type = $this->profile['education_type'] ?? '';
                if (empty($type)) return false;
                if ($type === 'Formal') {
                    if (empty($this->profile['formal_level']) || empty($this->profile['school_name'])) return false;
                } elseif ($type === 'Pendidikan Kesetaraan') {
                    if (empty($this->profile['equality_program'])) return false;
                }
            } elseif ($status === 'Belum pernah bersekolah') {
                if (empty($this->profile['reason_never_school'])) return false;
            } elseif ($status === 'Putus sekolah') {
                $lastLevel = $this->profile['last_level'] ?? '';
                $validClasses = $kelasMap[$lastLevel] ?? [];
                $lastClass = $this->profile['last_class'] ?? '';
                if (empty($lastLevel) || empty($lastClass) || !in_array($lastClass, $validClasses) || empty($this->profile['reason_dropout'])) {
                    return false;
                }
            }
            return true;
        } elseif ($s == 2) {
            $cr = $this->civil_rights ?? [];
            $cp = $this->child_participation ?? [];
            if (empty($cr['has_akta']) || empty($cr['id_card']) || empty($cr['importance_level']) || empty($cr['benefit']) || empty($cr['got_explanation'])) return false;
            if (($cr['id_card'] === 'Tidak memiliki keduanya' || $cr['has_akta'] === 'Tidak') && empty($cr['reason_no_id'])) return false;
            if ($cr['got_explanation'] === 'Ya' && empty($cr['who_explained'])) return false;
            if (empty($cp['knows_forum_anak']) || empty($cp['active_in_org']) || empty($cp['opinion_opportunity']) || empty($cp['desired_media']) || empty($cp['priority_improvement']) || empty($cp['is_disabled']) || empty($cp['info_facility_used']) || empty($cp['info_needed']) || empty($cp['info_source'])) return false;
            if ($cp['active_in_org'] === 'Ya' && (empty($cp['where_involved']) || empty($cp['org_field']) || empty($cp['org_name']))) return false;
            if ($cp['is_disabled'] === 'Ya' && empty($cp['public_access_good'])) return false;
            if (($cp['public_access_good'] ?? '') === 'Tidak' && empty($cp['facility_to_improve'])) return false;
            if ($cp['info_facility_used'] !== 'Tidak ada satupun' && empty($cp['facility_condition'])) return false;
            return true;
        } elseif ($s == 3) {
            $fe = $this->family_environment ?? [];
            $em = $this->early_marriage_prevention ?? [];
            $ps = $this->child_friendly_public_space ?? [];
            if (empty($fe['lives_with']) || empty($fe['feel_comfortable']) || empty($fe['confide_to']) || empty($fe['parent_knowledge_needed'])) return false;
            if (empty($em['ideal_marriage_age']) || empty($em['cause_child_marriage']) || empty($em['knows_2p'])) return false;
            if ($em['knows_2p'] === 'Ya' && empty($em['involved_in_2p'])) return false;
            if (($em['involved_in_2p'] ?? '') === 'Ya' && empty($em['activity_2p'])) return false;
            if (empty($ps['is_play_space_friendly']) || empty($ps['play_space_condition']) || empty($ps['play_space_input']) || empty($ps['transport_to_school']) || empty($ps['has_crossing_officer']) || empty($ps['has_safe_sidewalk'])) return false;
            return true;
        } elseif ($s == 4) {
            $hw = $this->health_and_welfare ?? [];
            if (empty($hw['access_easy']) || empty($hw['main_issue']) || empty($hw['service_to_improve']) || empty($hw['smokes'])) return false;
            if (empty($hw['support_types']) || !is_array($hw['support_types']) || count($hw['support_types']) === 0) return false;

            $matrixCheck = function($arr) {
                if (is_array($arr)) {
                    foreach ($arr as $val) {
                        if (!empty($val)) return true;
                    }
                    return false;
                }
                return !empty($arr);
            };

            if (!$matrixCheck($hw['clean_habit_reminded'] ?? null)) return false;
            if (!$matrixCheck($hw['study_support'] ?? null)) return false;
            if (!$matrixCheck($hw['leisure_support'] ?? null)) return false;
            if (!$matrixCheck($hw['worship_encouraged'] ?? null)) return false;
            if (!$matrixCheck($hw['opinion_encouraged'] ?? null)) return false;
            if (!$matrixCheck($hw['chores_encouraged'] ?? null)) return false;

            return true;
        } elseif ($s == 5) {
            $ec = $this->education_and_culture ?? [];
            $sp = $this->special_protection ?? [];
            if (empty($ec['comfortable_at_school']) || empty($ec['school_facility_to_improve']) || empty($ec['gadget_allowed']) || empty($ec['frequent_leisure_activity']) || empty($ec['gadget_main_usage']) || empty($ec['gov_activity_desired'])) return false;
            if ($ec['gadget_allowed'] === 'Ya' && empty($ec['gadget_ownership'])) return false;
            if ($ec['gadget_main_usage'] === 'Main game online' && (empty($ec['game_genres']) || !is_array($ec['game_genres']) || count($ec['game_genres']) === 0)) return false;

            $matrixCheck = function($arr) {
                if (is_array($arr)) {
                    foreach ($arr as $val) {
                        if (!empty($val)) return true;
                    }
                    return false;
                }
                return !empty($arr);
            };

            if (!$matrixCheck($ec['gadget_impact_explained'] ?? null)) return false;
            if (!$matrixCheck($sp['gadget_accompanied'] ?? null)) return false;

            if (empty($sp['feel_safe']) || empty($sp['unsafe_place']) || empty($sp['has_gadget_rules']) || empty($sp['gadget_usage_duration']) || empty($sp['experienced_violence']) || empty($sp['current_situation']) || empty($sp['report_to'])) return false;

            // Q6: Internet experiences (semua 9 item wajib dijawab Ya atau Tidak)
            $netItems = [
                'Melihat iklan judi', 'Melihat tayangan atau iklan tidak sopan', 'Ditipu', 'Dibully',
                'Dimintai uang/pulsa', 'Diancam', 'Diajak bertemu',
                'Diperlihatkan atau dikirimi gambar/foto/ video tidak sopan',
                'Diminta mengirim/ membuat foto/ video tidak sopan'
            ];
            $netExp = $sp['internet_experiences'] ?? [];
            foreach ($netItems as $ni) {
                if (empty($netExp[$ni])) return false;
            }

            // Q12: Isian khusus jika memilih 'Kondisi di atas tidak menggambarkan kondisi saya'
            if (($sp['current_situation'] ?? '') === 'Kondisi di atas tidak menggambarkan kondisi saya' && empty(trim($sp['current_situation_custom'] ?? ''))) {
                return false;
            }

            return true;
        }
        return false;
    }

    public function goToStep($targetStep)
    {
        $targetStep = (int) $targetStep;
        if ($targetStep < 1 || $targetStep > $this->maxSteps || $targetStep === $this->step) {
            return;
        }

        // Mundur ke belakang: SELALU IZINKAN
        if ($targetStep < $this->step) {
            $this->resetValidation();
            $this->step = $targetStep;
            session(['questionnaire_step' => $this->step]);
            $this->saveFormDataToSession();
            $this->dispatch('step-changed');
            return;
        }

        // Maju ke depan: WAJIB validasi langkah saat ini terlebih dahulu!
        $this->validateStep();

        // Jika melompati langkah perantara, pastikan semua langkah sebelum targetStep sudah terisi!
        for ($k = $this->step + 1; $k < $targetStep; $k++) {
            if (!$this->isStepCompleted($k)) {
                $this->dispatch('show-error', message: "Langkah {$k} belum diisi lengkap. Silakan lengkapi formulir secara berurutan.");
                return;
            }
        }

        $this->resetValidation();
        $this->step = $targetStep;
        session(['questionnaire_step' => $this->step]);
        if ($this->step > $this->maxStepReached) {
            $this->maxStepReached = $this->step;
        }
        $this->saveFormDataToSession();
        $this->dispatch('step-changed');
    }

    public function validateStep()
    {
        $kelasMap = [
            'SD/MI' => ['Kelas 1', 'Kelas 2', 'Kelas 3', 'Kelas 4', 'Kelas 5', 'Kelas 6'],
            'SMP/MTs' => ['Kelas 7', 'Kelas 8', 'Kelas 9'],
            'SMA/SMK/MA' => ['Kelas 10', 'Kelas 11', 'Kelas 12'],
            'Paket A' => ['Kelas 5', 'Kelas 6'],
            'Paket B' => ['Kelas 7', 'Kelas 8', 'Kelas 9'],
            'Paket C' => ['Kelas 10', 'Kelas 11', 'Kelas 12'],
            'PAUD/ TK' => ['PAUD/ TK'],
        ];

        $messages = [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.regex' => 'Nama lengkap hanya boleh berisi huruf (A-Z) dan spasi tanpa simbol atau angka.',
            'name.min' => 'Nama lengkap minimal terdiri dari 2 karakter.',
            'dob.required' => 'Tanggal lahir wajib diisi.',
            'dob.date' => 'Format tanggal lahir tidak valid.',
            'dob.after_or_equal' => 'Usia responden maksimal 18 tahun (Kelahiran minimal tahun ' . now()->subYears(19)->year . ').',
            'dob.before_or_equal' => 'Usia responden minimal 10 tahun (Kelahiran maksimal tahun ' . now()->subYears(10)->year . '). Harap pilih tahun lahir yang sesuai.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'district_id.required' => 'Kecamatan wajib dipilih.',
            'village_id.required' => 'Desa/Kelurahan wajib dipilih.',
            'profile.education_status.required' => 'Status pendidikan wajib dipilih.',
            'profile.education_type.required' => 'Jenis pendidikan wajib dipilih.',
            'profile.formal_level.required' => 'Jenjang pendidikan formal wajib dipilih.',
            'profile.school_name.required' => 'Nama sekolah wajib diisi.',
            'profile.equality_program.required' => 'Program pendidikan kesetaraan wajib dipilih.',
            'profile.reason_never_school.required' => 'Alasan belum pernah bersekolah wajib dipilih.',
            'profile.last_level.required' => 'Jenjang terakhir yang pernah ditempuh wajib dipilih.',
            'profile.last_class.required' => 'Kelas terakhir yang pernah ditempuh wajib dipilih.',
            'profile.reason_dropout.required' => 'Alasan berhenti sekolah wajib dipilih.',

            // Step 2
            'civil_rights.has_akta.required' => 'Kepemilikan akta kelahiran wajib dipilih.',
            'civil_rights.id_card.required' => 'Kartu identitas anak wajib dipilih.',
            'civil_rights.reason_no_id.required' => 'Alasan belum memiliki akta/KIA wajib dipilih.',
            'civil_rights.importance_level.required' => 'Tingkat kepentingan akta & KIA wajib dipilih.',
            'civil_rights.benefit.required' => 'Manfaat akta & KIA wajib dipilih.',
            'civil_rights.got_explanation.required' => 'Pertanyaan penjelasan akta & KIA wajib dipilih.',
            'civil_rights.who_explained.required' => 'Pihak yang pernah menjelaskan wajib dipilih.',
            'child_participation.knows_forum_anak.required' => 'Pertanyaan Forum Anak wajib dipilih.',
            'child_participation.active_in_org.required' => 'Keaktifan organisasi anak wajib dipilih.',
            'child_participation.where_involved.required' => 'Lingkungan keterlibatan organisasi wajib dipilih.',
            'child_participation.org_field.required' => 'Bidang organisasi wajib dipilih.',
            'child_participation.org_name.required' => 'Nama organisasi wajib diisi.',
            'child_participation.opinion_opportunity.required' => 'Kesempatan menyampaikan pendapat wajib dipilih.',
            'child_participation.desired_media.required' => 'Media usulan ke pemerintah wajib dipilih.',
            'child_participation.priority_improvement.required' => 'Prioritas perbaikan wajib dipilih.',
            'child_participation.is_disabled.required' => 'Pertanyaan disabilitas wajib dipilih.',
            'child_participation.public_access_good.required' => 'Penilaian pemanfaatan akses publik wajib dipilih.',
            'child_participation.facility_to_improve.required' => 'Fasilitas yang perlu diperbaiki wajib dipilih.',
            'child_participation.info_facility_used.required' => 'Fasilitas informasi yang dimanfaatkan wajib dipilih.',
            'child_participation.facility_condition.required' => 'Kondisi sarana prasarana wajib dipilih.',
            'child_participation.info_needed.required' => 'Informasi yang paling dibutuhkan wajib dipilih.',
            'child_participation.info_source.required' => 'Sumber perolehan informasi wajib dipilih.',

            // Step 3
            'family_environment.lives_with.required' => 'Tempat tinggal saat ini wajib dipilih.',
            'family_environment.feel_comfortable.required' => 'Rasa nyaman di keluarga wajib dipilih.',
            'family_environment.confide_to.required' => 'Teman bercerita masalah wajib dipilih.',
            'family_environment.parent_knowledge_needed.required' => 'Pengetahuan orang tua yang dibutuhkan wajib dipilih.',
            'early_marriage_prevention.ideal_marriage_age.required' => 'Usia ideal menikah wajib dipilih.',
            'early_marriage_prevention.cause_child_marriage.required' => 'Penyebab pernikahan usia anak wajib dipilih.',
            'early_marriage_prevention.knows_2p.required' => 'Pertanyaan pelopor dan pelapor (2P) wajib dipilih.',
            'early_marriage_prevention.involved_in_2p.required' => 'Keterlibatan sebagai 2P wajib dipilih.',
            'early_marriage_prevention.activity_2p.required' => 'Bentuk kegiatan 2P wajib dipilih.',
            'child_friendly_public_space.is_play_space_friendly.required' => 'Kelayakan ruang bermain wajib dipilih.',
            'child_friendly_public_space.play_space_condition.required' => 'Kondisi ruang bermain wajib dipilih.',
            'child_friendly_public_space.play_space_input.required' => 'Masukan ruang bermain wajib dipilih.',
            'child_friendly_public_space.transport_to_school.required' => 'Transportasi ke sekolah wajib dipilih.',
            'child_friendly_public_space.has_crossing_officer.required' => 'Fasilitas penyeberangan sekolah wajib dipilih.',
            'child_friendly_public_space.has_safe_sidewalk.required' => 'Fasilitas trotoar pejalan kaki wajib dipilih.',

            // Step 4
            'health_and_welfare.access_easy.required' => 'Kemudahan akses layanan kesehatan wajib dipilih.',
            'health_and_welfare.main_issue.required' => 'Isu kesehatan utama wajib dipilih.',
            'health_and_welfare.service_to_improve.required' => 'Layanan yang perlu ditingkatkan wajib dipilih.',
            'health_and_welfare.clean_habit_reminded.required' => 'Kebiasaan perilaku hidup bersih dan sehat wajib dipilih.',
            'health_and_welfare.smokes.required' => 'Perilaku merokok wajib dipilih.',
            'health_and_welfare.study_support.required' => 'Dukungan belajar wajib dipilih.',
            'health_and_welfare.leisure_support.required' => 'Dukungan waktu luang/bakat wajib dipilih.',
            'health_and_welfare.support_types.required' => 'Bentuk dukungan yang diterima wajib dipilih.',
            'health_and_welfare.worship_encouraged.required' => 'Dorongan beribadah wajib dipilih.',
            'health_and_welfare.opinion_encouraged.required' => 'Kesempatan bersuara urusan anak wajib dipilih.',
            'health_and_welfare.chores_encouraged.required' => 'Membantu pekerjaan rumah wajib dipilih.',

            // Step 5
            'education_and_culture.comfortable_at_school.required' => 'Kenyamanan belajar di sekolah wajib dipilih.',
            'education_and_culture.school_facility_to_improve.required' => 'Fasilitas sekolah yang perlu dibenahi wajib dipilih.',
            'education_and_culture.gadget_allowed.required' => 'Izin penggunaan gadget wajib dipilih.',
            'education_and_culture.gadget_ownership.required' => 'Kepemilikan gadget wajib dipilih.',
            'education_and_culture.frequent_leisure_activity.required' => 'Aktivitas selain belajar wajib dipilih.',
            'education_and_culture.gadget_main_usage.required' => 'Tujuan utama penggunaan gadget wajib dipilih.',
            'education_and_culture.game_genres.required' => 'Jenis game online wajib dipilih.',
            'education_and_culture.gov_activity_desired.required' => 'Kegiatan yang ingin difasilitasi pemkab wajib dipilih.',
            'special_protection.feel_safe.required' => 'Rasa aman sehari-hari wajib dipilih.',
            'special_protection.unsafe_place.required' => 'Lokasi paling tidak aman wajib dipilih.',
            'special_protection.has_gadget_rules.required' => 'Aturan penggunaan gadget wajib dipilih.',
            'special_protection.gadget_usage_duration.required' => 'Durasi penggunaan gadget wajib dipilih.',
            'special_protection.experienced_violence.required' => 'Pengalaman perlakuan kekerasan/bullying wajib dipilih.',
            'special_protection.current_situation.required' => 'Situasi yang dialami saat ini wajib dipilih.',
            'special_protection.report_to.required' => 'Tujuan pelaporan pertolongan wajib dipilih.',
            'special_protection.wishes.required' => 'Harapan untuk perbaikan perlindungan anak di Kabupaten Blitar wajib diisi.',
            'special_protection.wishes.min' => 'Harapan minimal terdiri dari 3 karakter.',
        ];

        try {
            $rules = [];

            if ($this->step == 1) {
                // Prioritaskan cek duplikasi seketika di Langkah 1 sebelum validasi field lainnya!
                if ($this->checkDuplicateRespondent()) {
                    $this->validateDuplicateRealtime(true);
                    $this->dispatch('scroll-to-first-error');
                    return false;
                }

                $minDob = now()->subYears(19)->startOfYear()->format('Y-m-d');
                $maxDob = now()->subYears(10)->endOfYear()->format('Y-m-d');

                $rules = [
                    'name' => ['required', 'regex:/^[a-zA-Z\s]+$/', 'min:2'],
                    'dob' => ['required', 'date', 'after_or_equal:' . $minDob, 'before_or_equal:' . $maxDob],
                    'gender' => 'required',
                    'district_id' => 'required',
                    'village_id' => 'required',
                    'profile.education_status' => 'required',
                ];

                $status = $this->profile['education_status'] ?? '';
                if ($status === 'Bersekolah') {
                    $rules['profile.education_type'] = 'required';
                    $type = $this->profile['education_type'] ?? '';
                    if ($type === 'Formal') {
                        $rules['profile.formal_level'] = 'required';
                        $rules['profile.school_name'] = 'required';
                    } elseif ($type === 'Pendidikan Kesetaraan') {
                        $rules['profile.equality_program'] = 'required';
                    }
                } elseif ($status === 'Belum pernah bersekolah') {
                    $rules['profile.reason_never_school'] = 'required';
                } elseif ($status === 'Putus sekolah') {
                    $rules['profile.last_level'] = 'required';
                    $rules['profile.reason_dropout'] = 'required';

                    $lastLevel = $this->profile['last_level'] ?? '';
                    $validClasses = $kelasMap[$lastLevel] ?? [];
                    $lastClass = $this->profile['last_class'] ?? '';

                    // STRICT CHECK: Jika last_class kosong atau tidak cocok dengan last_level, reset dan wajibkan!
                    if (empty($lastClass) || !in_array($lastClass, $validClasses)) {
                        $this->profile['last_class'] = '';
                        $rules['profile.last_class'] = 'required';
                    } else {
                        $rules['profile.last_class'] = 'required';
                    }
                }
            } elseif ($this->step == 2) {
                $rules = [
                    'civil_rights.has_akta' => 'required',
                    'civil_rights.id_card' => 'required',
                    'civil_rights.importance_level' => 'required',
                    'civil_rights.benefit' => 'required',
                    'civil_rights.got_explanation' => 'required',
                    'child_participation.knows_forum_anak' => 'required',
                    'child_participation.active_in_org' => 'required',
                    'child_participation.opinion_opportunity' => 'required',
                    'child_participation.desired_media' => 'required',
                    'child_participation.priority_improvement' => 'required',
                    'child_participation.is_disabled' => 'required',
                    'child_participation.info_facility_used' => 'required',
                    'child_participation.info_needed' => 'required',
                    'child_participation.info_source' => 'required',
                ];

                if (($this->civil_rights['id_card'] ?? '') === 'Tidak memiliki keduanya' || ($this->civil_rights['has_akta'] ?? '') === 'Tidak') {
                    $rules['civil_rights.reason_no_id'] = 'required';
                }
                if (($this->civil_rights['got_explanation'] ?? '') === 'Ya') {
                    $rules['civil_rights.who_explained'] = 'required';
                }
                if (($this->child_participation['active_in_org'] ?? '') === 'Ya') {
                    $rules['child_participation.where_involved'] = 'required';
                    $rules['child_participation.org_field'] = 'required';
                    $rules['child_participation.org_name'] = 'required';
                }
                if (($this->child_participation['is_disabled'] ?? '') === 'Ya') {
                    $rules['child_participation.public_access_good'] = 'required';
                    if (($this->child_participation['public_access_good'] ?? '') === 'Tidak') {
                        $rules['child_participation.facility_to_improve'] = 'required';
                    }
                }
                if (!empty($this->child_participation['info_facility_used']) && $this->child_participation['info_facility_used'] !== 'Tidak ada satupun') {
                    $rules['child_participation.facility_condition'] = 'required';
                }
            } elseif ($this->step == 3) {
                $rules = [
                    'family_environment.lives_with' => 'required',
                    'family_environment.feel_comfortable' => 'required',
                    'family_environment.confide_to' => 'required',
                    'family_environment.parent_knowledge_needed' => 'required',
                    'early_marriage_prevention.ideal_marriage_age' => 'required',
                    'early_marriage_prevention.cause_child_marriage' => 'required',
                    'early_marriage_prevention.knows_2p' => 'required',
                    'child_friendly_public_space.is_play_space_friendly' => 'required',
                    'child_friendly_public_space.play_space_condition' => 'required',
                    'child_friendly_public_space.play_space_input' => 'required',
                    'child_friendly_public_space.transport_to_school' => 'required',
                    'child_friendly_public_space.has_crossing_officer' => 'required',
                    'child_friendly_public_space.has_safe_sidewalk' => 'required',
                ];

                if (($this->early_marriage_prevention['knows_2p'] ?? '') === 'Ya') {
                    $rules['early_marriage_prevention.involved_in_2p'] = 'required';
                    if (($this->early_marriage_prevention['involved_in_2p'] ?? '') === 'Ya') {
                        $rules['early_marriage_prevention.activity_2p'] = 'required';
                    }
                }
            } elseif ($this->step == 4) {
                $matrixValidator = function ($label) {
                    return function ($attribute, $value, $fail) use ($label) {
                        $hasSelection = false;
                        if (is_array($value)) {
                            foreach ($value as $v) {
                                if (!empty($v)) {
                                    $hasSelection = true;
                                    break;
                                }
                            }
                        } elseif (!empty($value)) {
                            $hasSelection = true;
                        }
                        if (!$hasSelection) {
                            $fail("{$label} wajib dipilih (minimal salah satu pihak).");
                        }
                    };
                };

                $rules = [
                    'health_and_welfare.access_easy' => 'required',
                    'health_and_welfare.main_issue' => 'required',
                    'health_and_welfare.service_to_improve' => 'required',
                    'health_and_welfare.clean_habit_reminded' => [$matrixValidator('Kebiasaan perilaku hidup bersih dan sehat')],
                    'health_and_welfare.smokes' => 'required',
                    'health_and_welfare.study_support' => [$matrixValidator('Dukungan saat belajar dan mengerjakan tugas sekolah')],
                    'health_and_welfare.leisure_support' => [$matrixValidator('Dukungan saat memanfaatkan waktu luang')],
                    'health_and_welfare.support_types' => 'required|array|min:1',
                    'health_and_welfare.worship_encouraged' => [$matrixValidator('Dorongan beribadah dari lingkungan sekitar')],
                    'health_and_welfare.opinion_encouraged' => [$matrixValidator('Kesempatan mengungkapkan pendapat')],
                    'health_and_welfare.chores_encouraged' => [$matrixValidator('Ajakan membantu pekerjaan rumah')],
                ];
            } elseif ($this->step == 5) {
                $matrixValidator = function ($label) {
                    return function ($attribute, $value, $fail) use ($label) {
                        $hasSelection = false;
                        if (is_array($value)) {
                            foreach ($value as $v) {
                                if (!empty($v)) {
                                    $hasSelection = true;
                                    break;
                                }
                            }
                        } elseif (!empty($value)) {
                            $hasSelection = true;
                        }
                        if (!$hasSelection) {
                            $fail("{$label} wajib dipilih (minimal salah satu pihak).");
                        }
                    };
                };

                $rules = [
                    'education_and_culture.comfortable_at_school' => 'required',
                    'education_and_culture.school_facility_to_improve' => 'required',
                    'education_and_culture.gadget_allowed' => 'required',
                    'education_and_culture.gadget_impact_explained' => [$matrixValidator('Penjelasan manfaat dan dampak negatif penggunaan gadget')],
                    'education_and_culture.frequent_leisure_activity' => 'required',
                    'education_and_culture.gadget_main_usage' => 'required',
                    'education_and_culture.gov_activity_desired' => 'required',
                    'special_protection.feel_safe' => 'required',
                    'special_protection.unsafe_place' => 'required',
                    'special_protection.has_gadget_rules' => 'required',
                    'special_protection.gadget_usage_duration' => 'required',
                    'special_protection.gadget_accompanied' => [$matrixValidator('Pendampingan saat bermain gadget')],
                    'special_protection.experienced_violence' => 'required',
                    'special_protection.current_situation' => 'required',
                    'special_protection.report_to' => 'required',
                    'special_protection.wishes' => 'nullable',
                ];

                $netItems = [
                    'Melihat iklan judi', 'Melihat tayangan atau iklan tidak sopan', 'Ditipu', 'Dibully',
                    'Dimintai uang/pulsa', 'Diancam', 'Diajak bertemu',
                    'Diperlihatkan atau dikirimi gambar/foto/ video tidak sopan',
                    'Diminta mengirim/ membuat foto/ video tidak sopan'
                ];
                foreach ($netItems as $ni) {
                    $rules["special_protection.internet_experiences.{$ni}"] = 'required|in:Ya,Tidak';
                    $messages["special_protection.internet_experiences.{$ni}.required"] = "Pilihan untuk '{$ni}' wajib dipilih (Ya/Tidak).";
                }

                if (($this->education_and_culture['gadget_allowed'] ?? '') === 'Ya') {
                    $rules['education_and_culture.gadget_ownership'] = 'required';
                }
                if (($this->education_and_culture['gadget_main_usage'] ?? '') === 'Main game online') {
                    $rules['education_and_culture.game_genres'] = 'required|array|min:1';
                }
                if (($this->special_protection['current_situation'] ?? '') === 'Kondisi di atas tidak menggambarkan kondisi saya') {
                    $rules['special_protection.current_situation_custom'] = 'required|min:3';
                    $messages['special_protection.current_situation_custom.required'] = 'Silakan tuliskan kondisi yang Ananda alami saat ini.';
                }
            }

            if (!empty($rules)) {
                $this->validate($rules, $messages);
            }

            // CEK DUPLIKASI KETAT DI LANGKAH 1
            if ($this->step == 1 && $this->checkDuplicateRespondent()) {
                $this->validateDuplicateRealtime(true);
                return false;
            }
            
            return true;

        } catch (ValidationException $e) {
            \Log::error('Validation failed in validateStep:', [
                'step' => $this->step,
                'errors' => $e->validator ? $e->validator->getMessageBag()->toArray() : $e->getMessageBag()->toArray(),
                'profile' => $this->profile,
                'name' => $this->name,
                'dob' => $this->dob,
                'gender' => $this->gender,
                'district_id' => $this->district_id,
                'village_id' => $this->village_id,
            ]);
            $this->setErrorBag($e->validator ? $e->validator->getMessageBag() : $e->getMessageBag());
            $this->dispatch('scroll-to-first-error');
            $firstErrorMessage = $e->validator ? $e->validator->getMessageBag()->first() : $e->getMessageBag()->first();
            $this->dispatch('show-error', message: $firstErrorMessage ?: 'Terdapat isian wajib yang belum Anda pilih atau lengkapi pada halaman ini. Silakan periksa tanda merah.');
            throw $e;
        }
    }

    public function findDuplicateRespondent()
    {
        if (empty($this->name) || empty($this->dob) || empty($this->district_id) || empty($this->village_id)) {
            return null;
        }

        $cleanName = strtolower(trim(preg_replace('/\s+/', ' ', $this->name)));
        if (strlen($cleanName) < 3) {
            return null;
        }

        $cleanDob = trim($this->dob);
        $districtId = (int) $this->district_id;
        $villageId = (int) $this->village_id;

        // 1. Cek query database yang benar-benar sama persis: nama, tanggal lahir, kecamatan, dan desa
        $existing = Respondent::whereRaw('LOWER(TRIM(name)) = ?', [$cleanName])
            ->whereDate('dob', $cleanDob)
            ->where('district_id', $districtId)
            ->where('village_id', $villageId)
            ->first();

        if ($existing) {
            return $existing;
        }

        // 2. Cek session_hash jika ada, tetapi pastikan kecamatan dan desa tetap persis sama
        $uniqueHash = hash('sha256', $cleanName . '|' . $cleanDob . '|' . $villageId);
        $byHash = Respondent::where('session_hash', $uniqueHash)->first();
        if ($byHash && (int)$byHash->district_id === $districtId && (int)$byHash->village_id === $villageId) {
            return $byHash;
        }

        return null;
    }

    public function checkDuplicateRespondent()
    {
        return $this->findDuplicateRespondent() !== null;
    }

    public function validateDuplicateRealtime($forceModal = false)
    {
        $existing = $this->findDuplicateRespondent();
        if ($existing) {
            $this->addError('name', 'Nama anak ini sudah terdaftar.');
            if (!empty($this->village_id)) {
                $this->addError('village_id', 'Data anak dengan nama, tanggal lahir, dan wilayah ini sudah pernah mengisi kuesioner.');
            } elseif (!empty($this->district_id)) {
                $this->addError('district_id', 'Data anak dengan nama, tanggal lahir, dan wilayah ini sudah pernah mengisi kuesioner.');
            }

            $village = $existing->village_id ? Village::find($existing->village_id) : (!empty($this->village_id) ? Village::find($this->village_id) : null);
            $district = $existing->district_id ? District::find($existing->district_id) : ($village ? District::find($village->district_id) : null);

            $villageName = $village?->name ?? '';
            $districtName = $district?->name ?? '';

            if (!empty($villageName) && !empty($districtName)) {
                $location = "{$villageName}, Kec. {$districtName}";
            } elseif (!empty($districtName)) {
                $location = "Kec. {$districtName}";
            } elseif (!empty($villageName)) {
                $location = "Desa {$villageName}";
            } else {
                $location = "Kabupaten Blitar";
            }

            $formattedDob = !empty($existing->dob)
                ? \Carbon\Carbon::parse($existing->dob)->translatedFormat('d F Y')
                : (!empty($this->dob) ? \Carbon\Carbon::parse($this->dob)->translatedFormat('d F Y') : '-');

            $displayName = $existing->name ?? $this->name;
            $duplicateKey = md5(strtolower(trim($displayName)) . '|' . ($existing->village_id ?? '') . '|' . ($existing->dob ?? ''));

            $this->dispatch('show-duplicate-error', [
                'name' => $displayName,
                'dob' => $formattedDob,
                'location' => $location,
                'key' => $duplicateKey,
                'force' => (bool) $forceModal,
                'message' => "Data anak atas nama {$displayName} (Lahir: {$formattedDob}) di {$location} sudah pernah mengisi kuesioner ini sebelumnya. Setiap anak hanya dapat mengisi 1 kali."
            ]);
        } else {
            $errorBag = $this->getErrorBag();
            $errorBag->forget('name');
            $errorBag->forget('village_id');
            $errorBag->forget('district_id');
            $this->dispatch('clear-duplicate-state');
        }
    }

    public function requestFinalSubmit()
    {
        if ($this->validateStep()) {
            $this->dispatch('prompt-final-confirmation');
        }
    }

    public function submit()

    {
        if ($this->validateStep()) {
            // Validasi DOB sebelum simpan untuk mencegah anomali tahun di luar rentang usia 10 - 18 thn
            $minDob = now()->subYears(19)->startOfYear()->format('Y-m-d');
            $maxDob = now()->subYears(10)->endOfYear()->format('Y-m-d');
            if (empty($this->dob) || $this->dob < $minDob || $this->dob > $maxDob) {
                $this->dispatch('show-error', message: 'Tanggal lahir responden harus dalam rentang usia 10 - 18 tahun (Kelahiran tahun ' . now()->subYears(19)->year . ' - ' . now()->subYears(10)->year . ').');
                return;
            }

            // === DUPLICATE SUBMISSION CHECK ===
            // Generate a unique hash from: name (lowercase, trimmed) + dob + village_id
            $uniqueHash = hash('sha256',
                strtolower(trim($this->name)) .
                '|' . $this->dob .
                '|' . $this->village_id
            );

            // Check if this combination has already submitted
            if (Respondent::where('session_hash', $uniqueHash)->exists()) {
                $this->dispatch('show-error', message: 'Data dengan nama, tanggal lahir, dan desa yang sama sudah pernah mengisi kuesioner ini. Setiap orang hanya dapat mengisi satu kali.');
                return;
            }

            $educationStatus = $this->profile['education_status'] ?? '';
            $educationType   = ($educationStatus === 'Bersekolah') ? (!empty($this->profile['education_type']) ? $this->profile['education_type'] : null) : null;
            $formalLevel     = ($educationStatus === 'Bersekolah' && $educationType === 'Formal') ? (!empty($this->profile['formal_level']) ? $this->profile['formal_level'] : null) : null;
            $schoolName      = ($educationStatus === 'Bersekolah' && $educationType === 'Formal') ? (!empty($this->profile['school_name']) ? $this->profile['school_name'] : null) : null;
            $nonFormalLevel  = ($educationStatus === 'Bersekolah' && $educationType === 'Pendidikan Kesetaraan') ? (!empty($this->profile['equality_program']) ? $this->profile['equality_program'] : null) : null;
            
            $reasonNeverSchool = ($educationStatus === 'Belum pernah bersekolah') ? (!empty($this->profile['reason_never_school']) ? $this->profile['reason_never_school'] : null) : null;
            
            $lastLevel     = ($educationStatus === 'Putus sekolah') ? (!empty($this->profile['last_level']) ? $this->profile['last_level'] : null) : null;
            $lastGrade     = ($educationStatus === 'Putus sekolah') ? (!empty($this->profile['last_class']) ? $this->profile['last_class'] : null) : null;
            $reasonDropout = ($educationStatus === 'Putus sekolah') ? (!empty($this->profile['reason_dropout']) ? $this->profile['reason_dropout'] : null) : null;

            $respondent = Respondent::create([
                'name'                => $this->name,
                'dob'                 => $this->dob,
                'gender'              => $this->gender,
                'district_id'         => $this->district_id,
                'village_id'          => $this->village_id,
                'education_status'    => $educationStatus,
                'education_type'      => $educationType,
                'formal_level'        => $formalLevel,
                'school_name'         => $schoolName,
                'non_formal_level'    => $nonFormalLevel,
                'reason_never_school' => $reasonNeverSchool,
                'last_level'          => $lastLevel,
                'last_grade'          => $lastGrade,
                'reason_dropout'      => $reasonDropout,
                'session_hash'        => $uniqueHash,
            ]);

            $this->education_and_culture['profile_status'] = $this->profile;

            Aspiration::create([
                'respondent_id'              => $respondent->id,
                'civil_rights'               => $this->civil_rights,
                'child_participation'        => $this->child_participation,
                'family_environment'         => $this->family_environment,
                'early_marriage_prevention'  => $this->early_marriage_prevention,
                'child_friendly_public_space'=> $this->child_friendly_public_space,
                'health_and_welfare'         => $this->health_and_welfare,
                'education_and_culture'      => $this->education_and_culture,
                'special_protection'         => $this->special_protection,
            ]);

            session()->flash('success', 'Terima kasih! Aspirasimu berhasil disimpan dan akan menjadi bahan evaluasi pembangunan daerah.');
            
            session()->forget('questionnaire_form_data');
            session()->forget('questionnaire_step');
            session(['questionnaire_step' => 1]);

            $this->reset();
            $this->mount();
            $this->step = 1;
            $this->maxStepReached = 1;
            $this->isSubmitted = true;
            $this->dispatch('form-submitted');
            $this->dispatch('step-changed');
        }
    }

    public function saveFormDataToSession()
    {
        session(['questionnaire_form_data' => [
            'name' => $this->name,
            'dob' => $this->dob,
            'gender' => $this->gender,
            'district_id' => $this->district_id,
            'village_id' => $this->village_id,
            'profile' => $this->profile,
            'civil_rights' => $this->civil_rights,
            'child_participation' => $this->child_participation,
            'family_environment' => $this->family_environment,
            'early_marriage_prevention' => $this->early_marriage_prevention,
            'child_friendly_public_space' => $this->child_friendly_public_space,
            'health_and_welfare' => $this->health_and_welfare,
            'education_and_culture' => $this->education_and_culture,
            'special_protection' => $this->special_protection,
        ]]);
    }

    public function cleanFilledErrors()
    {
        $errorBag = $this->getErrorBag();
        if ($errorBag->isEmpty()) {
            return;
        }

        $isDuplicate = $this->checkDuplicateRespondent();

        // Field data diri primitif
        foreach (['name', 'dob', 'gender', 'district_id', 'village_id'] as $f) {
            // Jangan hapus pesan error jika terdeteksi duplikasi responden!
            if ($isDuplicate && in_array($f, ['name', 'village_id', 'district_id'])) {
                continue;
            }
            if ($f === 'dob') {
                $minDob = now()->subYears(19)->startOfYear()->format('Y-m-d');
                $maxDob = now()->subYears(10)->endOfYear()->format('Y-m-d');
                if (!empty($this->dob) && $this->dob >= $minDob && $this->dob <= $maxDob) {
                    $errorBag->forget('dob');
                }
                continue;
            }
            if (!empty($this->{$f})) {
                $errorBag->forget($f);
            }
        }

        // Seluruh array pertanyaan kuesioner
        $arrayProps = [
            'profile', 'civil_rights', 'child_participation',
            'family_environment', 'early_marriage_prevention', 'child_friendly_public_space',
            'health_and_welfare', 'education_and_culture', 'special_protection'
        ];

        foreach ($arrayProps as $prop) {
            if (is_array($this->{$prop})) {
                foreach ($this->{$prop} as $k => $val) {
                    if (is_array($val)) {
                        $hasAny = false;
                        foreach ($val as $subVal) {
                            if (!empty($subVal)) {
                                $hasAny = true;
                                break;
                            }
                        }
                        if ($hasAny) {
                            $errorBag->forget("{$prop}.{$k}");
                            $errorBag->forget("{$prop}.{$k}.*");
                        }
                    } elseif (!empty($val)) {
                        $errorBag->forget("{$prop}.{$k}");
                        $errorBag->forget("{$prop}.{$k}.*");
                    }
                }
            }
        }

        // Khusus Step 2 sub-pertanyaan yang tersembunyi
        if (($this->child_participation['active_in_org'] ?? '') !== 'Ya') {
            $errorBag->forget('child_participation.where_involved');
            $errorBag->forget('child_participation.org_field');
            $errorBag->forget('child_participation.org_name');
        }
        if (($this->child_participation['is_disabled'] ?? '') !== 'Ya') {
            $errorBag->forget('child_participation.public_access_good');
            $errorBag->forget('child_participation.facility_to_improve');
        } elseif (($this->child_participation['public_access_good'] ?? '') !== 'Tidak') {
            $errorBag->forget('child_participation.facility_to_improve');
        }
        if (($this->child_participation['info_facility_used'] ?? '') === 'Tidak ada satupun') {
            $errorBag->forget('child_participation.facility_condition');
        }

        // Khusus Step 5
        if (($this->special_protection['current_situation'] ?? '') !== 'Kondisi di atas tidak menggambarkan kondisi saya') {
            $errorBag->forget('special_protection.current_situation_custom');
        }
        if (isset($this->special_protection['internet_experiences']) && is_array($this->special_protection['internet_experiences'])) {
            foreach ($this->special_protection['internet_experiences'] as $netKey => $netVal) {
                if (!empty($netVal)) {
                    $errorBag->forget("special_protection.internet_experiences.{$netKey}");
                }
            }
        }
    }

    public function updatedDistrictId($value)
    {
        if (!empty($this->village_id)) {
            $valid = Village::where('id', $this->village_id)->where('district_id', $value)->exists();
            if (!$valid) {
                $this->village_id = '';
            }
        }
        $this->resetValidation('district_id');
        $this->saveFormDataToSession();
        $this->validateDuplicateRealtime();
    }

    public function render()
    {
        $this->cleanFilledErrors();
        $stepTitles = [
            1 => 'Profil Responden',
            2 => 'I. Hak Sipil dan Kebebasan',
            3 => 'II. Lingkungan Keluarga & Pengasuhan',
            4 => 'III. Kesehatan & Kesejahteraan',
            5 => 'IV. Pendidikan & V. Perlindungan Khusus',
        ];

        return view('livewire.questionnaire-form', [
            'districts' => cache()->remember('all_districts_list', 3600, fn() => District::orderBy('name')->get()),
            'villages' => $this->district_id ? Village::where('district_id', $this->district_id)->orderBy('name')->get() : [],
            'stepTitles' => $stepTitles,
        ])->layout('components.layouts.app');
    }
}
