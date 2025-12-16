<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function jobs(): BelongsToMany
    {
        return $this->belongsToMany(
            Job::class,      // the model you want to connect to
            'job_listing_tag',      // pivot table name
            'tag_id',               // tag ID column in pivot table
            'job_listing_id'        // job listing ID column in pivot table
        );
    }
}
