<?php

namespace App\Http\Controllers;

use App\Models\Jalur;
use App\Models\Pengiriman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PengirimanController extends Controller
{
    // Menampilkan daftar semua pengiriman
    public function index()
    {
        $pengiriman = Pengiriman::with('jalur')->latest()->get();
        return view('pengiriman.pengiriman', compact('pengiriman'));
    }

    // Menampilkan form tambah pengiriman (admin)
    public function create()
    {
        $jalur = Jalur::all();
        return view('pengiriman.pengiriman-entry', compact('jalur'));
    }

    // Menyimpan pengiriman baru dari halaman admin
    public function store(Request $request)
    {
        $request->validate([
            'no_resi'  => 'required|string|max:20|unique:tb_pengiriman,no_resi',
            'pengirim' => 'required|string|max:50',
            'tujuan'   => 'required|string|max:100',
            'id_jalur' => 'required|integer|exists:tb_jalur,id',
            'status'   => 'required|string',
            'tanggal'  => 'required|date',
        ]);

        Pengiriman::create($request->only(
            'no_resi', 'pengirim', 'tujuan', 'id_jalur', 'status', 'tanggal'
        ));

        return redirect()->route('pengiriman.index')
                         ->with('sukses', 'Data pengiriman berhasil ditambahkan');
    }

    // Form ubah pengiriman
    public function edit($id)
    {
        $pengiriman = Pengiriman::findOrFail($id);
        $jalur      = Jalur::all();
        return view('pengiriman.pengiriman-edit', compact('pengiriman', 'jalur'));
    }

    // Simpan perubahan data pengiriman
    public function update(Request $request, $id)
    {
        $pengiriman = Pengiriman::findOrFail($id);

        $request->validate([
            'pengirim' => 'required|string|max:50',
            'tujuan'   => 'required|string|max:100',
            'id_jalur' => 'required|integer|exists:tb_jalur,id',
            'status'   => 'required|string',
            'tanggal'  => 'required|date',
        ]);

        $pengiriman->update($request->only(
            'pengirim', 'tujuan', 'id_jalur', 'status', 'tanggal'
        ));

        return redirect()->route('pengiriman.index')
                         ->with('sukses', 'Data pengiriman berhasil diubah');
    }

    // Konfirmasi hapus
    public function delete($id)
    {
        $pengiriman = Pengiriman::findOrFail($id);
        return view('pengiriman.pengiriman-hapus', compact('pengiriman'));
    }

    // Hapus data pengiriman
    public function destroy($id)
    {
        Pengiriman::findOrFail($id)->delete();
        return redirect()->route('pengiriman.index')
                         ->with('sukses', 'Data pengiriman berhasil dihapus');
    }

    // Cetak laporan PDF
    public function cetak()
    {
        $pengiriman = Pengiriman::with('jalur')->latest()->get();
        $pdf = Pdf::loadView('pengiriman.pengiriman-cetak', compact('pengiriman'))
                  ->setPaper('a4', 'landscape');
        return $pdf->download('laporan-pengiriman-nusakirim.pdf');
    }
}
