<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JobApplicationController extends Controller
{
    /**
     * Apply for a job (public - no auth required).
     */
    public function apply(Request $request, $jobId)
    {
        $job = JobListing::find($jobId);

        if (!$job) {
            return response()->json([
                'status' => 'error',
                'message' => 'Job not found.',
            ], 404);
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'location' => 'required|string|max:255',
            'cv' => 'required|file|mimes:pdf,doc,docx,png,jpg,jpeg|max:5120',
        ]);

        // Store the CV file
        $cvPath = $request->file('cv')->store('cvs', 'public');
        $cvUrl = url('storage/' . $cvPath);

        $application = JobApplication::create([
            'job_listing_id' => $jobId,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'location' => $validated['location'],
            'cv' => $cvUrl,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Application Successfully Submitted!',
        ], 200);
    }

    /**
     * Get all applications for a specific job (business owner only).
     */
    public function getApplications(Request $request, $jobId)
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
                'message' => 'Unauthorized to view applications for this job.',
            ], 403);
        }

        $applications = $job->applications()->paginate(20);

        return response()->json([
            'data' => $applications->items() ? collect($applications->items())->map(function ($app) {
                return [
                    'job_id' => $app->job_listing_id,
                    'first_name' => $app->first_name,
                    'last_name' => $app->last_name,
                    'email' => $app->email,
                    'phone' => $app->phone,
                    'location' => $app->location,
                    'cv' => $app->cv,
                ];
            }) : [],
            'links' => [
                'first' => $applications->url(1),
                'last' => $applications->url($applications->lastPage()),
                'prev' => $applications->previousPageUrl(),
                'next' => $applications->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $applications->currentPage(),
                'from' => $applications->firstItem(),
                'last_page' => $applications->lastPage(),
                'links' => $this->formatPaginationLinks($applications),
                'path' => $applications->path(),
                'per_page' => $applications->perPage(),
                'to' => $applications->lastItem(),
                'total' => $applications->total(),
            ],
        ], 200);
    }

    /**
     * Format pagination links for the response.
     */
    private function formatPaginationLinks($paginator)
    {
        $links = [];

        // Previous link
        $links[] = [
            'url' => $paginator->previousPageUrl(),
            'label' => 'pagination.previous',
            'active' => false,
        ];

        // Page number links
        for ($i = 1; $i <= $paginator->lastPage(); $i++) {
            $links[] = [
                'url' => $paginator->url($i),
                'label' => (string) $i,
                'active' => $i === $paginator->currentPage(),
            ];
        }

        // Next link
        $links[] = [
            'url' => $paginator->nextPageUrl(),
            'label' => 'pagination.next',
            'active' => false,
        ];

        return $links;
    }
}
