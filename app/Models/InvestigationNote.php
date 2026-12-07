<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvestigationNote extends Model
{
    protected $fillable = ['case_id', 'author_id', 'content'];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function case()
    {
        return $this->belongsTo(CyberCase::class, 'case_id');
    }
}
