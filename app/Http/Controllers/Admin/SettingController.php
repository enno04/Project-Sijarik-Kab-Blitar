<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403);
        }

        $settings = [
            'questionnaire_status' => SiteSetting::get('questionnaire_status', true),
                        'questionnaire_deadline' => SiteSetting::get('questionnaire_deadline'),
            
            'hero_title' => SiteSetting::get('hero_title', 'Bantu rancang ulang <br> <span class="text-[#1E715B] italic font-serif">Masa Depan</span> untuk <br> Kabupaten Blitar'),
            'hero_subtitle' => SiteSetting::get('hero_subtitle', 'SI JARIK adalah wadah khusus untuk mendengarkan suara anak usia 10-18 tahun. Ceritakan pengalamanmu tentang sekolah, keluarga, kesehatan, hingga ruang bermain yang ramah anak.'),
            'contact_email' => SiteSetting::get('contact_email'),
            'contact_phone' => SiteSetting::get('contact_phone'),
                        'show_contact' => SiteSetting::get('show_contact', true),
            'show_fokus' => SiteSetting::get('show_fokus', true),
            'show_latar_belakang' => SiteSetting::get('show_latar_belakang', true),
            'show_alur' => SiteSetting::get('show_alur', false),
                                    'footer_text' => SiteSetting::get('footer_text'),
            
            'fokus_01_title' => SiteSetting::get('fokus_01_title', 'Pemenuhan Hak Anak'),
            'fokus_01_desc' => SiteSetting::get('fokus_01_desc', 'Kami ingin memastikan setiap anak memiliki hak identitas, hak berpartisipasi, serta pendidikan yang aman.'),
            'fokus_02_title' => SiteSetting::get('fokus_02_title', 'Perlindungan & Kesejahteraan'),
            'fokus_02_desc' => SiteSetting::get('fokus_02_desc', 'Menjaring masukan secara langsung terkait isu kesehatan anak, pola asuh, dan keamanan ruang publik.'),
            
            'latar_belakang_title' => SiteSetting::get('latar_belakang_title', 'Latar Belakang Penjaringan'),
            'latar_belakang_1' => SiteSetting::get('latar_belakang_1', 'Pentingnya mendengar langsung suara dan partisipasi anak-anak dari 22 kecamatan.'),
            'latar_belakang_2' => SiteSetting::get('latar_belakang_2', 'Mengidentifikasi kendala nyata terkait akses pendidikan dan kurangnya ruang bermain yang aman.'),
            'latar_belakang_3' => SiteSetting::get('latar_belakang_3', 'Mengevaluasi jangkauan program hak perlindungan sipil dan pencegahan kekerasan pada anak.'),
            
            'alur_01_title' => SiteSetting::get('alur_01_title', 'Ceritakan Profilmu'),
            'alur_01_desc' => SiteSetting::get('alur_01_desc', 'Sistem akan meminta data dasar seperti asal kecamatan dan desa, usia, serta status sekolahmu saat ini.'),
            'alur_02_title' => SiteSetting::get('alur_02_title', 'Bagikan Pengalamanmu'),
            'alur_02_desc' => SiteSetting::get('alur_02_desc', 'Jawab dengan jujur tentang keseharianmu. Semua pertanyaan didesain sesuai hak-hak anak.'),
                        'alur_03_title' => SiteSetting::get('alur_03_title', 'Evaluasi Pemerintah'),
            'alur_03_desc' => SiteSetting::get('alur_03_desc', 'Hasil survei akan digunakan oleh Bappeda sebagai rujukan kuat dalam merancang program pembangunan daerah.'),
            
                        'cta_desc' => SiteSetting::get('cta_desc', 'Luangkan sekitar 5-10 menit saja. Ingat, tidak ada jawaban yang salah. Jawabanmu dijaga kerahasiaannya dengan sangat aman oleh sistem.'),
            'cta_attention' => SiteSetting::get('cta_attention', 'Kuesioner ini dibuat agar Bappeda bisa mendengarkan langsung permasalahan yang dialami anak di rumah, sekolah, maupun di lingkungan masyarakat.'),
            'cta_badge_1' => SiteSetting::get('cta_badge_1', 'Hanya 5 Menit'),
            'cta_badge_2' => SiteSetting::get('cta_badge_2', 'Kerahasiaan Data Terjamin'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->hasRole('Super Admin')) {
            abort(403);
        }

        $request->validate([
            'questionnaire_status' => 'required|boolean',
                        'questionnaire_deadline' => 'nullable|date',
            
            'hero_title' => 'required|string',
            'hero_subtitle' => 'required|string|max:400',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string',
                                                'show_contact' => 'required|boolean',
            'show_fokus' => 'required|boolean',
            'show_latar_belakang' => 'required|boolean',
            'show_alur' => 'required|boolean',
            'footer_text' => 'required|string',
            
            'fokus_01_title' => 'required|string|max:100',
            'fokus_01_desc' => 'required|string|max:400',
            'fokus_02_title' => 'required|string|max:100',
            'fokus_02_desc' => 'required|string|max:400',
            
            'latar_belakang_title' => 'required|string|max:150',
            'latar_belakang_1' => 'required|string|max:400',
            'latar_belakang_2' => 'required|string|max:400',
            'latar_belakang_3' => 'required|string|max:400',
            
            'alur_01_title' => 'required|string|max:100',
            'alur_01_desc' => 'required|string|max:300',
            'alur_02_title' => 'required|string|max:100',
            'alur_02_desc' => 'required|string|max:300',
                        'alur_03_title' => 'required|string|max:100',
            'alur_03_desc' => 'required|string|max:300',
            
                        'cta_desc' => 'required|string|max:300',
            'cta_attention' => 'required|string|max:400',
            'cta_badge_1' => 'required|string|max:50',
            'cta_badge_2' => 'required|string|max:50',
        ]);

                SiteSetting::set('questionnaire_status', $request->questionnaire_status, 'boolean');
        SiteSetting::set('questionnaire_deadline', $request->questionnaire_deadline, 'datetime');
        
        SiteSetting::set('hero_title', $request->hero_title, 'text');
        SiteSetting::set('hero_subtitle', $request->hero_subtitle, 'text');
        SiteSetting::set('contact_email', $request->contact_email, 'string');
        SiteSetting::set('contact_phone', $request->contact_phone, 'string');
                                SiteSetting::set('show_contact', $request->show_contact, 'boolean');
        SiteSetting::set('show_fokus', $request->show_fokus, 'boolean');
        SiteSetting::set('show_latar_belakang', $request->show_latar_belakang, 'boolean');
        SiteSetting::set('show_alur', $request->show_alur, 'boolean');
        SiteSetting::set('footer_text', $request->footer_text, 'string');
        
        SiteSetting::set('fokus_01_title', $request->fokus_01_title, 'string');
        SiteSetting::set('fokus_01_desc', $request->fokus_01_desc, 'text');
        SiteSetting::set('fokus_02_title', $request->fokus_02_title, 'string');
        SiteSetting::set('fokus_02_desc', $request->fokus_02_desc, 'text');
        
        SiteSetting::set('latar_belakang_title', $request->latar_belakang_title, 'string');
        SiteSetting::set('latar_belakang_1', $request->latar_belakang_1, 'text');
        SiteSetting::set('latar_belakang_2', $request->latar_belakang_2, 'text');
        SiteSetting::set('latar_belakang_3', $request->latar_belakang_3, 'text');
        
        SiteSetting::set('alur_01_title', $request->alur_01_title, 'string');
        SiteSetting::set('alur_01_desc', $request->alur_01_desc, 'text');
        SiteSetting::set('alur_02_title', $request->alur_02_title, 'string');
        SiteSetting::set('alur_02_desc', $request->alur_02_desc, 'text');
                SiteSetting::set('alur_03_title', $request->alur_03_title, 'string');
        SiteSetting::set('alur_03_desc', $request->alur_03_desc, 'text');
        
                SiteSetting::set('cta_desc', $request->cta_desc, 'text');
        SiteSetting::set('cta_attention', $request->cta_attention, 'text');
        SiteSetting::set('cta_badge_1', $request->cta_badge_1, 'string');
        SiteSetting::set('cta_badge_2', $request->cta_badge_2, 'string');

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
