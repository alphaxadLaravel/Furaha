<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dependant extends Model
{
    protected $fillable = ['ref_no', 'dep_name', 'member_id', 'relationship_id', 'status'];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function relationship(): BelongsTo
    {
        return $this->belongsTo(Relationship::class);
    }
}
