<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriMaterial extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'deskripsi'];

    public function materials()
    {
        return $this->hasMany(Material::class);
    }
}
