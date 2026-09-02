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
    public $health_and_welfare = [];
    public $education_and_culture = [];
    public $special_protection = [];

    public function mount()
    {
        $this->profile['education_status'] = '';
        $this->civil_rights['has_akta'] = '';
        $this->child_participation['heard_forum'] = '';
        $this->child_friendly_public_space['is_friendly'] = '';
        $this->health_and_welfare['access_easy'] = '';
        $this->education_and_culture['feel_safe'] = '';
        $this->special_protection['feel_safe'] = '';
    }

    public function getAgeProperty()
    {
        if (!$this->dob) return 0;
        return Carbon::parse($this->dob)->age;
    }

    public function nextStep()
    {
        if ($this->validateStep()) {
            if ($this->step < $this->maxSteps) {
                $this->step++;
            }
        }
    }

    public function prevStep()
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    private function validateStep()
    {
        try {
            $rules = [];
            $messages = [
                'required' => 'Kolom ini wajib diisi.',
                'date' => 'Format tanggal tidak valid.',
                'name.required' => 'Nama lengkap wajib diisi.',
                'dob.required' => 'Tanggal lahir wajib diisi.',
                'gender.required' => 'Jenis kelamin wajib dipilih.',
                'district_id.required' => 'Kecamatan wajib dipilih.',
                'village_id.required' => 'Desa/Kelurahan wajib dipilih.',
                'profile.education_status.required' => 'Status pendidikan wajib dipilih.',
                'profile.education_type.required' => 'Jenis pendidikan wajib dipilih.',
                'profile.formal_level.required' => 'Jenjang wajib dipilih.',
                'profile.equality_program.required' => 'Program kesetaraan wajib dipilih.',
                'profile.reason_never_school.required' => 'Alasan wajib dipilih.',
                'profile.last_level.required' => 'Jenjang terakhir wajib dipilih.',
                'profile.last_class.required' => 'Kelas terakhir wajib dipilih.',
                'profile.reason_dropout.required' => 'Alasan berhenti sekolah wajib dipilih.',
                'civil_rights.has_akta.required' => 'Status akta wajib dipilih.',
                'civil_rights.id_card.required' => 'Kartu identitas wajib dipilih.',
                'civil_rights.reason_no_id.required' => 'Alasan wajib dipilih.',
                'family_environment.lives_with.required' => 'Tempat tinggal wajib dipilih.',
                'health_and_welfare.main_issue.required' => 'Isu kesehatan wajib dipilih.',
                'special_protection.unsafe_place.required' => 'Tempat tidak aman wajib dipilih.',
            ];

            if ($this->step == 1) {
                $rules = [
                    'name' => 'required',
                    'dob' => 'required|date',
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
                    } elseif ($type === 'Pendidikan Kesetaraan') {
                        $rules['profile.equality_program'] = 'required';
                    }
                } elseif ($status === 'Belum pernah bersekolah') {
                    $rules['profile.reason_never_school'] = 'required';
                } elseif ($status === 'Putus sekolah') {
                    $rules['profile.last_level'] = 'required';
                    $rules['profile.last_class'] = 'required';
                    $rules['profile.reason_dropout'] = 'required';
                }
            } elseif ($this->step == 2) {
                $rules = [
                    'civil_rights.has_akta' => 'required',
                    'civil_rights.id_card' => 'required',
                ];
                if (($this->civil_rights['id_card'] ?? '') === 'Tidak memiliki keduanya') {
                    $rules['civil_rights.reason_no_id'] = 'required';
                }
            } elseif ($this->step == 3) {
                $rules = [
                    'family_environment.lives_with' => 'required',
                ];
            } elseif ($this->step == 4) {
                $rules = [
                    'health_and_welfare.main_issue' => 'required',
                ];
            } elseif ($this->step == 5) {
                $rules = [
                    'special_protection.unsafe_place' => 'required',
                ];
            }

            if (!empty($rules)) {
                $this->validate($rules, $messages);
            }
            
            return true;

        } catch (ValidationException $e) {
            $this->dispatch('show-error', message: 'Terdapat isian wajib yang belum Anda lengkapi. Silakan periksa kembali tanda merah pada form.');
            throw $e;
        }
    }

    public function submit()
    {
        if ($this->validateStep()) {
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

            $respondent = Respondent::create([
                'name'         => $this->name,
                'dob'          => $this->dob,
                'gender'       => $this->gender,
                'district_id'  => $this->district_id,
                'village_id'   => $this->village_id,
                'age'          => $this->age,
                'session_hash' => $uniqueHash,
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
            
            $this->reset();
            $this->step = 1;
        }
    }

    public function render()
    {
        return view('livewire.questionnaire-form', [
            'districts' => District::orderBy('name')->get(),
            'villages' => $this->district_id ? Village::where('district_id', $this->district_id)->orderBy('name')->get() : [],
        ])->layout('components.layouts.app');
    }
}
