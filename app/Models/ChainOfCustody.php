<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChainOfCustody extends Model
{
    protected $table = 'chain_of_custody';

    protected $fillable = ['evidence_id', 'officer_id', 'action', 'transferred_to', 'notes'];

    public function evidence()
    {
        return $this->belongsTo(Evidence::class);
    }

    public function officer()
    {
        return $this->belongsTo(User::class, 'officer_id');
    }
}
