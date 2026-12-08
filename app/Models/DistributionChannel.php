<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributionChannel extends Model
{
    protected $fillable = ['name', 'fee_percent'];

    protected $casts = ['fee_percent' => 'decimal:2'];
}
