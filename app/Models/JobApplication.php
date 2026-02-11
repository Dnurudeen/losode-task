<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class JobApplication extends Model
{
    use HasFactory;

    // Use custom string ID instead of auto-increment
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'job_listing_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'location',
        'cv',
    ];

    /**
     * Generate a unique application ID when creating.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($application) {
            if (empty($application->id)) {
                // Generate ID like FJA-026069-FA
                $randomNum = rand(100000, 999999);
                $suffix = strtoupper(Str::random(2));
                $application->id = "FJA-{$randomNum}-{$suffix}";
            }
        });
    }

    /**
     * Get the job listing this application belongs to.
     */
    public function jobListing()
    {
        return $this->belongsTo(JobListing::class);
    }
}
