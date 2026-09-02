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
        return redirect()->route('admin.wilayah.index', ['tab' => 'desa']);
        // 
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
        ], [
            'district_id.required' => 'Silakan pilih kecamatan terlebih dahulu.',
            'district_id.exists' => 'Kecamatan yang dipilih tidak valid.',
            'name.required' => 'Nama desa/kelurahan wajib diisi.',
            'name.max' => 'Nama desa/kelurahan terlalu panjang.'
        ]);
        Village::create($request->only('district_id', 'name'));
        return redirect()->route('admin.wilayah.index', ['tab' => 'desa'])->with('success', 'Desa berhasil ditambahkan.');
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
        ], [
            'district_id.required' => 'Silakan pilih kecamatan terlebih dahulu.',
            'district_id.exists' => 'Kecamatan yang dipilih tidak valid.',
            'name.required' => 'Nama desa/kelurahan wajib diisi.',
            'name.max' => 'Nama desa/kelurahan terlalu panjang.'
        ]);
        $village->update($request->only('district_id', 'name'));
        return redirect()->route('admin.wilayah.index', ['tab' => 'desa'])->with('success', 'Desa berhasil diperbarui.');
    }

    public function destroy(Village $village)
    {
        $village->delete();
        return back()->with('success', 'Desa berhasil dihapus.');
    }
}