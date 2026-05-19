<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Relationship extends Model
{
    protected $fillable = ['description', 'status'];

    public function dependants(): HasMany
    {
        return $this->hasMany(Dependant::class);
    }
}
