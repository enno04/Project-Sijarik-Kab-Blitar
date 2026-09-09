<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Respondent;
use App\Models\District;
use Illuminate\Http\Request;

class RespondentController extends Controller
{
    public function index(Request $request)
    {
        $query = Respondent::with('district', 'village', 'aspiration');

        // 1. Pencarian Teks Nama
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 2. Filter Wilayah Kecamatan
        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        }

        // 3. Filter Status Pendidikan
        if ($request->filled('education_status')) {
            $edu = strtolower(trim($request->education_status));
            if ($edu === 'bersekolah') {
                $query->where(function($q) {
                    $q->whereRaw('LOWER(TRIM(education_status)) = ?', ['bersekolah'])
                      ->orWhereRaw('LOWER(TRIM(education_status)) = ?', ['masih bersekolah'])
                      ->orWhereRaw('LOWER(TRIM(education_status)) = ?', ['sedang bersekolah']);
                });
            } else {
                $query->whereRaw('LOWER(TRIM(education_status)) = ?', [$edu]);
            }
        }

        // 4. Filter Preset Periode Waktu Pengisian
        if ($request->filled('period')) {
            switch ($request->period) {
                case 'today':
                    $query->whereDate('created_at', now()->today());
                    break;
                case 'yesterday':
                    $query->whereDate('created_at', now()->subDay()->toDateString());
                    break;
                case 'last_7_days':
                    $query->where('created_at', '>=', now()->subDays(7)->startOfDay());
                    break;
                case 'last_30_days':
                    $query->where('created_at', '>=', now()->subDays(30)->startOfDay());
                    break;
                case 'this_month':
                    $query->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month);
                    break;
                case 'last_month':
                    $lastMonth = now()->subMonth();
                    $query->whereYear('created_at', $lastMonth->year)->whereMonth('created_at', $lastMonth->month);
                    break;
                case 'this_year':
                    $query->whereYear('created_at', now()->year);
                    break;
            }
        }

        // 5. Filter Spesifik Tahun Kuesioner (created_at)
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        // 6. Filter Spesifik Bulan Kuesioner (created_at)
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        // 7. Filter Rentang Tanggal Pengisian (start_date & end_date)
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // 8. Filter Tahun Lahir Responden (dob)
        if ($request->filled('birth_year')) {
            $query->whereYear('dob', $request->birth_year);
        }

        // 9. Filter Kelompok Usia Responden
        if ($request->filled('age_group')) {
            $today = now()->startOfDay();
            switch ($request->age_group) {
                case 'under_6':
                    $query->whereDate('dob', '>', $today->copy()->subYears(6)->toDateString());
                    break;
                case '6_12':
                    $query->whereDate('dob', '<=', $today->copy()->subYears(6)->toDateString())
                          ->whereDate('dob', '>=', $today->copy()->subYears(12)->toDateString());
                    break;
                case '13_15':
                    $query->whereDate('dob', '<', $today->copy()->subYears(12)->toDateString())
                          ->whereDate('dob', '>=', $today->copy()->subYears(15)->toDateString());
                    break;
                case '16_18':
                    $query->whereDate('dob', '<', $today->copy()->subYears(15)->toDateString())
                          ->whereDate('dob', '>=', $today->copy()->subYears(18)->toDateString());
                    break;
            }
        }

        // 10. Fitur Pagination Per Page (10, 20, 50, 100)
        $perPage = in_array((int) $request->per_page, [10, 20, 50, 100]) ? (int) $request->per_page : 20;

        $respondents = $query->latest()->paginate($perPage)->withQueryString();
        $districts = District::orderBy('name')->get();

        // Ambil daftar tahun unik kuesioner dari database secara aman untuk MySQL & SQLite
        $driver = \Illuminate\Support\Facades\DB::getDriverName();
        if ($driver === 'sqlite') {
            $availableYears = Respondent::selectRaw("DISTINCT strftime('%Y', created_at) as year")
                ->whereNotNull('created_at')
                ->orderByDesc('year')
                ->pluck('year')
                ->map(fn($y) => (int)$y)
                ->filter()
                ->toArray();
            $availableBirthYears = Respondent::selectRaw("DISTINCT strftime('%Y', dob) as year")
                ->whereNotNull('dob')
                ->orderByDesc('year')
                ->pluck('year')
                ->map(fn($y) => (int)$y)
                ->filter()
                ->toArray();
        } else {
            $availableYears = Respondent::selectRaw("DISTINCT YEAR(created_at) as year")
                ->whereNotNull('created_at')
                ->orderByDesc('year')
                ->pluck('year')
                ->map(fn($y) => (int)$y)
                ->filter()
                ->toArray();
            $availableBirthYears = Respondent::selectRaw("DISTINCT YEAR(dob) as year")
                ->whereNotNull('dob')
                ->orderByDesc('year')
                ->pluck('year')
                ->map(fn($y) => (int)$y)
                ->filter()
                ->toArray();
        }

        if (!in_array((int) now()->year, $availableYears)) {
            array_unshift($availableYears, (int) now()->year);
        }

        return view('admin.respondents.index', compact('respondents', 'districts', 'availableYears', 'availableBirthYears'));
    }

    public function show(Respondent $respondent)
    {
        $respondent->load('district', 'village', 'aspiration');
        return view('admin.respondents.show', compact('respondent'));
    }

    public function edit(Respondent $respondent)
    {
        if (!auth()->user()?->hasRole('Super Admin')) {
            return redirect()->back()->with('error', 'Akses ditolak. Hanya Super Admin yang dapat mengubah data responden.');
        }

        $respondent->load('district', 'village');
        $districts = District::with(['villages' => function($q) {
            $q->orderBy('name');
        }])->orderBy('name')->get();

        return view('admin.respondents.edit', compact('respondent', 'districts'));
    }

    public function update(Request $request, Respondent $respondent)
    {
        if (!auth()->user()?->hasRole('Super Admin')) {
            return redirect()->back()->with('error', 'Akses ditolak. Hanya Super Admin yang dapat mengubah data responden.');
        }

        $request->validate([
            'name' => 'required|string|min:2|max:255',
            'dob' => 'required|date',
            'gender' => 'required|in:L,P,Laki-laki,Perempuan',
            'district_id' => 'required|exists:districts,id',
            'village_id' => 'required|exists:villages,id',
            'education_status' => 'required|string',
            'education_type' => 'nullable|string',
            'formal_level' => 'nullable|string',
            'school_name' => 'nullable|string|max:255',
            'non_formal_level' => 'nullable|string',
            'last_level' => 'nullable|string',
            'last_grade' => 'nullable|string',
        ], [
            'name.required' => 'Nama responden wajib diisi.',
            'dob.required' => 'Tanggal lahir wajib diisi.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'district_id.required' => 'Kecamatan wajib dipilih.',
            'village_id.required' => 'Desa/Kelurahan wajib dipilih.',
            'education_status.required' => 'Status pendidikan wajib dipilih.',
        ]);

        $gender = in_array($request->gender, ['L', 'Laki-laki']) ? 'L' : 'P';

        $respondent->update([
            'name' => $request->name,
            'dob' => $request->dob,
            'gender' => $gender,
            'district_id' => $request->district_id,
            'village_id' => $request->village_id,
            'education_status' => $request->education_status,
            'education_type' => $request->education_type,
            'formal_level' => $request->formal_level,
            'school_name' => $request->school_name,
            'non_formal_level' => $request->non_formal_level,
            'last_level' => $request->last_level,
            'last_grade' => $request->last_grade,
        ]);

        // Sinkronkan juga pada record aspirasi terkait jika ada
        if ($respondent->aspiration) {
            $aspiration = $respondent->aspiration;
            $edu = $aspiration->education_and_culture ?? [];
            $edu['profile_status'] = array_merge($edu['profile_status'] ?? [], [
                'education_status' => $request->education_status,
                'education_type' => $request->education_type,
                'formal_level' => $request->formal_level,
                'school_name' => $request->school_name,
                'equality_program' => $request->non_formal_level,
                'last_level' => $request->last_level,
                'last_class' => $request->last_grade,
            ]);
            $aspiration->update(['education_and_culture' => $edu]);
        }

        return redirect()->route('admin.respondents.index')->with('success', 'Data responden "' . $respondent->name . '" berhasil diperbarui.');
    }

    public function destroy(Respondent $respondent)
    {
        if (!auth()->user()?->hasRole('Super Admin')) {
            return redirect()->back()->with('error', 'Akses ditolak. Hanya Super Admin yang dapat menghapus data responden.');
        }

        $respondent->delete();
        return redirect()->route('admin.respondents.index')->with('success', 'Data responden berhasil dihapus.');
    }
}