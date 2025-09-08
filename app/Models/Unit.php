<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
{
    use SoftDeletes, Sluggable, HasFactory;
    protected $fillable = [
        'name',
        'brand_id',
        'category_id',
        'terms_and_conditions_id',
        'slug',
        'price_per_day',
        'late_fee_amount_per_day',
        'stock',
        'is_ready',
        'description',
        'kelengkapan'
    ];

    protected $casts = [
        'kelengkapan' => 'array',
        
    ];

    public function getRouteKeyName(){
        return 'slug';
    }

    public function sluggable():array {
        return [
            'slug' => [
                'source' => 'name',
                'onUpdate' => true,
                'unique' => true
            ]
        ];
    }

    public function category(): BelongsTo{
        return $this->belongsTo(Category::class);
    }

    public function brand() : BelongsTo{
        return $this->belongsTo(Brand::class);
    }

    public function photos(): HasMany{
        return $this->hasMany(UnitPhoto::class, 'unit_id', 'id');
    }

    public function termsConditions(): BelongsTo{
        return $this->belongsTo(TermsAndConditions::class, 'terms_and_conditions_id');
    }

    public function rentItems():HasMany{
        return $this->hasMany(RentItem::class);
    }
}