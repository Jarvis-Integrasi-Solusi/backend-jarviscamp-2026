<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKomikRequest;
use App\Http\Requests\UpdateKomikRequest;
use App\Http\Resources\KomikResource;
use App\Models\Komik;

class KomikController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return KomikResource::collection(Komik::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKomikRequest $request)
    {
        $data = $request->safe()->except('file_pdf');

        if ($request->hasFile('file_pdf')) {
            $data['file_pdf'] = $request->file('file_pdf')->store('komiks', 'public');
        }

        $komik = Komik::create($data)->refresh();

        return new KomikResource($komik);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $komik = Komik::findOrFail($id);

        return new KomikResource($komik);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateKomikRequest $request, string $id)
    {
        $komik = Komik::findOrFail($id);

        $data = $request->safe()->except('file_pdf');

        if ($request->hasFile('file_pdf')) {
            $data['file_pdf'] = $request->file('file_pdf')->store('komiks', 'public');
        }

        $komik->update($data);

        return new KomikResource($komik);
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
