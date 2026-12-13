<?php

namespace App\Http\Controllers;

use App\Models\Menu as MenuModel;
use App\Models\Store as StoreModel;
use App\Models\User as UserModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StoreController extends Controller
{
    public function index()
    {
        $stores = StoreModel::with('user')->withCount('menus')->orderBy('area')->orderBy('name')->get();

        return view('store.index', compact('stores'));
    }

    public function create()
    {
        $sellers = UserModel::where('role', 'penjual')->doesntHave('store')->orderBy('name')->get();

        return view('store.create', compact('sellers'));
    }

    public function process(Request $request)
    {
        $request->validate($this->rules());

        StoreModel::create([
            'user_id' => $request->store_owner,
            'name' => $request->store_name,
            'address' => $request->store_address,
            'area' => $request->store_area,
            'latitude' => $request->store_latitude,
            'longitude' => $request->store_longitude,
            'phone' => $request->store_phone,
            'description' => $request->store_description,
            'logo' => $this->uploadLogo($request),
        ]);

        return redirect('/store')->with('success', __('messages.saved'));
    }

    public function edit($id)
    {
        $store = StoreModel::findOrFail($id);

        $sellers = UserModel::where('role', 'penjual')
            ->where(function ($q) use ($store) {
                $q->doesntHave('store')->orWhere('id', $store->user_id);
            })
            ->orderBy('name')
            ->get();

        return view('store.edit', compact('store', 'sellers'));
    }

    public function update(Request $request)
    {
        $store = StoreModel::findOrFail($request->store_id);

        $request->validate($this->rules($store->id));

        $logo = $store->logo;
        if ($request->hasFile('store_logo')) {
            $this->deleteLogo($store->logo);
            $logo = $this->uploadLogo($request);
        }

        $store->update([
            'user_id' => $request->store_owner,
            'name' => $request->store_name,
            'address' => $request->store_address,
            'area' => $request->store_area,
            'latitude' => $request->store_latitude,
            'longitude' => $request->store_longitude,
            'phone' => $request->store_phone,
            'description' => $request->store_description,
            'logo' => $logo,
        ]);

        return redirect('/store')->with('success', __('messages.updated'));
    }

    public function delete($id)
    {
        $store = StoreModel::findOrFail($id);

        if (MenuModel::where('store_id', $store->id)->exists()) {
            return redirect('/store')->with('error', __('messages.store_has_menus'));
        }

        $this->deleteLogo($store->logo);
        $store->delete();

        return redirect('/store')->with('success', __('messages.deleted'));
    }

    private function rules($ignoreId = null)
    {
        return [
            'store_name' => 'required|string|max:100',
            'store_address' => 'required|string|max:255',
            'store_area' => 'required|string|max:100',
            'store_latitude' => 'required|numeric|between:-90,90',
            'store_longitude' => 'required|numeric|between:-180,180',
            'store_owner' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'penjual'),
                Rule::unique('stores', 'user_id')->ignore($ignoreId),
            ],
            'store_phone' => 'nullable|numeric|digits_between:9,15',
            'store_description' => 'nullable|string|max:255',
            'store_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ];
    }

    private function uploadLogo(Request $request)
    {
        if (! $request->hasFile('store_logo')) {
            return null;
        }

        $logo = $request->file('store_logo')->hashName();
        $request->file('store_logo')->move(public_path('uploads/store'), $logo);

        return $logo;
    }

    private function deleteLogo($logo)
    {
        if ($logo && ! str_starts_with($logo, 'seed/') && file_exists(public_path('uploads/store/'.$logo))) {
            unlink(public_path('uploads/store/'.$logo));
        }
    }
}
