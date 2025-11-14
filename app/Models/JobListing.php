<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobListing extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'title', 'company_name', 'location', 'description', 'employment_type', 'status'];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
    public function applications(): HasMany {
        return $this->hasMany(JobApplication::class);
    }
}
