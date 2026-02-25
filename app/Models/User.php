<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'pangkat',
        'nrp',      // ✅ tambah (kalau kamu pakai NRP)
        'role'
    ];

    /**
     * Relasi: User punya banyak Barang
     * Pastikan tabel barangs punya kolom user_id
     */
    public function barangs()
    {
        return $this->hasMany(\App\Models\Barang::class, 'user_id');
    }

    /**
     * The attributes that should be hidden.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}