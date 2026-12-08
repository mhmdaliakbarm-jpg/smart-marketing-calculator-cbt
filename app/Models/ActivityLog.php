<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Baris log ditulis oleh TRIGGER database, bukan oleh kode PHP.
 * Model ini hanya untuk membaca.
 */
class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'calculation_id', 'action', 'description'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
