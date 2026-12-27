<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'type', 'account_number',
        'initial_balance', 'current_balance', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}