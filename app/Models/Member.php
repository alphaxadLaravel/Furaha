<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = [
        'ref_no', 'nida', 'first_name', 'middle_name', 'last_name',
        'doj', 'gender', 'phone', 'email', 'last_contribution',
        'member_status', 'account_no', 'bank_name',
    ];

    protected $casts = [
        'doj' => 'date',
        'last_contribution' => 'date',
    ];

    public function dependants(): HasMany
    {
        return $this->hasMany(Dependant::class);
    }

    public function getFullNameAttribute(): string
    {
        $parts = array_filter([$this->first_name, $this->middle_name, $this->last_name]);
        return implode(' ', $parts);
    }

    public function getInitialsAttribute(): string
    {
        $f = $this->first_name ? substr($this->first_name, 0, 1) : '';
        $l = $this->last_name ? substr($this->last_name, 0, 1) : '';
        return strtoupper($f . $l);
    }
}
