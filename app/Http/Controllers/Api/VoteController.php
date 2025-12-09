<?php

namespace App\Http\Controllers\Api;

use App\Models\Vote;
use App\Models\Voter;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VoteController extends Controller
{
    // Store a vote
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string',
            'votes' => 'required|array',
            'votes.*' => 'nullable|exists:nominees,id',
        ]);

        // Find the voter using the username and team name
        $voter = Voter::where('name', $validatedData['name'])
            ->first();

        // Check if the voter exists
        if (!$voter) {
            return response()->json(['error' => 'Invalid voters name.'], 400);
        }

        $savedVotes = 0;
        $skippedVotes = 0;

        // Loop through each category vote
        foreach ($validatedData['votes'] as $categoryId => $nomineeId) {
            if (!$nomineeId) {
                continue; // Skip empty selections
            }

            // Check if the voter or the IP address has already voted in this category
            $existingVote = Vote::where(function ($query) use ($voter, $categoryId, $request) {
                $query->where('voter_id', $voter->id)
                    ->orWhere('ip_address', $request->ip());
            })
                ->where('category_id', $categoryId)
                ->exists();

            if ($existingVote) {
                $skippedVotes++;
                continue;
            }

            // Create the vote
            Vote::create([
                'voter_id' => $voter->id,
                'ip_address' => $request->ip(),
                'nominee_id' => $nomineeId,
                'category_id' => $categoryId,
            ]);

            $savedVotes++;
        }

        // Check if no votes were saved
        if ($savedVotes === 0 || empty($savedVotes)) {
            return response()->json(['error' => 'Sorry, you have already voted in all categories.'], 400);
        }

        // Return response with saved and skipped counts
        return response()->json([
            'success' => 'Your votes have been submitted successfully!',
            'savedVotes' => $savedVotes,
            'skippedVotes' => $skippedVotes
        ]);
    }

    // Get all votes (Admin endpoint)
    public function showVotes(Request $request)
    {
        $votes = Vote::with('nominee', 'category')
            ->when($request->category_id, function ($query) use ($request) {
                return $query->where('category_id', $request->category_id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($votes);
    }
}
