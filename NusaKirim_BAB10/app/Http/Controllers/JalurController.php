<?php

namespace App\Http\Controllers;

use App\Models\Jalur;
use Illuminate\Http\Request;

class JalurController extends Controller
{
    // Menampilkan daftar semua jalur pengiriman
    public function index()
    {
        $jalur = Jalur::all();
        return view('jalur.jalur', compact('jalur'));
    }

    // Menampilkan form tambah jalur
    public function create()
    {
        return view('jalur.jalur-entry');
    }

    // Menyimpan data jalur baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama_jalur' => 'required|string|max:50',
            'tarif'      => 'required|integer|min:1',
            'deskripsi'  => 'required|string',
            'foto'       => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload foto ke folder public/img_jalur
        $foto = $request->file('foto');
        $namaFoto = uniqid() . '.' . $foto->getClientOriginalExtension();
        $foto->move(public_path('img_jalur'), $namaFoto);

        Jalur::create([
            'nama_jalur' => $request->nama_jalur,
            'tarif'      => $request->tarif,
            'deskripsi'  => $request->deskripsi,
            'foto'       => $namaFoto,
        ]);

        return redirect()->route('jalur.index')
                         ->with('sukses', 'Data jalur berhasil ditambahkan');
    }

    // Menampilkan form ubah jalur
    public function edit($id)
    {
        $jalur = Jalur::findOrFail($id);
        return view('jalur.jalur-edit', compact('jalur'));
    }

    // Menyimpan perubahan data jalur
    public function update(Request $request, $id)
    {
        $jalur = Jalur::findOrFail($id);

        $request->validate([
            'nama_jalur' => 'required|string|max:50',
            'tarif'      => 'required|integer|min:1',
            'deskripsi'  => 'required|string',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'nama_jalur' => $request->nama_jalur,
            'tarif'      => $request->tarif,
            'deskripsi'  => $request->deskripsi,
        ];

        // Ganti foto hanya jika admin memilih file baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            $fotoLama = public_path('img_jalur/' . $jalur->foto);
            if (file_exists($fotoLama)) {
                unlink($fotoLama);
            }

            $foto = $request->file('foto');
            $namaFoto = uniqid() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('img_jalur'), $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $jalur->update($data);

        return redirect()->route('jalur.index')
                         ->with('sukses', 'Data jalur berhasil diubah');
    }

    // Menampilkan konfirmasi hapus jalur
    public function delete($id)
    {
        $jalur = Jalur::findOrFail($id);
        return view('jalur.jalur-hapus', compact('jalur'));
    }

    // Menghapus data jalur dari database
    public function destroy($id)
    {
        $jalur = Jalur::findOrFail($id);

        // Hapus file foto dari folder public/img_jalur
        $fotoPath = public_path('img_jalur/' . $jalur->foto);
        if (file_exists($fotoPath)) {
            unlink($fotoPath);
        }

        $jalur->delete();

        return redirect()->route('jalur.index')
                         ->with('sukses', 'Data jalur berhasil dihapus');
    }
}
