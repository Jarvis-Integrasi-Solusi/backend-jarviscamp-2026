<?php

namespace App\Http\Controllers;

use App\Models\Komik;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => ['required', 'integer', 'exists:anggota,id'],
            'komik_id' => ['required', 'integer', 'exists:komiks,id'],
            'tanggal_pinjam' => ['required', 'date'],
        ]);

        $komik = Komik::findOrFail($data['komik_id']);

        if ($komik->stok < 1) {
            throw new \Exception('Stok komik habis');
        }

        $peminjaman = DB::transaction(function () use ($data, $komik) {
            $peminjaman = Peminjaman::create([
                'anggota_id' => $data['anggota_id'],
                'komik_id' => $data['komik_id'],
                'tanggal_pinjam' => $data['tanggal_pinjam'],
                'status' => 'dipinjam',
            ]);

            $komik->decrement('stok');

            return $peminjaman;
        });

        return response()->json($peminjaman->fresh(), 201);
    }
}
