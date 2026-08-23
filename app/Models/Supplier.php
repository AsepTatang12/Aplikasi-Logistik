<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'kontak_person', 'telepon', 'email', 'alamat'];

    public function materialMasuks()
    {
        return $this->hasMany(MaterialMasuk::class);
    }
}
