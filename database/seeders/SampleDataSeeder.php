<?php

namespace Database\Seeders;

use App\Models\Aspiration;
use App\Models\District;
use App\Models\Respondent;
use App\Models\Village;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $districts = District::all();
        if ($districts->isEmpty()) {
            return;
        }

        $names = [
            ['Aisyah Putri Rahayu', 'Perempuan', 15, 'SMPN 1 Wlingi'],
            ['Bima Arya Pratama', 'Laki-laki', 16, 'SMAN 1 Kanigoro'],
            ['Citra Dewi Lestari', 'Perempuan', 14, 'SMPN 2 Srengat'],
            ['Dimas Wahyu Saputra', 'Laki-laki', 17, 'SMKN 1 Blitar'],
            ['Eka Nur Azizah', 'Perempuan', 13, 'MTsN 1 Blitar'],
            ['Fajar Hidayatullah', 'Laki-laki', 18, 'SMAN 1 Talun'],
            ['Gita Permata Sari', 'Perempuan', 15, 'SMPN 1 Garum'],
            ['Hafizh Arkananta', 'Laki-laki', 12, 'SDN Kanigoro 01'],
        ];

        foreach ($names as $index => [$name, $gender, $age, $school]) {
            $district = $districts[$index % $districts->count()];
            $village = Village::where('district_id', $district->id)->first() ?? Village::first();

            $respondent = Respondent::create([
                'name' => $name,
                'gender' => $gender,
                'dob' => Carbon::now()->subYears($age)->format('Y-m-d'),
                'education_status' => 'Masih Bersekolah',
                'education_type' => 'Formal',
                'formal_level' => $age <= 12 ? 'SD' : ($age <= 15 ? 'SMP' : 'SMA'),
                'school_name' => $school,
                'district_id' => $district->id,
                'village_id' => $village?->id,
                'created_at' => Carbon::now()->subHours(rand(1, 48)),
            ]);

            Aspiration::create([
                'respondent_id' => $respondent->id,
                'civil_rights' => ['Kemudahan pembuatan KIA (Kartu Identitas Anak)', 'Akses informasi ramah anak'],
                'child_participation' => ['Pelibatan forum anak dalam Musrenbang', 'Wadah aspirasi kreatif remaja'],
                'family_environment' => ['Ruang konseling keluarga di desa'],
                'early_marriage_prevention' => ['Sosialisasi bahaya pernikahan dini'],
                'child_friendly_public_space' => ['Taman bermain desa bebas asap rokok', 'Zona aman penyeberangan sekolah'],
                'health_and_welfare' => ['Posyandu remaja aktif', 'Edukasi gizi seimbang dan pencegahan anemia'],
                'education_and_culture' => ['Bantuan beasiswa bagi siswa kurang mampu', 'Fasilitas internet & buku di perpustakaan desa'],
                'special_protection' => ['Pendampingan bagi anak berkebutuhan khusus', 'Pusat pengaduan anti-bullying'],
                'created_at' => $respondent->created_at,
            ]);
        }
    }
}
