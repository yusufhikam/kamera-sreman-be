<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Rent extends Model
{
    protected $fillable = [
        'user_id',
        'start_date',
        'end_date',
        'rent_status',
        'total_price',
        'jaminan',
        'payment_status',
        'payment_method',
        'payment_proof',
        'inv_code',
        'late_fee_amount'
    ];



    public function user():BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function rentItems(): HasMany{
        return $this->hasMany(RentItem::class);
    }
}