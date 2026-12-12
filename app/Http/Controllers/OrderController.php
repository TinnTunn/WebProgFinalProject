<?php

namespace App\Http\Controllers;

use App\Models\Store as StoreModel;
use App\Models\Menu as MenuModel;
use App\Models\Order as OrderModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function create($menu_id)
    {
        $menu = MenuModel::with('store', 'category')->findOrFail($menu_id);

        if (! $menu->isAvailable()) {
            return redirect('/')->with('error', __('messages.menu_not_available'));
        }

        return view('order.create', compact('menu'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'order_qty' => 'required|integer|min:1|max:10',
            'order_note' => 'nullable|string|max:150',
        ]);

        $order = DB::transaction(function () use ($request) {
            $menu = MenuModel::where('id', $request->menu_id)->lockForUpdate()->first();

            if (! $menu->isAvailable()) {
                throw ValidationException::withMessages([
                    'order_qty' => __('messages.menu_not_available'),
                ]);
            }

            if ($request->order_qty > $menu->stock) {
                throw ValidationException::withMessages([
                    'order_qty' => __('messages.stock_not_enough', ['stock' => $menu->stock]),
                ]);
            }

            $menu->stock = $menu->stock - $request->order_qty;
            $menu->save();

            return OrderModel::create([
                'code' => 'BS-'.strtoupper(Str::random(6)),
                'user_id' => Auth::id(),
                'menu_id' => $menu->id,
                'qty' => $request->order_qty,
                'price' => $menu->price,
                'total' => $menu->price * $request->order_qty,
                'status' => 'menunggu',
                'note' => $request->order_note,
            ]);
        });

        return redirect('/order')->with('new_code', $order->code);
    }

    public function index()
    {
        $orders = OrderModel::with('menu.store')
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('order.index', compact('orders'));
    }

    public function cancel($id)
    {
        $order = OrderModel::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if (! $this->cancelAndRestock($order)) {
            return redirect('/order')->with('error', __('messages.cannot_change_order'));
        }

        return redirect('/order')->with('success', __('messages.order_cancelled'));
    }

    public function incoming(Request $request)
    {
        $request->validate([
            'status' => 'nullable|in:menunggu,diambil,dibatalkan',
        ]);

        $store = StoreModel::where('user_id', Auth::id())->first();

        $orders = collect();
        if ($store) {
            $query = OrderModel::with('menu', 'user')
                ->whereHas('menu', function ($q) use ($store) {
                    $q->where('store_id', $store->id);
                });

            if ($request->status) {
                $query->where('status', $request->status);
            }

            $orders = $query->orderByDesc('created_at')->get();
        }

        return view('order.incoming', compact('store', 'orders'));
    }

    public function pickup($id)
    {
        $order = $this->findIncomingOrder($id);

        if ($order->status != 'menunggu') {
            return redirect('/order/incoming')->with('error', __('messages.cannot_change_order'));
        }

        $order->update(['status' => 'diambil']);

        return redirect('/order/incoming')->with('success', __('messages.order_picked', ['code' => $order->code]));
    }

    public function reject($id)
    {
        $order = $this->findIncomingOrder($id);

        if (! $this->cancelAndRestock($order)) {
            return redirect('/order/incoming')->with('error', __('messages.cannot_change_order'));
        }

        return redirect('/order/incoming')->with('success', __('messages.order_cancelled'));
    }

    private function findIncomingOrder($id)
    {
        $store = StoreModel::where('user_id', Auth::id())->first();

        return OrderModel::where('id', $id)
            ->whereHas('menu', function ($q) use ($store) {
                $q->where('store_id', $store ? $store->id : 0);
            })
            ->firstOrFail();
    }

    private function cancelAndRestock($order)
    {
        return DB::transaction(function () use ($order) {
            $order = OrderModel::where('id', $order->id)->lockForUpdate()->first();

            if ($order->status != 'menunggu') {
                return false;
            }

            $order->update(['status' => 'dibatalkan']);
            MenuModel::where('id', $order->menu_id)->increment('stock', $order->qty);

            return true;
        });
    }
}
