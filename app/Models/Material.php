<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_material', 'nama', 'kategori_material_id',
        'satuan', 'stok', 'stok_minimum', 'harga', 'deskripsi',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriMaterial::class, 'kategori_material_id');
    }

    public function materialMasuks()
    {
        return $this->hasMany(MaterialMasuk::class);
    }

    public function materialKeluars()
    {
        return $this->hasMany(MaterialKeluar::class);
    }

    public function scopeMenipis($query)
    {
        return $query->whereColumn('stok', '<=', 'stok_minimum');
    }

    public function getIsMenipisAttribute(): bool
    {
        return $this->stok <= $this->stok_minimum;
    }
}
