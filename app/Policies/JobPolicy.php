<?php

namespace App\Policies;

use App\Models\Job;
use App\Models\User;

class JobPolicy
{
    /**
     * Determine if the user can edit the job.
     * Only employees of the employer that owns the job can edit it.
     */
    public function update(User $user, Job $job): bool
    {
        // Check if user is an employee of the employer
        return $user->employers->contains($job->employer_id);
    }

    /**
     * Determine if the user can delete the job.
     */
    public function delete(User $user, Job $job): bool
    {
        // Check if user is an employee of the employer
        return $user->employers->contains($job->employer_id);
    }

    /**
     * Determine if the user can create jobs for an employer.
     */
    public function create(User $user, Employer $employer): bool
    {
        // Check if user is an employee of the employer
        return $user->employers->contains($employer->id);
    }
}
