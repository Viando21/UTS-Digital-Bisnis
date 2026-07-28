<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    protected $fillable = [
        'organization_id', 'amount', 'bank_name',
        'account_number', 'account_name', 'status', 'notes'
    ];

    protected $casts = [
        'amount' => 'integer',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
