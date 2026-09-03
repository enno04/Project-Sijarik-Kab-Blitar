<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\District;
use Illuminate\Http\Request;

class AspirationController extends Controller
{
    public function index(Request $request)
    {
        $query = Aspiration::with('respondent.district', 'respondent.village');

        if ($request->filled('search')) {
            $query->whereHas('respondent', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'));
        }

        if ($request->filled('district_id')) {
            $query->whereHas('respondent', fn($q) => $q->where('district_id', $request->district_id));
        }

        if ($request->filled('has_akta')) {
            $query->where('civil_rights->has_akta', $request->has_akta);
        }

        $aspirations = $query->latest()->paginate(20)->withQueryString();
        $districts = District::orderBy('name')->get();

        return view('admin.aspirations.index', compact('aspirations', 'districts'));
    }

    public function show(Aspiration $aspiration)
    {
        $aspiration->load('respondent.district', 'respondent.village');
        $respondent = $aspiration->respondent;
        return view('admin.aspirations.show', compact('aspiration', 'respondent'));
    }

    public function destroy(Aspiration $aspiration)
    {
        $aspiration->delete();
        return back()->with('success', 'Data aspirasi berhasil dihapus.');
    }
}