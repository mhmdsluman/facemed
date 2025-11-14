<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Badge extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'icon',      // path or icon name
        'xp_value',  // optional XP value awarded by badge
        'criteria',  // optional JSON describing how to earn the badge
    ];

    protected $casts = [
        'xp_value' => 'integer',
        'criteria' => 'array',
    ];

    /**
     * Users that have this badge.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_badges')->withTimestamps();
    }
}
