<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Return all categories
    public function index()
    {
        //$categories = Category::all();
        $categories = Category::take(5)->get();

        return response()->json($categories);
    }

    // Return a specific category by ID
    public function show($id)
    {
        $category = Category::find($id);
        if ($category) {
            return response()->json($category);
        } else {
            return response()->json(['error' => 'Category not found'], 404);
        }
    }

    public function getNominees($categoryId)
    {
        $category = Category::find($categoryId);

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $nominees = $category->nominees;

        return response()->json($nominees);
    }
}
