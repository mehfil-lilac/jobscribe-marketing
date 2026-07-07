<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    protected $fillable = ['name', 'coordinates'];

    protected $casts = [
        'coordinates' => 'array'
    ];

    public function locations()
    {
        return $this->hasMany(Location::class);
    }
}
