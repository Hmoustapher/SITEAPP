<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Job extends Model
{
    use HasFactory;
    protected $table = 'job_listings';
    protected $fillable = ['title', 'salary']; // important for Job::create()
    public function employer()
    {
        return $this->belongsTo(Employer::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            Tag::class,
            'job_listing_tag',   // pivot table
            'job_listing_id',    // foreign key in pivot
            'tag_id'             // related key in pivot
        );
    }

}
