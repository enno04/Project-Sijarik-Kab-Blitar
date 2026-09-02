<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Village;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    public function index(Request $request)
    {
        // --- 1. DISTRICTS (KECAMATAN) ---
        $dq = District::withCount('villages');
        if ($request->filled('d_search')) {
            $dq->where('name', 'like', '%' . $request->d_search . '%');
        }
        $d_sort = $request->get('d_sort', 'name_asc');
        if ($d_sort == 'newest') {
            $dq->orderBy('created_at', 'desc');
        } elseif ($d_sort == 'oldest') {
            $dq->orderBy('created_at', 'asc');
        } else {
            $dq->orderBy('name', 'asc');
        }
        $districts = $dq->paginate(15, ['*'], 'd_page')->withQueryString();

        // --- 2. VILLAGES (DESA) ---
        $vq = Village::with('district');
        if ($request->filled('v_district_id')) {
            $vq->where('district_id', $request->v_district_id);
        }
        if ($request->filled('v_search')) {
            $vq->where('name', 'like', '%' . $request->v_search . '%');
        }
        $v_sort = $request->get('v_sort', 'name_asc');
        if ($v_sort == 'newest') {
            $vq->orderBy('created_at', 'desc');
        } elseif ($v_sort == 'oldest') {
            $vq->orderBy('created_at', 'asc');
        } else {
            $vq->orderBy('name', 'asc');
        }
        $villages = $vq->paginate(15, ['*'], 'v_page')->withQueryString();

        $allDistricts = District::orderBy('name')->get();

        return view('admin.wilayah.index', compact('districts', 'villages', 'allDistricts'));
    }
}
