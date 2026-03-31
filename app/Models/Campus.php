<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campus extends Model
{
    protected $fillable = [
        'region_id',
        'name',
        'code',
        'address',
        'contact_number',
        'email',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function campusAssignments(): HasMany
    {
        return $this->hasMany(CampusAssignment::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
