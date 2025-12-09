<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WinnerController extends Controller
{
    // Return winners
    public function index()
    {
        $categories = Category::with(['nominees' => function ($query) {
            $query->withCount(['votes as votes_count' => function ($subQuery) {
                $subQuery->whereColumn('votes.category_id', 'category_nominee.category_id');
            }])
            ->orderBy('votes_count', 'desc');
        }])->get();

        $winners = [];

        foreach ($categories as $category) {
            $topNominee = $category->nominees->sortByDesc('votes_count')->first();

            if ($topNominee && $topNominee->votes_count > 0) {
                $winners[] = [
                    'categoryId' => $category->id,
                    'categoryTitle' => $category->name,
                    'winnerName' => $topNominee->name,
                    'icon' => $category->icon ?? '🏆',
                    'nomineeId' => $topNominee->id,
                    'votesCount' => $topNominee->votes_count,
                    'description' => $category->description ?? '',
                ];
            }
        }

        return response()->json([
            'success' => true,
            'winners' => $winners,
            'total_winners' => count($winners),
        ]);
    }
}
