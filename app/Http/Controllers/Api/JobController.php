<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Get all job listings (public - no auth required).
     */
    public function index()
    {
        $jobs = JobListing::orderBy('created_at', 'desc')->get();

        return response()->json([
            'data' => $jobs->map(function ($job) {
                return $this->formatJobResponse($job);
            }),
        ], 200);
    }

    /**
     * Get a single job listing by ID (public).
     */
    public function show($jobId)
    {
        $job = JobListing::find($jobId);

        if (!$job) {
            return response()->json([
                'status' => 'error',
                'message' => 'Job not found.',
            ], 404);
        }

        return response()->json([
            'data' => $this->formatJobResponse($job),
        ], 200);
    }

    /**
     * Get all jobs created by the authenticated user.
     * Supports search with ?q=keyword query parameter.
     */
    public function myJobs(Request $request)
    {
        $query = $request->user()->jobListings();

        // Check if there's a search keyword
        $keyword = $request->query('q');
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhere('company', 'like', "%{$keyword}%")
                    ->orWhere('location', 'like', "%{$keyword}%")
                    ->orWhere('category', 'like', "%{$keyword}%");
            });
        }

        $jobs = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'data' => $jobs->map(function ($job) {
                return $this->formatJobResponse($job);
            }),
        ], 200);
    }

    /**
     * Search jobs by keyword (authenticated).
     */
    public function searchMyJobs(Request $request)
    {
        $keyword = $request->query('q', '');

        $jobs = $request->user()->jobListings()
            ->where(function ($query) use ($keyword) {
                $query->where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhere('company', 'like', "%{$keyword}%")
                    ->orWhere('location', 'like', "%{$keyword}%")
                    ->orWhere('category', 'like', "%{$keyword}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'data' => $jobs->map(function ($job) {
                return $this->formatJobResponse($job);
            }),
        ], 200);
    }

    /**
     * Create a new job listing.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'benefits' => 'nullable|string',
            'salary' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'work_condition' => 'required|string|max:100',
        ]);

        $job = new JobListing($validated);
        $job->user_id = $request->user()->id;
        $job->company = $request->user()->name;
        $job->company_logo = null;
        $job->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Job Successfully Created!',
            'data' => $this->formatJobResponse($job),
        ], 200);
    }

    /**
     * Update an existing job listing.
     */
    public function update(Request $request, $jobId)
    {
        $job = JobListing::find($jobId);

        if (!$job) {
            return response()->json([
                'status' => 'error',
                'message' => 'Job not found.',
            ], 404);
        }

        // Make sure the user owns this job
        if ($job->user_id !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized to update this job.',
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'location' => 'sometimes|string|max:255',
            'category' => 'sometimes|string|max:255',
            'benefits' => 'nullable|string',
            'salary' => 'sometimes|string|max:255',
            'type' => 'sometimes|string|max:100',
            'work_condition' => 'sometimes|string|max:100',
        ]);

        $job->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Job Successfully Updated!',
            'data' => $this->formatJobResponse($job->fresh()),
        ], 200);
    }

    /**
     * Delete a job listing.
     */
    public function destroy(Request $request, $jobId)
    {
        $job = JobListing::find($jobId);

        if (!$job) {
            return response()->json([
                'status' => 'error',
                'message' => 'Job not found.',
            ], 404);
        }

        // Make sure the user owns this job
        if ($job->user_id !== $request->user()->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized to delete this job.',
            ], 403);
        }

        $job->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Job Successfully Deleted!',
        ], 200);
    }

    /**
     * Format job response for consistency.
     */
    private function formatJobResponse($job)
    {
        return [
            'id' => $job->id,
            'title' => $job->title,
            'company' => $job->company,
            'company_logo' => $job->company_logo,
            'location' => $job->location,
            'category' => $job->category,
            'salary' => $job->salary,
            'description' => $job->description,
            'benefits' => $job->benefits,
            'type' => $job->type,
            'work_condition' => $job->work_condition,
            'created_at' => $job->created_at->toIso8601String(),
            'updated_at' => $job->updated_at->toIso8601String(),
        ];
    }
}
