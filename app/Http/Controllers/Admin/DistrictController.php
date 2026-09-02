<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\District;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    public function index()
    {
        $districts = District::withCount('villages')->orderBy('name')->paginate(20);
        return view('admin.districts.index', compact('districts'));
    }

    public function create()
    {
        return view('admin.districts.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:districts,name']);
        District::create(['name' => $request->name]);
        return redirect()->route('admin.districts.index')->with('success', 'Kecamatan berhasil ditambahkan.');
    }

    public function edit(District $district)
    {
        return view('admin.districts.edit', compact('district'));
    }

    public function update(Request $request, District $district)
    {
        $request->validate(['name' => 'required|string|max:255|unique:districts,name,' . $district->id]);
        $district->update(['name' => $request->name]);
        return redirect()->route('admin.districts.index')->with('success', 'Kecamatan berhasil diperbarui.');
    }

    public function destroy(District $district)
    {
        $district->delete();
        return back()->with('success', 'Kecamatan berhasil dihapus.');
    }
}