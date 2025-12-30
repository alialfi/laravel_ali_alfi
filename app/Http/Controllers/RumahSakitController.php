<?php

namespace App\Http\Controllers;

use App\Models\RumahSakit;
use Illuminate\Http\Request;

class RumahSakitController extends Controller
{
    public function index()
    {
        $data = RumahSakit::all();
        return view('rumah_sakit.index', compact('data'));
    }

    public function create()
    {
        return view('rumah_sakit.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'    => 'required|string|max:150',
            'alamat'  => 'required|string',
            'email'   => 'required|email',
            'telepon' => 'required|digits_between:8,15',
        ]);

        RumahSakit::create($validated);

        return redirect('/rumah-sakit')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $rs = RumahSakit::findOrFail($id);
        return view('rumah_sakit.edit', compact('rs'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama'    => 'required|string|max:150',
            'alamat'  => 'required|string',
            'email'   => 'required|email',
            'telepon' => 'required|digits_between:8,15',
        ]);

        RumahSakit::findOrFail($id)->update($validated);

        return redirect('/rumah-sakit')
            ->with('success', 'Data berhasil diubah');
    }

    public function destroy($id)
    {
        RumahSakit::findOrFail($id)->delete();

        return response()->json(['success' => true]);
    }
}
