<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    protected $fillable = [
        'user_id',
        'valid_until',
        'status'
    ];

    protected $casts = [
        'valid_until' => 'datetime',
    ];

    /**
     * Get the user that owns the membership.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if membership is active
     */
    public function isActive()
    {
        return $this->status === 'active' && $this->valid_until >= now();
    }
}
