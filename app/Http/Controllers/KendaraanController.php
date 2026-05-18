<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KendaraanController extends Controller
{
    public function index()
    {
        $mobil = Mobil::latest()->get();
        return view('pages.Kendaraan.index', compact('mobil'));
    }

    public function create()
    {
        return view('pages.Kendaraan.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'merk' => 'required',
            'model' => 'required',
            'plat' => 'required|unique:mobils',
            'tahun' => 'required|digits:4',
            'harga_perhari' => 'required|numeric',
            'status' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi'=> 'nullable',
            'kapasitas'=>'required',
            'transmisi'=>'required',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('mobil', 'public');
        }

        Mobil::create($data);

        return redirect()->route('kendaraan.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function show($id)
    {
        $mobil = Mobil::findOrFail($id);
        return view('pages.Kendaraan.show', compact('mobil'));
    }
    public function edit($id)
    {
        $mobil = Mobil::findOrFail($id);
        return view('pages.Kendaraan.edit', compact('mobil'));
    }
    public function update(Request $request, $id)
    {
        $mobil = Mobil::findOrFail($id);
        $request->validate([
            'merk' => 'required',
            'model' => 'required',
            'plat' => 'required|unique:mobils,plat,' . $id,
            'tahun' => 'required|digits:4',
            'harga_perhari' => 'required|numeric',
            'status' => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'deskripsi'=> 'nullable',
            'kapasitas'=>'required',
            'transmisi'=>'required',
        ]);
        $data = $request->all();
        if ($request->hasFile('gambar')) {
            if ($mobil->gambar) {
                Storage::disk('public')->delete($mobil->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('mobil', 'public');
        }
        $mobil->update($data);
        return redirect()->route('kendaraan.index')
            ->with('success', 'Data berhasil diupdate');
    }
    public function destroy($id)
    {
        $mobil = Mobil::findOrFail($id);
        if ($mobil->gambar) {
            Storage::disk('public')->delete($mobil->gambar);
        }
        $mobil->delete();
        return redirect()->route('kendaraan.index')
            ->with('success', 'Data berhasil dihapus');
    }
}