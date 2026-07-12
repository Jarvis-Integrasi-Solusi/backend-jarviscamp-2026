<?php

namespace App\Services;

use App\Models\Komik;
use Illuminate\Database\Eloquent\Collection;

class KomikService
{
    public function index(): Collection
    {
        return Komik::with('kategori')->get();
    }

    public function store(array $data): Komik
    {
        return Komik::create($data)->refresh()->load('kategori');
    }
}
