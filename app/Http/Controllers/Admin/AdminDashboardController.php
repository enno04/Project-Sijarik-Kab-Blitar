<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Respondent;
use App\Models\District;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $total = Respondent::count();

        // Status Pendidikan
        $bersekolah  = Respondent::where(function ($q) {
            $q->where('education_status', 'like', '%bersekolah%')
              ->where('education_status', 'not like', '%belum%');
        })->count();
        $putus       = Respondent::where('education_status', 'like', '%putus%')->count();
        $belumPernah = Respondent::where('education_status', 'like', '%belum%')->count();

        $bersekolahPct  = $total > 0 ? round(($bersekolah  / $total) * 100) : 0;
        $putusPct       = $total > 0 ? round(($putus       / $total) * 100) : 0;
        $belumPernahPct = $total > 0 ? round(($belumPernah / $total) * 100) : 0;

        // Sebaran Kecamatan (top 6)
        $districts = DB::table('respondents')
            ->join('districts', 'respondents.district_id', '=', 'districts.id')
            ->select('districts.name', DB::raw('count(*) as total'))
            ->groupBy('districts.name')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $maxDistrict = $districts->max('total') ?: 1;

        // Gender
        $males   = Respondent::whereIn('gender', ['Laki-laki', 'L'])->count();
        $females = Respondent::whereIn('gender', ['Perempuan', 'P'])->count();
        $malePct   = $total > 0 ? round(($males   / $total) * 100) : 0;
        $femalePct = $total > 0 ? round(($females / $total) * 100) : 0;

        // Usia
        $ageGroups = ['10_12' => 0, '13_15' => 0, '16_18' => 0];
        foreach (Respondent::pluck('dob') as $dob) {
            $age = Carbon::parse($dob)->age;
            if ($age >= 10 && $age <= 12) $ageGroups['10_12']++;
            elseif ($age >= 13 && $age <= 15) $ageGroups['13_15']++;
            elseif ($age >= 16 && $age <= 18) $ageGroups['16_18']++;
        }
        $age10Pct = $total > 0 ? round(($ageGroups['10_12'] / $total) * 100) : 0;
        $age13Pct = $total > 0 ? round(($ageGroups['13_15'] / $total) * 100) : 0;
        $age16Pct = $total > 0 ? round(($ageGroups['16_18'] / $total) * 100) : 0;

        // Putus Sekolah: alasan
        $dropoutReasons = Respondent::whereNotNull('reason_dropout')
            ->where('reason_dropout', '!=', '')
            ->select('reason_dropout', DB::raw('count(*) as total'))
            ->groupBy('reason_dropout')
            ->orderByDesc('total')
            ->limit(4)
            ->get();

        // Metrik Aspirasi & Hak Anak
        $totalAspirations = \App\Models\Aspiration::count();
        $aktaCount = \App\Models\Aspiration::where('civil_rights->has_akta', 'Ya')->count();
        $aktaPct = $totalAspirations > 0 ? round(($aktaCount / $totalAspirations) * 100) : 0;

        $nyamanCount = \App\Models\Aspiration::whereIn('family_environment->feel_comfortable', ['Sangat nyaman', 'Nyaman', 'Ya'])->count();
        $nyamanPct = $totalAspirations > 0 ? round(($nyamanCount / $totalAspirations) * 100) : 0;

        $kekerasanCount = \App\Models\Aspiration::where('special_protection->experienced_violence', 'Ya')->count();
        $kekerasanPct = $totalAspirations > 0 ? round(($kekerasanCount / $totalAspirations) * 100) : 0;

        $recentAspirations = \App\Models\Aspiration::with('respondent.district', 'respondent.village')
            ->whereNotNull('special_protection->wishes')
            ->where('special_protection->wishes', '!=', '')
            ->latest()
            ->limit(4)
            ->get();

        // Tren Pendaftaran: 12 bulan terakhir
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $trendLabels = [];
        $trendData   = [];
        $driver = DB::getDriverName();
        if ($driver === 'sqlite') {
            $trendRaw = Respondent::select(
                    DB::raw("CAST(strftime('%Y', created_at) as integer) as y"),
                    DB::raw("CAST(strftime('%m', created_at) as integer) as m"),
                    DB::raw('COUNT(*) as total')
                )
                ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
                ->groupBy('y', 'm')
                ->orderBy('y')->orderBy('m')
                ->get()
                ->keyBy(fn($r) => $r->y . '-' . $r->m);
        } else {
            $trendRaw = Respondent::select(
                    DB::raw('YEAR(created_at) as y'),
                    DB::raw('MONTH(created_at) as m'),
                    DB::raw('COUNT(*) as total')
                )
                ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
                ->groupBy('y', 'm')
                ->orderBy('y')->orderBy('m')
                ->get()
                ->keyBy(fn($r) => $r->y . '-' . $r->m);
        }

        for ($i = 11; $i >= 0; $i--) {
            $dt  = now()->subMonths($i);
            $key = $dt->year . '-' . $dt->month;
            $trendLabels[] = $monthNames[$dt->month - 1] . ' ' . $dt->year;
            $trendData[]   = $trendRaw->has($key) ? (int) $trendRaw[$key]->total : 0;
        }

        $chartTrendLabels = json_encode($trendLabels);
        $chartTrendData   = json_encode($trendData);

        // Data chart distribusi status pendidikan
        $chartEduLabels = json_encode(['Bersekolah', 'Putus Sekolah', 'Belum Pernah']);
        $chartEduData   = json_encode([$bersekolah, $putus, $belumPernah]);

        // Data chart sebaran kecamatan
        $chartDistrictLabels = json_encode($districts->pluck('name')->map(fn($n) => 'Kec. ' . $n)->values());
        $chartDistrictData   = json_encode($districts->pluck('total')->values());

        return view('admin.dashboard', compact(
            'total', 'bersekolahPct', 'putusPct', 'belumPernahPct',
            'bersekolah', 'putus', 'belumPernah',
            'districts', 'maxDistrict',
            'malePct', 'femalePct',
            'age10Pct', 'age13Pct', 'age16Pct',
            'dropoutReasons',
            'aktaPct', 'nyamanPct', 'kekerasanPct', 'recentAspirations',
            'chartTrendLabels', 'chartTrendData',
            'chartEduLabels', 'chartEduData',
            'chartDistrictLabels', 'chartDistrictData'
        ));
    }
}
