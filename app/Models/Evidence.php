<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evidence extends Model
{
    protected $fillable = ['evidence_id', 'case_id', 'type', 'description', 'file_path', 'file_name', 'sha256_hash', 'uploaded_by'];

    public function case()
    {
        return $this->belongsTo(CyberCase::class, 'case_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function custodyLog()
    {
        return $this->hasMany(ChainOfCustody::class, 'evidence_id')->latest();
    }
}
