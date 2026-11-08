<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyek extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'lokasi', 'tanggal_mulai', 'tanggal_selesai', 'status'];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function materialMasuks()
    {
        return $this->hasMany(MaterialMasuk::class);
    }

    public function materialKeluars()
    {
        return $this->hasMany(MaterialKeluar::class);
    }
}
