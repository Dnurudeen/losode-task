<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class JobListing extends Model
{
    use HasFactory;

    // Use custom string ID instead of auto-increment
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'user_id',
        'title',
        'company',
        'company_logo',
        'location',
        'category',
        'salary',
        'description',
        'benefits',
        'type',
        'work_condition',
    ];

    /**
     * Generate a unique job ID when creating a new job.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($job) {
            if (empty($job->id)) {
                // Generate ID like FJB-313157-TN
                $randomNum = rand(100000, 999999);
                $suffix = strtoupper(Str::random(2));
                $job->id = "FJB-{$randomNum}-{$suffix}";
            }
        });
    }

    /**
     * Get the user who created this job listing.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all applications for this job.
     */
    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
