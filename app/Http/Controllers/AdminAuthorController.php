<?php

namespace App\Http\Controllers;

use App\Models\Auther;
use Illuminate\Http\Request;

class AdminAuthorController extends Controller
{
    public function authors()
{
    $authors = Auther::all();

    return view('admin.authors.index', compact('authors'));
}
public function createAuthor()
{
    return view('admin.authors.create');
}

public function storeAuthor(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255|unique:authers,name',
    ]);

    Auther::create($data);

    return redirect()
        ->route('admin.authors.index')
        ->with('success', 'Author added successfully.');
}
}
