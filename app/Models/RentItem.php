<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class RentItem extends Model
{
    protected $fillable = [
        'rent_id',
        'unit_id',
        'unit_name',
        'unit_type',
        'price',
    ];


    public function rent():BelongsTo{
        return $this->belongsTo(Rent::class);
    }

    public function unit(): BelongsTo{
        return $this->belongsTo(Unit::class);
    }
}