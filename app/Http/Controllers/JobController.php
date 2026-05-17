<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{

    public function index()
    {
        $jobs = Job::all();
        return view('jobs', ['jobs' => $jobs]);

    }

    public function show(string $id)
    {
        $job = Job::find((int) $id);

        if (!$job) {
            abort(404);
        }

        return view('job-detail', compact('job'));
    }
}