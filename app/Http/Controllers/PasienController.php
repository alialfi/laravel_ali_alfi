<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RumahSakit;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $rumahSakit = RumahSakit::all();

        $query = Pasien::with('rumahSakit');

        if ($request->filled('rumah_sakit_id')) {
            $query->where('rumah_sakit_id', $request->rumah_sakit_id);
        }

        $data = $query->get();

        return view('pasien.index', compact('data', 'rumahSakit'));
    }

    public function create()
    {
        $rumahSakit = RumahSakit::all();
        return view('pasien.create', compact('rumahSakit'));
    }

    public function store(Request $request)
    {

        $data = $request->validate([
            'no_rm'           => 'required|digits_between:1,20',
            'nama'            => 'required|string|max:100',
            'alamat'          => 'required|string',
            'no_telepon'      => 'required|digits_between:8,15',
            'rumah_sakit_id'  => 'required|exists:rumah_sakit,id',
        ]);

        Pasien::create($data);

        return redirect('/pasien')->with('success', 'Data pasien berhasil disimpan');
    }

    public function edit($id)
    {
        $pasien = Pasien::findOrFail($id);
        $rumahSakit = RumahSakit::all();

        return view('pasien.edit', compact('pasien','rumahSakit'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'no_rm'           => 'required|digits_between:1,20',
            'nama'            => 'required|string|max:100',
            'alamat'          => 'required|string',
            'no_telepon'      => 'required|digits_between:8,15',
            'rumah_sakit_id'  => 'required|exists:rumah_sakit,id',
        ]);

        Pasien::findOrFail($id)->update($data);

        return redirect('/pasien')->with('success', 'Data pasien berhasil diubah');
    }

    public function destroy($id)
    {
        Pasien::findOrFail($id)->delete();

        return response()->json(['success' => true]);
    }
}
