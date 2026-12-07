<?php

namespace App\Http\Controllers;

use App\Models\Jalur;
use App\Models\Pengiriman;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    // Menampilkan halaman publik dengan daftar jalur
    public function index()
    {
        $jalur = Jalur::all();
        return view('welcome', compact('jalur'));
    }

    // Menyimpan data pengiriman baru dari form publik
    public function buatPengiriman(Request $request)
    {
        $request->validate([
            'id_jalur'  => 'required|integer|exists:tb_jalur,id',
            'pengirim'  => 'required|string|max:50',
            'tujuan'    => 'required|string|max:100',
        ]);

        // No. resi dibuat otomatis dari timestamp
        $noResi = 'NK-' . date('Y') . '-' . str_pad(
            Pengiriman::count() + 1, 3, '0', STR_PAD_LEFT
        );

        Pengiriman::create([
            'no_resi'  => $noResi,
            'pengirim' => $request->input('pengirim'),
            'tujuan'   => $request->input('tujuan'),
            'id_jalur' => $request->input('id_jalur'),
            'status'   => 'Diproses',
            'tanggal'  => now()->toDateString(),
        ]);

        return redirect('/')->with('sukses',
            'Pengiriman berhasil didaftarkan! No. Resi Anda: ' . $noResi);
    }
}
