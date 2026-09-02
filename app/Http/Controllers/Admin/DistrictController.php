<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\District;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('admin.wilayah.index', ['tab' => 'kecamatan']);
        // 
    }

    public function create()
    {
        return view('admin.districts.create');
    }

    public function store(Request $request)
    {
        $request->validate(
            ['name' => 'required|string|max:255|unique:districts,name'],
            [
                'name.required' => 'Nama kecamatan wajib diisi.',
                'name.unique' => 'Nama kecamatan ini sudah ada di sistem.',
                'name.max' => 'Nama kecamatan terlalu panjang.'
            ]
        );
        District::create(['name' => $request->name]);
        return redirect()->route('admin.wilayah.index', ['tab' => 'kecamatan'])->with('success', 'Kecamatan berhasil ditambahkan.');
    }

    public function edit(District $district)
    {
        return view('admin.districts.edit', compact('district'));
    }

    public function update(Request $request, District $district)
    {
        $request->validate(
            ['name' => 'required|string|max:255|unique:districts,name,' . $district->id],
            [
                'name.required' => 'Nama kecamatan wajib diisi.',
                'name.unique' => 'Nama kecamatan ini sudah ada di sistem.',
                'name.max' => 'Nama kecamatan terlalu panjang.'
            ]
        );
        $district->update(['name' => $request->name]);
        return redirect()->route('admin.wilayah.index', ['tab' => 'kecamatan'])->with('success', 'Kecamatan berhasil diperbarui.');
    }

    public function destroy(District $district)
    {
        $district->delete();
        return back()->with('success', 'Kecamatan berhasil dihapus.');
    }
}