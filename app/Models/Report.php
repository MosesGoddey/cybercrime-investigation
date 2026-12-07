<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = ['report_id', 'case_id', 'generated_by'];

    public function case()
    {
        return $this->belongsTo(CyberCase::class, 'case_id');
    }

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
