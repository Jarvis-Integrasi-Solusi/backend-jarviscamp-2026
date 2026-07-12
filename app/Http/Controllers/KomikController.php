<?php

namespace App\Http\Controllers;

use App\Models\Komik;
use Illuminate\Http\Request;

class KomikController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Komik::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $komik = Komik::create($request->only([
            'judul',
            'penulis',
            'kategori_id',
            'stok',
            'status',
            'file_pdf',
        ]));

        return response()->json($komik, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $komik = Komik::findOrFail($id);

        return response()->json($komik);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $komik = Komik::findOrFail($id);
        $komik->update($request->only([
            'judul',
            'penulis',
            'kategori_id',
            'stok',
            'status',
            'file_pdf',
        ]));

        return response()->json($komik);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $komik = Komik::findOrFail($id);
        $komik->delete();

        return response()->json(null, 204);
    }
}
