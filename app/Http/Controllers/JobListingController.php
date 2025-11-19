<?php
namespace App\Http\Controllers;
use App\Models\JobListing;
use Illuminate\Http\Request;

class JobListingController extends Controller
{
    public function index()
{
    $jobs = JobListing::all();
    return view('job_listings.index', compact('jobs'));
}

    public function create()
    {
        return view('job_listings.create');
    }

   public function store(Request $request)
{
    JobListing::create([
        'title' => $request->title,
        'description' => $request->description,
    ]);

    return redirect('/job-listings');
}
}

