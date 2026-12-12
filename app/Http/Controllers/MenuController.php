<?php

namespace App\Http\Controllers;

use App\Models\Category as CategoryModel;
use App\Models\Menu as MenuModel;
use App\Models\Order as OrderModel;
use App\Models\Store as StoreModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    private function myStore()
    {
        return StoreModel::where('user_id', Auth::id())->first();
    }

    public function index()
    {
        $store = $this->myStore();

        if (! $store) {
            return view('menu.index', ['store' => null, 'menus' => collect()]);
        }

        $menus = MenuModel::with('category')
            ->where('store_id', $store->id)
            ->orderByDesc('created_at')
            ->get();

        return view('menu.index', compact('store', 'menus'));
    }

    public function create()
    {
        if (! $this->myStore()) {
            return redirect('/menu')->with('error', __('messages.menu_no_store'));
        }

        $categories = CategoryModel::orderBy('name')->get();

        return view('menu.create', compact('categories'));
    }

    public function process(Request $request)
    {
        $store = $this->myStore();
        if (! $store) {
            return redirect('/menu')->with('error', __('messages.menu_no_store'));
        }

        $request->validate([
            'menu_name' => 'required|string|max:100',
            'menu_category' => 'required|exists:categories,id',
            'menu_normal_price' => 'required|integer|min:1000',
            'menu_price' => 'required|integer|min:0|lt:menu_normal_price',
            'menu_stock' => 'required|integer|min:1|max:500',
            'menu_pickup_start' => 'required|date',
            'menu_pickup_end' => 'required|date|after:menu_pickup_start|after:now',
            'menu_description' => 'nullable|string|max:255',
            'menu_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photo = null;
        if ($request->hasFile('menu_photo')) {
            $photo = $request->file('menu_photo')->hashName();
            $request->file('menu_photo')->move(public_path('uploads/menu'), $photo);
        }

        MenuModel::create([
            'store_id' => $store->id,
            'category_id' => $request->menu_category,
            'name' => $request->menu_name,
            'description' => $request->menu_description,
            'normal_price' => $request->menu_normal_price,
            'price' => $request->menu_price,
            'stock' => $request->menu_stock,
            'pickup_start' => $request->menu_pickup_start,
            'pickup_end' => $request->menu_pickup_end,
            'photo' => $photo,
        ]);

        return redirect('/menu')->with('success', __('messages.saved'));
    }

    public function edit($id)
    {
        $store = $this->myStore();
        $menu = MenuModel::where('id', $id)
            ->where('store_id', $store ? $store->id : 0)
            ->firstOrFail();

        $categories = CategoryModel::orderBy('name')->get();

        return view('menu.edit', compact('menu', 'categories'));
    }

    public function update(Request $request)
    {
        $store = $this->myStore();
        $menu = MenuModel::where('id', $request->menu_id)
            ->where('store_id', $store ? $store->id : 0)
            ->firstOrFail();

        $request->validate([
            'menu_name' => 'required|string|max:100',
            'menu_category' => 'required|exists:categories,id',
            'menu_normal_price' => 'required|integer|min:1000',
            'menu_price' => 'required|integer|min:0|lt:menu_normal_price',
            'menu_stock' => 'required|integer|min:0|max:500',
            'menu_pickup_start' => 'required|date',
            'menu_pickup_end' => 'required|date|after:menu_pickup_start',
            'menu_description' => 'nullable|string|max:255',
            'menu_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photo = $menu->photo;
        if ($request->hasFile('menu_photo')) {
            $this->deletePhoto($menu->photo);
            $photo = $request->file('menu_photo')->hashName();
            $request->file('menu_photo')->move(public_path('uploads/menu'), $photo);
        }

        $menu->update([
            'category_id' => $request->menu_category,
            'name' => $request->menu_name,
            'description' => $request->menu_description,
            'normal_price' => $request->menu_normal_price,
            'price' => $request->menu_price,
            'stock' => $request->menu_stock,
            'pickup_start' => $request->menu_pickup_start,
            'pickup_end' => $request->menu_pickup_end,
            'photo' => $photo,
        ]);

        return redirect('/menu')->with('success', __('messages.updated'));
    }

    public function delete($id)
    {
        $store = $this->myStore();
        $menu = MenuModel::where('id', $id)
            ->where('store_id', $store ? $store->id : 0)
            ->firstOrFail();

        if (OrderModel::where('menu_id', $menu->id)->exists()) {
            return redirect('/menu')->with('error', __('messages.menu_has_orders'));
        }

        $this->deletePhoto($menu->photo);
        $menu->delete();

        return redirect('/menu')->with('success', __('messages.deleted'));
    }

    private function deletePhoto($photo)
    {
        if ($photo && ! str_starts_with($photo, 'seed/') && file_exists(public_path('uploads/menu/'.$photo))) {
            unlink(public_path('uploads/menu/'.$photo));
        }
    }
}
