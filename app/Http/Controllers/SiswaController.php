<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Menampilkan daftar semua siswa
     */
    public function index()
    {
        $siswa = Siswa::orderBy('nama', 'asc')->get(); // urutkan berdasarkan nama
        return view('siswa.index', compact('siswa'));
    }

    /**
     * Form tambah siswa
     */
    public function create()
    {
        return view('siswa.create');
    }

    /**
     * Simpan siswa baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nis'           => 'required|unique:siswa,nis',
            'nama'          => 'required|min:3|max:64',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'required|max:255',
            'umur'          => 'required|integer|min:5|max:30',
            'tempat_lahir'  => 'required|max:64',
            'tanggal_lahir' => 'required|date',
            'no_telp'       => 'nullable|regex:/^[0-9\-\+\s\(\)]+$/|max:20',
        ], [
            'nis.required'           => 'NIS harus diisi.',
            'nis.unique'             => 'NIS sudah terdaftar, silakan gunakan yang lain.',
            'nama.required'          => 'Nama siswa harus diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin harus diisi.',
            'alamat.required'        => 'Alamat harus diisi.',
            'umur.required'          => 'Umur harus diisi.',
            'umur.integer'           => 'Umur harus berupa angka.',
            'tempat_lahir.required'  => 'Tempat lahir harus diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi.',
            'no_telp.regex'          => 'Nomor telepon hanya boleh angka dan simbol + - ( ) spasi.',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    /**
     * Detail siswa
     */
    public function show($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.show', compact('siswa'));
    }

    /**
     * Form edit siswa
     */
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    /**
     * Update data siswa
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nis'           => 'required|unique:siswa,nis,' . $id,
            'nama'          => 'required|min:3|max:64',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat'        => 'required|max:255',
            'umur'          => 'required|integer|min:5|max:30',
            'tempat_lahir'  => 'required|max:64',
            'tanggal_lahir' => 'required|date',
            'no_telp'       => 'nullable|regex:/^[0-9\-\+\s\(\)]+$/|max:20',
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Hapus siswa
     */
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
