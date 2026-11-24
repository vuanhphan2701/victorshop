<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class JobPost extends Model
{
    use HasFactory;

    // Auto-load user relation to resolve avatar, but hide from JSON output
    protected $with = ['user'];

    // Expose employer_avatar as a virtual field in JSON response
    protected $appends = ['employer_avatar'];

    // Exclude the full 'user' object from JSON to prevent data leakage
    protected $hidden = ['user'];

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'category_id',
        'description',
        'requirements',
        'benefits',
        'company_name',
        'company_logo',
        'location',
        'working_time',
        'working_hours',
        'salary_range',
        'job_type',
        'experience_level',
        'vacancies',
        'status',
        'is_featured',
        'expires_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'expires_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title) . '-' . uniqid();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(JobCategory::class, 'category_id');
    }

    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class, 'job_post_id');
    }

    /**
     * Accessor: employer_avatar
     * Returns the full public URL of the recruiter's avatar.
     * Used as the display image for the job card.
     */
    public function getEmployerAvatarAttribute(): ?string
    {
        $avatar = $this->user?->avatar ?? null;

        if (!$avatar) {
            return null;
        }

        if (filter_var($avatar, FILTER_VALIDATE_URL)) {
            return $avatar;
        }

        return asset('storage/' . $avatar);
    }

    /**
     * Accessor: company_logo
     * Prioritizes the recruiter's avatar, falls back to the raw company_logo field.
     */
    public function getCompanyLogoAttribute($value): ?string
    {
        // Use the employer avatar if available
        $employerAvatar = $this->getEmployerAvatarAttribute();
        if ($employerAvatar) {
            return $employerAvatar;
        }

        // Fallback: company_logo column value
        if ($value) {
            if (filter_var($value, FILTER_VALIDATE_URL)) {
                return $value;
            }
            return asset('storage/' . $value);
        }

        return null;
    }
}
