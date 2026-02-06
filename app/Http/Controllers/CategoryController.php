<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('category.index', compact('categories'));

    }

    public function create()
    {
        return view('category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect('/categories')->with('success', 'Kategori berhasil di tambahkan');
        
    }

    public function edit(Category $category)
    { 
         return view('category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $category= Category::find($id);
        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect('/categories')->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy($id)
    {
        Category::destroy($id);
        return redirect('/categories')->with('success', 'Kategori berhasil dihapus');
    }

}

