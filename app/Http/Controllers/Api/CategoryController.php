<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('surveys')->get();
        return response()->json(compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'color' => 'nullable|string',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'color' => $request->color ?? '#6366f1',
        ]);

        return response()->json(['category' => $category, 'message' => 'Category created successfully!'], 201);
    }

    public function destroy(Category $category)
    {
        $category->surveys()->update(['category_id' => null]);
        $category->delete();
        return response()->json(['message' => 'Category deleted successfully.']);
    }
}
