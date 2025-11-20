<?php

namespace App\Http\Controllers;
use Illuminate\View\View; // Add this line
use App\Models\Job; // Ensure this is the correct model import
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class JobController extends Controller
{
    // @desc   Show all jobs
    // @route  GET /jobs
    public function index(): View
{
    $jobs = Job::all();
    return view('jobs/index')->with('jobs', $jobs);
}

    // @desc   Show create job form
    // @route  GET /jobs/create
    public function create()
    {
        return view('jobs.create');
    }

    // @desc   Store a new job
    // @route  POST /jobs
    public function store(Request $request): RedirectResponse
{
    $title = $request->input('title');
    $description = $request->input('description');

    Job::create([
        'title' => $title,
        'description' => $description
    ]);

    return redirect()->route('jobs.index');
}

    // @desc   Show a single job
    // @route  GET /jobs/{id}
    public function show(Job $job): View
    {
        return view('jobs.show', compact('job'));
    }

    // @desc   Show the form for editing a job
    // @route  GET /jobs/{id}/edit
    public function edit(string $id)
    {
         return "Edit job $id";
    }

    // @desc   Update a job
    // @route  PUT /jobs/{id}
    public function update(Request $request, string $id)
    {
         return "Update job $id";
    }

    // @desc  Delete a job
    // @route DELETE /jobs/{id}
    public function destroy(string $id)
    {
          return "Delete job $id";
    }
}

