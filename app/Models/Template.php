<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',         // nama template (wajib agar bisa tampil)
        'tipe_desain',  // kategori
        'type',         // jenis (misal: frame)
        'path',         // lokasi file di storage
    ];
}
