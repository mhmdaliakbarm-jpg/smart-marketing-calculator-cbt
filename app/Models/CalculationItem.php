<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalculationItem extends Model
{
    protected $fillable = ['calculation_id', 'type', 'amount'];

    protected $casts = ['amount' => 'float'];

    public const LABELS = [
        'bahan_baku'  => 'Bahan baku',
        'kemasan'     => 'Kemasan & label',
        'tenaga_kerja' => 'Upah tenaga kerja',
        'overhead'    => 'Overhead',
    ];

    public function calculation()
    {
        return $this->belongsTo(Calculation::class);
    }

    public function getLabelAttribute(): string
    {
        return self::LABELS[$this->type] ?? $this->type;
    }
}
