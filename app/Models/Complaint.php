<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [
        'complaint_number',
        'user_id',
        'title',
        'type',
        'description',
        'amount_lost',
        'suspect_name',
        'suspect_email',
        'suspect_phone',
        'status',
        'assigned_to',
        'admin_notes',
        'case_id',
    ];

    public function complainant()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function investigator()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function evidence()
    {
        return $this->hasMany(ComplaintEvidence::class);
    }

    public function case()
    {
        return $this->belongsTo(CyberCase::class, 'case_id');
    }

    public function messages()
    {
        return $this->hasMany(CaseMessage::class)->oldest();
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'Submitted'     => 'badge-open',
            'Under Review'  => 'badge-secondary',
            'Assigned'      => 'badge-ongoing',
            'Investigating' => 'badge-ongoing',
            'Resolved'      => 'badge-closed',
            'Closed'        => 'badge-inactive',
            default         => 'badge-secondary',
        };
    }
}
