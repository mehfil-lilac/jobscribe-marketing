<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'location',
        'industry',
        'lead_source',
        'phone',
        'whatsapp',
        'website',
        'address',
        'contact_person_name',
        'contact_person_phone',
        'contact_person_address',
        'status',
        'added_by',
        'franchise_id',
        'is_out_of_region'
    ];

    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    public function statusLogs()
    {
        return $this->hasMany(LeadStatusLog::class)->orderBy('created_at', 'desc');
    }

    public function franchise()
    {
        return $this->belongsTo(Franchise::class);
    }
}
