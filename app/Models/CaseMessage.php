<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseMessage extends Model
{
    protected $fillable = ['complaint_id', 'sender_id', 'message', 'is_from_officer', 'read_at'];

    protected $casts = ['is_from_officer' => 'boolean', 'read_at' => 'datetime'];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function complaint()
    {
        return $this->belongsTo(Complaint::class);
    }
}
