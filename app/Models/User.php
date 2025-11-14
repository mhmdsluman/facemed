<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'workplace',
        'country',
        'verification_document_path',
        'verification_status',
        'specialty_id',
        'job_role_id',
        'user_type',
        'bio',
        'headline',
        'profile_image',
        'cover_image',
        'language_preference',
        'xp_points',
    ];

    /**
     * Extra attributes to append when serializing.
     *
     * @var array<int, string>
     */
    protected $appends = ['profile_image_url'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Accessor: Get the full profile image URL.
     */
    protected function profileImageUrl(): Attribute
    {
        return new Attribute(
            get: fn () => $this->profile_image
                ? asset('storage/' . $this->profile_image)
                : 'https://placehold.co/400x400/E2E8F0/AAAAAA?text=Avatar',
        );
    }

    // --- Relationships ---

    public function specialty(): BelongsTo
    {
        return $this->belongsTo(Specialty::class);
    }

    public function jobRole(): BelongsTo
    {
        return $this->belongsTo(JobRole::class);
    }

    public function educations(): HasMany
    {
        return $this->hasMany(Education::class)->orderBy('start_date', 'desc');
    }

    public function workExperiences(): HasMany
    {
        return $this->hasMany(WorkExperience::class)->orderBy('start_date', 'desc');
    }

    public function certifications(): HasMany
    {
        return $this->hasMany(Certification::class)->orderBy('issue_date', 'desc');
    }

    public function skills(): HasMany
    {
        return $this->hasMany(Skill::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class)->orderBy('created_at', 'desc');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_members');
    }

    public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants');
    }

    public function jobListings(): HasMany
    {
        return $this->hasMany(JobListing::class);
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function rsvps(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_rsvps');
    }

    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class, 'user_badges');
    }

    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class);
    }

    public function connections()
    {
        return $this->hasMany(Connection::class, 'requester_id')
                    ->orWhere('addressee_id', $this->id);
    }

    // --- Helper Methods ---

    /**
     * Check if the user has a specific role.
     */
    public function hasRole(string $role): bool
    {
        return $this->roles()->where('name', $role)->exists();
    }
}
