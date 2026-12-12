<?php

namespace App\Http\Controllers;

use App\Models\Category as CategoryModel;
use App\Models\Menu as MenuModel;
use App\Models\Order as OrderModel;
use App\Models\Store as StoreModel;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:50',
            'category' => 'nullable|exists:categories,id',
            'area' => 'nullable|string|max:100',
            'lat' => 'nullable|numeric|between:-90,90|required_with:lng',
            'lng' => 'nullable|numeric|between:-180,180|required_with:lat',
            'radius' => 'nullable|in:1,3,5,10',
        ]);

        $query = MenuModel::with('store', 'category')
            ->where('stock', '>', 0)
            ->where('pickup_end', '>', now());

        if ($request->search) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        if ($request->area) {
            $query->whereHas('store', function ($q) use ($request) {
                $q->where('area', $request->area);
            });
        }

        $menus = $query->orderBy('pickup_end')->get();

        $hasLocation = $request->filled('lat') && $request->filled('lng');
        $radius = $request->radius ?? 5;

        if ($hasLocation) {
            foreach ($menus as $m) {
                $m->distance = $m->store->distanceTo($request->lat, $request->lng);
            }

            $menus = $menus->filter(function ($m) use ($radius) {
                return $m->distance <= $radius;
            })->sortBy('distance')->values();
        }

        $categories = CategoryModel::orderBy('name')->get();
        $areas = StoreModel::select('area')->distinct()->orderBy('area')->pluck('area');
        $savedPortions = OrderModel::where('status', 'diambil')->sum('qty');

        return view('home', compact('menus', 'categories', 'areas', 'savedPortions', 'hasLocation', 'radius'));
    }
}
