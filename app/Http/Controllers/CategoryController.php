<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(Request $request)
{
    $query = Category::query();

    // Search by category name
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    $categories = $query->latest()
        ->paginate(10)
        ->withQueryString();

    return view('admin.categories.index', compact('categories'));
}

    // Store a new category
    public function store(StoreCategoryRequest $request)
    {
        $validated = $request->validated();

        Category::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    // Delete a category
   // Update category status
public function updateStatus(Request $request, Category $category)
{
    $validated = $request->validate([
        'status' => 'required|in:active,inactive',
    ]);

    $category->update([
        'status' => $validated['status'],
    ]);

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Category status updated successfully.');
}
}