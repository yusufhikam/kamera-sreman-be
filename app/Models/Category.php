<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{

    use SoftDeletes, Sluggable;

    protected $table = 'categories';
    protected $fillable =[
        'name',
        'slug',
        'parent_id'
    ];

    public function getRouteKeyName(){
        return 'slug';
    }

    // for slug
    public function sluggable(): array{
        return [
            'slug' => [
                'source' => 'name',
                'unique' => true,
                'onUpdate' => true
            ]
        ];
    }

    public function parent(): BelongsTo{
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany{
        return $this->hasMany(Category::class, 'parent_id');
    }
    
    public function units():HasMany{
        return $this->hasMany(Unit::class);
    }
}