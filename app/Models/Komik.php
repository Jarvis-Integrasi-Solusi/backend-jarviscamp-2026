<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komik extends Model
{
    /** @use HasFactory<\Database\Factories\KomikFactory> */
    use HasFactory;

    protected $fillable = [
        'judul',
        'penulis',
        'kategori_id',
        'stok',
        'status',
        'file_pdf',
    ];
}
