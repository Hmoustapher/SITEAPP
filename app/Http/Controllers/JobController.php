<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Employer;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class JobController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $jobs = Job::with('employer')
            ->latest()
            ->simplePaginate(3);
        return view(
            'jobs.index',
            ['jobs' => $jobs]
        );
    }

    public function create()
    {
        // Get user's employers
        $user = auth()->user();
        $employers = $user ? $user->employers : collect();
        return view('jobs.create', ['employers' => $employers]);
    }

    public function store()
    {
        request()->validate([
            'title' => ['required', 'min:3'],
            'salary' => ['required', 'numeric'],
            'employer_id' => ['required', 'exists:employers,id'],
        ]);

        $employer = Employer::findOrFail(request('employer_id'));

        // Authorize: user must be an employee of this employer
        $this->authorize('create', $employer);

        $job = Job::create([
            'title' => request('title'),
            'salary' => request('salary'),
            'employer_id' => $employer->id,
        ]);

        return redirect()->route('jobs.index')->with('success', 'Job created successfully!');
    }

    public function show(Job $job)
    {
        return view('jobs.show', ['job' => $job]);
    }

   public function edit(Job $job)
{
    // Authorize: user must be an employee of the employer
    $this->authorize('edit', $job);

    $user = auth()->user();
    $employers = $user ? $user->employers : collect();
    return view('jobs.edit', ['job' => $job, 'employers' => $employers]);
}
    public function update(Job $job)
    {
        // Authorize: user must be an employee of the employer
        $this->authorize('edit', $job);

        request()->validate([
            'title' => ['required', 'min:3'],
            'salary' => ['required', 'numeric']
        ]);

        $job->update([
            'title' => request('title'),
            'salary' => request('salary')
        ]);

        return redirect()->route('jobs.show', $job->id);
    }

        request()->validate([
            'title' => ['required', 'min:3'],
            'salary' => ['required', 'numeric']
        ]);

        $job->update([
            'title' => request('title'),
            'salary' => request('salary')
        ]);

        return redirect()->route('jobs.show', $job->id);
    }

    public function destroy(Job $job)
    {
        // Authorize: user must be an employee of the employer
        $this->authorize('delete', $job);

        $job->delete();
        return redirect()->route('jobs.index');
    }
}

