<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // No manual admin check needed here anymore —
    // the 'admin' middleware on the route group in web.php handles it.

    public function index()
    {
        $categories = Category::withCount('documents')->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        $category = Category::create($data);

        ActivityLog::log('category_created', 'a créé la catégorie "' . $category->name . '"');

        return redirect()->route('categories.index')->with('success', 'Catégorie créée.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($data);

        ActivityLog::log('category_updated', 'a modifié la catégorie "' . $category->name . '"');

        return redirect()->route('categories.index')->with('success', 'Catégorie modifiée.');
    }

    public function destroy(Category $category)
    {
        $name = $category->name;

        $category->delete();

        ActivityLog::log('category_deleted', 'a supprimé la catégorie "' . $name . '"');

        return redirect()->route('categories.index')->with('success', 'Catégorie supprimée.');
    }
}
