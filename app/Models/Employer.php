<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
    /** @use HasFactory<\Database\Factories\EmployerFactory> */
    use HasFactory;
    // Allow mass assignment
    protected $fillable = ['name', 'user_id']; // add other columns if needed: ['name','email','website','logo']

    // Owner of the employer (original creator)
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Employees of this employer
    public function employees()
    {
        return $this->belongsToMany(User::class, 'employer_user');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }
}

