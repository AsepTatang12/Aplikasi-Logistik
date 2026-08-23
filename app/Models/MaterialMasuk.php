<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialMasuk extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_referensi', 'material_id', 'supplier_id', 'proyek_id',
        'jumlah', 'tanggal', 'keterangan', 'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
