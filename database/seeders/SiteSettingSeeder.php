<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SiteSetting;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'hero_title', 'type' => 'string', 'value' => 'Suaramu menentukan masa depan Blitar!'],
            ['key' => 'hero_subtitle', 'type' => 'text', 'value' => 'Website Kuesioner Aspirasi Anak resmi dari Bappeda Kabupaten Blitar. Ayo sampaikan kebutuhanmu untuk pembangunan daerah yang lebih baik.'],
                                                                        ['key' => 'questionnaire_status', 'type' => 'boolean', 'value' => 'true'],
            ['key' => 'questionnaire_deadline', 'type' => 'datetime', 'value' => null],
            ['key' => 'contact_email', 'type' => 'string', 'value' => 'bappeda@blitarkab.go.id'],
            ['key' => 'contact_phone', 'type' => 'string', 'value' => '+62 9999-9999-9999'],
            ['key' => 'show_contact', 'type' => 'boolean', 'value' => 'true'],
            ['key' => 'footer_text', 'type' => 'string', 'value' => 'Pemerintah Kabupaten Blitar'],
            
            // Toggles
            ['key' => 'show_fokus', 'type' => 'boolean', 'value' => 'true'],
            ['key' => 'show_latar_belakang', 'type' => 'boolean', 'value' => 'true'],
            ['key' => 'show_alur', 'type' => 'boolean', 'value' => 'true'],
            
            // Hero
            ['key' => 'hero_title', 'type' => 'text', 'value' => 'Bantu rancang ulang <br> <span class="text-[#1E715B] italic font-serif">Masa Depan</span> untuk <br> Kabupaten Blitar'],
            ['key' => 'hero_subtitle', 'type' => 'text', 'value' => 'SI JARIK adalah wadah khusus untuk mendengarkan suara anak usia 10-18 tahun. Ceritakan pengalamanmu tentang sekolah, keluarga, kesehatan, hingga ruang bermain yang ramah anak.'],
            
            // Fokus Hak Anak
            ['key' => 'fokus_01_title', 'type' => 'string', 'value' => 'Pemenuhan Hak Anak'],
            ['key' => 'fokus_01_desc', 'type' => 'text', 'value' => 'Kami ingin memastikan setiap anak memiliki hak identitas (Akta Kelahiran), hak untuk berpartisipasi dan didengar pendapatnya, serta mendapatkan fasilitas pendidikan yang aman dan nyaman.'],
            ['key' => 'fokus_02_title', 'type' => 'string', 'value' => 'Perlindungan & Kesejahteraan'],
            ['key' => 'fokus_02_desc', 'type' => 'text', 'value' => 'Menjaring masukan secara langsung terkait isu kesehatan anak, pola asuh di lingkungan keluarga, pencegahan perkawinan dini, dan keamanan ruang publik maupun aktivitas di internet.'],
            
            // Latar Belakang
            ['key' => 'latar_belakang_title', 'type' => 'string', 'value' => 'Latar Belakang Penjaringan'],
            ['key' => 'latar_belakang_1', 'type' => 'text', 'value' => 'Pentingnya mendengar langsung suara dan partisipasi anak-anak dari 22 kecamatan di seluruh Kabupaten Blitar.'],
            ['key' => 'latar_belakang_2', 'type' => 'text', 'value' => 'Mengidentifikasi kendala nyata terkait akses pendidikan, angka putus sekolah, dan kurangnya ruang bermain yang aman.'],
            ['key' => 'latar_belakang_3', 'type' => 'text', 'value' => 'Mengevaluasi jangkauan program hak perlindungan sipil, kesejahteraan mental, dan pencegahan kekerasan/perundungan pada anak.'],
            
            // Alur Kuesioner
            ['key' => 'alur_01_title', 'type' => 'string', 'value' => 'Ceritakan Profilmu'],
            ['key' => 'alur_01_desc', 'type' => 'text', 'value' => 'Sistem akan meminta data dasar seperti asal kecamatan dan desa, usia, serta status sekolahmu saat ini (bersekolah, putus sekolah, atau belum sekolah).'],
            ['key' => 'alur_02_title', 'type' => 'string', 'value' => 'Bagikan Pengalamanmu'],
            ['key' => 'alur_02_desc', 'type' => 'text', 'value' => 'Jawab dengan jujur tentang keseharianmu. Apakah kamu merasa aman di internet? Apakah ada fasilitas bermain di sekitarmu? Semua pertanyaan didesain sesuai hak-hak anak.'],
            ['key' => 'alur_03_title', 'type' => 'string', 'value' => 'Evaluasi Pemerintah'],
            ['key' => 'alur_03_desc', 'type' => 'text', 'value' => 'Hasil survei akan digunakan oleh Bappeda Kabupaten Blitar sebagai rujukan kuat dalam merancang program pembangunan daerah di masa mendatang.'],
            
            // CTA / Siap Membagikan Ceritamu
                        ['key' => 'cta_desc', 'type' => 'text', 'value' => 'Luangkan sekitar 5-10 menit saja. Ingat, tidak ada jawaban yang salah. Jawabanmu dijaga kerahasiaannya dengan sangat aman oleh sistem.'],
            ['key' => 'cta_attention', 'type' => 'text', 'value' => 'Kuesioner ini dibuat agar Bappeda bisa mendengarkan langsung permasalahan yang dialami anak di rumah, sekolah, maupun di lingkungan masyarakat. Sistem Jaring Aspirasi Anak ini ditujukan semata-mata untuk merancang kebijakan daerah yang benar-benar ramah anak.'],
            ['key' => 'cta_badge_1', 'type' => 'string', 'value' => 'Hanya 5 Menit'],
            ['key' => 'cta_badge_2', 'type' => 'string', 'value' => 'Kerahasiaan Data Terjamin'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::set($setting['key'], $setting['value'], $setting['type']);
        }
    }
}
