<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\District;
use App\Models\Village;
use App\Models\Respondent;
use App\Models\Aspiration;

class QuestionnaireForm extends Component
{
    public $step = 1;
    public $totalSteps = 5;

    // Profil Responden
    public $name;
    public $dob;
    public $gender;
    public $district_id;
    public $village_id;
    
    // Status Pendidikan
    public $education_status; 
    public $education_type;
    public $formal_level;
    public $school_name;
    public $non_formal_level;
    public $reason_never_school;
    public $last_level;
    public $last_grade;
    public $reason_dropout;

    // Aspirasi
    public $has_akta;
    public $identity_card;
    public $reason_no_identity;
    public $importance_identity;
    public $utility_identity;
    public $ever_explained_identity;
    public $who_explained;

    public $heard_forum_anak;
    public $active_organization;
    public $organization_place;
    public $organization_field = [];
    public $organization_name;
    public $chance_to_speak;
    public $preferred_media = [];
    public $top_improvement;

    public $is_disabled;
    public $access_public_facility;
    public $facility_to_improve;

    public $villages = [];

    public function updatedDistrictId($value)
    {
        $this->villages = Village::where('district_id', $value)->get();
        $this->village_id = null;
    }

    public function nextStep()
    {
        // Tambahkan validasi per step disini jika perlu
        if ($this->step < $this->totalSteps) {
            $this->step++;
        }
    }

    public function prevStep()
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function submit()
    {
        // Mencegah duplikasi dengan mengecek kombinasi nama dan tanggal lahir
        $existing = Respondent::where('name', $this->name)->where('dob', $this->dob)->first();
        if ($existing) {
            session()->flash('error', 'Anda sudah pernah mengisi kuesioner ini.');
            return;
        }

        // Simpan Responden
        $respondent = Respondent::create([
            'name' => $this->name,
            'dob' => $this->dob,
            'gender' => $this->gender,
            'district_id' => $this->district_id,
            'village_id' => $this->village_id,
            'education_status' => $this->education_status,
            'education_type' => $this->education_type,
            'formal_level' => $this->formal_level,
            'school_name' => $this->school_name,
            'non_formal_level' => $this->non_formal_level,
            'reason_never_school' => $this->reason_never_school,
            'last_level' => $this->last_level,
            'last_grade' => $this->last_grade,
            'reason_dropout' => $this->reason_dropout,
            'session_hash' => md5($this->name . $this->dob . request()->ip())
        ]);

        // Simpan Aspirasi (Disederhanakan untuk skeleton)
        Aspiration::create([
            'respondent_id' => $respondent->id,
            'civil_rights' => [
                'has_akta' => $this->has_akta,
                'identity_card' => $this->identity_card,
                'reason_no_identity' => $this->reason_no_identity,
                'importance_identity' => $this->importance_identity,
                'utility_identity' => $this->utility_identity,
                'ever_explained_identity' => $this->ever_explained_identity,
                'who_explained' => $this->who_explained,
            ],
            'child_participation' => [
                'heard_forum_anak' => $this->heard_forum_anak,
                'active_organization' => $this->active_organization,
                'organization_place' => $this->organization_place,
                'organization_field' => $this->organization_field,
                'organization_name' => $this->organization_name,
                'chance_to_speak' => $this->chance_to_speak,
                'preferred_media' => $this->preferred_media,
                'top_improvement' => $this->top_improvement,
            ],
            'special_protection' => [
                'is_disabled' => $this->is_disabled,
                'access_public_facility' => $this->access_public_facility,
                'facility_to_improve' => $this->facility_to_improve,
            ]
        ]);

        session()->flash('success', 'Terima kasih atas partisipasi Anda!');
        $this->reset();
        $this->step = 1;
    }

    public function render()
    {
        return view('livewire.questionnaire-form', [
            'districts' => District::all()
        ]);
    }
}
