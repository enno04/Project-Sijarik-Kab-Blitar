<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Village;
use App\Models\District;
use Illuminate\Http\Request;

class VillageController extends Controller
{
    public function index(Request $request)
    {
        $query = Village::with('district');
        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        }
        $villages = $query->orderBy('name')->paginate(20)->withQueryString();
        $districts = District::orderBy('name')->get();
        return view('admin.villages.index', compact('villages', 'districts'));
    }

    public function create()
    {
        $districts = District::orderBy('name')->get();
        return view('admin.villages.create', compact('districts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required|string|max:255',
        ]);
        Village::create($request->only('district_id', 'name'));
        return redirect()->route('admin.villages.index')->with('success', 'Desa berhasil ditambahkan.');
    }

    public function edit(Village $village)
    {
        $districts = District::orderBy('name')->get();
        return view('admin.villages.edit', compact('village', 'districts'));
    }

    public function update(Request $request, Village $village)
    {
        $request->validate([
            'district_id' => 'required|exists:districts,id',
            'name' => 'required|string|max:255',
        ]);
        $village->update($request->only('district_id', 'name'));
        return redirect()->route('admin.villages.index')->with('success', 'Desa berhasil diperbarui.');
    }

    public function destroy(Village $village)
    {
        $village->delete();
        return back()->with('success', 'Desa berhasil dihapus.');
    }
}