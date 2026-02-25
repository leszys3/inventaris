<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permohonan extends Model
{
    protected $fillable = [
        'nama_pemohon',
        'email',
        'barang',
        'keterangan',
        'status'
    ];
}
