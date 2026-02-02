<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Employer;

class JobController extends Controller
{
    //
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
        return view('jobs.create');
    }

    public function store()
    {
        request()->validate([
            'title' => ['required', 'min:3'],
            'salary' => ['required', 'numeric'],
        ]);

        // Create default employer if none exists
        $employer = Employer::firstOrCreate(['name' => 'Your Company']);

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
        return view('jobs.edit', ['job' => $job]);
    }

    public function update(Job $job)
    {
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
        $job->delete();
        return redirect()->route('jobs.index');
    }


}
