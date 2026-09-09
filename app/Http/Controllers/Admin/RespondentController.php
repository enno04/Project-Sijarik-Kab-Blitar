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

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        }
        if ($request->filled('education_status')) {
            $query->whereRaw('LOWER(TRIM(education_status)) = ?', [strtolower(trim($request->education_status))]);
        }

        $respondents = $query->latest()->paginate(20)->withQueryString();
        $districts = District::orderBy('name')->get();

        return view('admin.respondents.index', compact('respondents', 'districts'));
    }

    public function show(Respondent $respondent)
    {
        $respondent->load('district', 'village', 'aspiration');
        return view('admin.respondents.show', compact('respondent'));
    }

    public function destroy(Respondent $respondent)
    {
        $respondent->delete();
        return back()->with('success', 'Data responden berhasil dihapus.');
    }
}