<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Franchise extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'whatsapp', 'address', 'region_id', 'desired_region',
        'is_active', 'onboarding_status', 'photo', 'agreement_document', 
        'terms_accepted_at'
    ];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}
