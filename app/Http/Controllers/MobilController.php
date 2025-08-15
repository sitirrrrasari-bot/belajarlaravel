<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    public function index()
    {
        $mobil = Mobil::all();
        return view('mobil.index', compact('mobil'));
    }

    public function create()
    {
        return view('mobil.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id'           => 'required|unique:mobil,id',
            'merek'        => 'required|string|max:16',
            'tipe'         => 'required|string|max:32',
            'warna'        => 'required|string|max:16',
            'jumlah_roda'  => 'required|integer',
            'nomor_mesin'  => 'required|string|max:64',
            'gambar'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $gambarName = null;
        if ($request->hasFile('gambar')) {
            $gambarName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/mobil'), $gambarName);
        }

        Mobil::create([
            'id'           => $request->id,
            'merek'        => $request->merek,
            'tipe'         => $request->tipe,
            'warna'        => $request->warna,
            'jumlah_roda'  => $request->jumlah_roda,
            'nomor_mesin'  => $request->nomor_mesin,
            'gambar'       => $gambarName,
        ]);

        return redirect()->route('mobil.index')->with('success', 'Data mobil berhasil ditambahkan');
    }

    public function show($id)
    {
        $mobil = Mobil::findOrFail($id);
        return view('mobil.show', compact('mobil'));
    }

    public function edit($id)
    {
        $mobil = Mobil::findOrFail($id);
        return view('mobil.edit', compact('mobil'));
    }

    public function update(Request $request, $id)
    {
        $mobil = Mobil::findOrFail($id);

        $request->validate([
            'merek'        => 'required|string|max:16',
            'tipe'         => 'required|string|max:32',
            'warna'        => 'required|string|max:16',
            'jumlah_roda'  => 'required|integer',
            'nomor_mesin'  => 'required|string|max:64',
            'gambar'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload gambar baru jika ada
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($mobil->gambar && file_exists(public_path('uploads/mobil/' . $mobil->gambar))) {
                unlink(public_path('uploads/mobil/' . $mobil->gambar));
            }

            $gambarName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/mobil'), $gambarName);
            $mobil->gambar = $gambarName;
        }

        $mobil->merek        = $request->merek;
        $mobil->tipe         = $request->tipe;
        $mobil->warna        = $request->warna;
        $mobil->jumlah_roda  = $request->jumlah_roda;
        $mobil->nomor_mesin  = $request->nomor_mesin;
        $mobil->save();

        return redirect()->route('mobil.index')->with('success', 'Data mobil berhasil diupdate');
    }

    public function destroy($id)
    {
        $mobil = Mobil::findOrFail($id);

        // Hapus gambar jika ada
        if ($mobil->gambar && file_exists(public_path('uploads/mobil/' . $mobil->gambar))) {
            unlink(public_path('uploads/mobil/' . $mobil->gambar));
        }

        $mobil->delete();

        return redirect()->route('mobil.index')->with('success', 'Data mobil berhasil dihapus');
    }
}
