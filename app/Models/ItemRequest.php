<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemRequest extends Model
{
    protected $fillable = [
        'item_id',
        'nama',
        'nrp',
        'jabatan',
        'no_telp',
        'email',
        'jumlah',
        'alasan',
        'lama_pinjam',
        'status'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
