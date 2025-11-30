<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index()
    {
        $pasien = \App\Models\pasien::latest()->paginate(10);
        return view('pasien_index', compact('pasien'));
    }

    public function create()
    {
        return view('pasien_create');
    }

    public function store(Request $request)
    {
    $requestData = $request->validate([
        'no_pasien' => 'required|unique:pasiens,no_pasien',
        'nama' => 'required',
        'umur' => 'required|numeric',
        'jenis_kelamin' => 'required|in:laki-laki,perempuan',
        'alamat' => 'nullable',
        // 'foto' => 'required|image|mimes:jpeg,png,jpg|max:5000',
    ]);
    $pasien = new \App\Models\Pasien(); //membuat objek kosong
    $pasien->fill($requestData); //mengisi objek dengan data yang sudah divalidasi requestData
    // $pasien->foto = $request->file('foto')->store('public'); //mengisi objek dengan pathFoto
    $pasien->save();
    return redirect()->route('pasien.index')->with('pesan', 'Data sudah disimpan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $pasien = \App\Models\pasien::findOrFail($id);
        return view('pasien_edit', compact('pasien'));
    }

    public function update(Request $request, string $id)
    {
        $pasien = \App\Models\pasien::findOrFail($id);

        $validatedData = $request->validate([
            'no_pasien' => 'required|unique:pasiens,no_pasien,' . $pasien->id,
            'nama' => 'required',
            'umur' => 'required|integer',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'alamat' => 'nullable',
            // 'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:5000',
        ]);
        $pasien->update($validatedData);
        return redirect()->route('pasien.index')->with('pesan', 'Data sudah diupdate');
    }

    public function destroy(string $id)
    {
        $pasien = \App\Models\pasien::findOrFail($id);
        $pasien->delete();
        return redirect()->route('pasien.index')->with('pesan', 'Data sudah dihapus');
    }
}
