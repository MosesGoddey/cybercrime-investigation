<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterviewRecord extends Model
{
    protected $fillable = ['case_id', 'interviewer_id', 'interviewee_name', 'interviewee_type', 'interview_date', 'location', 'summary'];

    protected $casts = ['interview_date' => 'date'];

    public function interviewer()
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }

    public function case()
    {
        return $this->belongsTo(CyberCase::class, 'case_id');
    }
}
