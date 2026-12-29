<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class AdminCategoryController extends Controller
{
    public function categories()
{
    $categories = Category::orderBy('id')->get();

    return view('admin.categories.index', compact('categories'));
}

public function createCategory()
{
    return view('admin.categories.create');
}

public function storeCategory(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255|unique:categories,name',
    ]);

    Category::create($data);

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Category added successfully.');
}
}
