<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use SoftDeletes, Sluggable;
    protected $fillable = [
        'name',
        'slug'
        
    ];

    public function getRouteKeyName(){
        return 'slug';
    }

    // untuk membuat slug
    public function sluggable():array{
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }
}