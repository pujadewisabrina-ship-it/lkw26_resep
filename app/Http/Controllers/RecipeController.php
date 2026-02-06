<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecipeController extends Controller
{

    public function index()
    {
    $recipes = Recipe::with('category', 'user')->get();
    $categories = Category::all();

    return view('recipes.index', compact('recipes', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('recipes.create', compact('categories'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'category_id' => 'required',
            'ingredients' => 'required',
            'method' => 'required'
        ]);

        Recipe::create([
            'title' => $request->title,
            'slug' => strtolower(str_replace(' ', '-', $request->title)),
            'category_id' => $request->category_id,
            'ingredients' => $request->ingredients,
            'method' => $request->method,
            'tips' => $request->tips,
            'user_id' => Auth::id()
        ]);

        return redirect('/recipes')->with('success', 'Resep berhasil ditambahkan');
    }

    public function show($id)
    {
        $recipe = Recipe::with('category', 'user', 'comments.user')->find($id);
        return view('recipes.show', compact('recipe'));
    }


    public function edit($id)
    {
        $recipe = Recipe::find($id);
        $categories = Category::all();

        return view('recipes.edit', compact('recipe', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'category_id' => 'required',
            'ingredients' => 'required',
            'method' => 'required'
        ]);

        $recipe = Recipe::find($id);
        $recipe->update([
            'title' => $request->title,
            'slug' => strtolower(str_replace(' ', '-', $request->title)),
            'category_id' => $request->category_id,
            'ingredients' => $request->ingredients,
            'method' => $request->method,
            'tips' => $request->tips
        ]);

        return redirect('/recipes')->with('success', 'Resep berhasil diupdate');
    }

    public function destroy($id)
    {
        Recipe::destroy($id);
        return redirect('/recipes')->with('success', 'Resep berhasil dihapus');
    }
}

