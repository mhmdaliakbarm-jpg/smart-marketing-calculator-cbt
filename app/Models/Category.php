<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description'];

    // Relasi: satu kategori dipakai banyak perhitungan
    public function calculations()
    {
        return $this->hasMany(Calculation::class);
    }
}
