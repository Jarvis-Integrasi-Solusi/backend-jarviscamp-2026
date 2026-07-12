<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKomikRequest;
use App\Http\Requests\UpdateKomikRequest;
use App\Http\Resources\KomikResource;
use App\Models\Komik;
use App\Services\KomikService;
use App\Traits\ApiResponse;

class KomikController extends Controller
{
    use ApiResponse;

    public function __construct(protected KomikService $komikService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $komiks = $this->komikService->index();

        return $this->success(KomikResource::collection($komiks), 'Daftar komik berhasil diambil.');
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

        $komik = $this->komikService->store($data);

        return $this->success(new KomikResource($komik), 'Komik berhasil ditambahkan.', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $komik = Komik::with('kategori')->findOrFail($id);

        return $this->success(new KomikResource($komik), 'Detail komik berhasil diambil.');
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

        return $this->success(new KomikResource($komik->fresh('kategori')), 'Komik berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $komik = Komik::findOrFail($id);
        $komik->delete();

        return $this->success(null, 'Komik berhasil dihapus.');
    }
}
