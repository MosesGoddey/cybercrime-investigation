<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CyberCase extends Model
{
    protected $table = 'cases';

    protected $fillable = ['case_number', 'title', 'type', 'status', 'assigned_to', 'date_reported', 'description'];

    public function notes()
    {
        return $this->hasMany(InvestigationNote::class, 'case_id')->latest();
    }

    public function interviews()
    {
        return $this->hasMany(InterviewRecord::class, 'case_id')->latest();
    }

    public function suspects()
    {
        return $this->hasMany(Suspect::class, 'case_id')->latest();
    }

    public function sourceComplaint()
    {
        return $this->hasOne(Complaint::class, 'case_id');
    }

    protected $casts = ['date_reported' => 'date'];

    public function assignedInvestigator()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function evidence()
    {
        return $this->hasMany(Evidence::class, 'case_id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'case_id');
    }
}
