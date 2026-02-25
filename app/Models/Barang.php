<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nama',
        'kode',
        'kategori',
        'pemilik',
        'jabatan',
        'kondisi',
        'status',
        'gambar'
    ];
}
