<?php

namespace App\Http\Controllers;

use App\Models\Store as StoreModel;
use App\Models\Menu as MenuModel;
use App\Models\Order as OrderModel;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'status' => 'nullable|in:menunggu,diambil,dibatalkan',
        ]);

        $totalStore = StoreModel::count();
        $activeMenus = MenuModel::where('stock', '>', 0)->where('pickup_end', '>', now())->count();

        $pickedOrders = OrderModel::with('menu')->where('status', 'diambil')->get();
        $portionsSaved = $pickedOrders->sum('qty');
        $revenue = $pickedOrders->sum('total');

        $moneySaved = 0;
        foreach ($pickedOrders as $o) {
            $moneySaved += ($o->menu->normal_price - $o->price) * $o->qty;
        }

        $query = OrderModel::with('menu.store', 'user');
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $orders = $query->orderByDesc('created_at')->get();

        return view('report.index', compact(
            'totalStore', 'activeMenus', 'portionsSaved', 'revenue', 'moneySaved', 'orders'
        ));
    }
}
