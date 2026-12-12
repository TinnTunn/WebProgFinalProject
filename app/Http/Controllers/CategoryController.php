<?php

namespace App\Http\Controllers;

use App\Models\Category as CategoryModel;
use App\Models\Menu as MenuModel;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = CategoryModel::withCount('menus')->orderBy('name')->get();

        return view('category.index', compact('categories'));
    }

    public function create()
    {
        return view('category.create');
    }

    public function process(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:50|unique:categories,name',
        ]);

        CategoryModel::create([
            'name' => $request->category_name,
        ]);

        return redirect('/category')->with('success', __('messages.saved'));
    }

    public function edit($id)
    {
        $category = CategoryModel::findOrFail($id);

        return view('category.edit', compact('category'));
    }

    public function update(Request $request)
    {
        $category = CategoryModel::findOrFail($request->category_id);

        $request->validate([
            'category_name' => 'required|string|max:50|unique:categories,name,'.$category->id,
        ]);

        $category->update([
            'name' => $request->category_name,
        ]);

        return redirect('/category')->with('success', __('messages.updated'));
    }

    public function delete($id)
    {
        $category = CategoryModel::findOrFail($id);

        if (MenuModel::where('category_id', $category->id)->exists()) {
            return redirect('/category')->with('error', __('messages.category_has_menus'));
        }

        $category->delete();

        return redirect('/category')->with('success', __('messages.deleted'));
    }
}
