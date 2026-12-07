<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suspect extends Model
{
    protected $fillable = ['case_id', 'name', 'alias', 'phone', 'email', 'address', 'national_id', 'social_media', 'notes'];

    public function case()
    {
        return $this->belongsTo(CyberCase::class, 'case_id');
    }
}
