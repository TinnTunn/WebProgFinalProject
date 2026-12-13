<?php

namespace App\Http\Controllers;

use App\Models\Store as StoreModel;
use App\Models\Order as OrderModel;
use App\Models\User as UserModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'role' => 'nullable|in:admin,penjual,pembeli',
        ]);

        $query = UserModel::orderBy('role')->orderBy('name');

        if ($request->role) {
            $query->where('role', $request->role);
        }

        $users = $query->get();

        return view('user.index', compact('users'));
    }

    public function create()
    {
        return view('user.create');
    }

    public function process(Request $request)
    {
        $request->validate([
            'user_name' => 'required|string|max:100',
            'user_email' => 'required|email|max:100|unique:users,email',
            'user_phone' => 'nullable|numeric|digits_between:9,15',
            'user_address' => 'required|string|max:255',
            'user_role' => 'required|in:admin,penjual,pembeli',
            'user_password' => 'required|min:8',
        ]);

        UserModel::create([
            'name' => $request->user_name,
            'email' => $request->user_email,
            'phone' => $request->user_phone,
            'address' => $request->user_address,
            'role' => $request->user_role,
            'password' => $request->user_password,
        ]);

        return redirect('/user')->with('success', __('messages.saved'));
    }

    public function edit($id)
    {
        $user = UserModel::findOrFail($id);

        return view('user.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = UserModel::findOrFail($request->user_id);

        $request->validate([
            'user_name' => 'required|string|max:100',
            'user_email' => 'required|email|max:100|unique:users,email,'.$user->id,
            'user_phone' => 'nullable|numeric|digits_between:9,15',
            'user_address' => 'required|string|max:255',
            'user_role' => 'required|in:admin,penjual,pembeli',
            'user_password' => 'nullable|min:8',
        ]);

        if ($user->id == Auth::id() && $request->user_role != 'admin') {
            return back()->withInput()->with('error', __('messages.cannot_change_own_role'));
        }

        $data = [
            'name' => $request->user_name,
            'email' => $request->user_email,
            'phone' => $request->user_phone,
            'address' => $request->user_address,
            'role' => $request->user_role,
        ];

        if ($request->user_password) {
            $data['password'] = $request->user_password;
        }

        $user->update($data);

        return redirect('/user')->with('success', __('messages.updated'));
    }

    public function delete($id)
    {
        $user = UserModel::findOrFail($id);

        if ($user->id == Auth::id()) {
            return redirect('/user')->with('error', __('messages.cannot_delete_self'));
        }

        if (OrderModel::where('user_id', $user->id)->exists() || StoreModel::where('user_id', $user->id)->exists()) {
            return redirect('/user')->with('error', __('messages.user_has_data'));
        }

        if ($user->avatar && file_exists(public_path('uploads/avatar/'.$user->avatar))) {
            unlink(public_path('uploads/avatar/'.$user->avatar));
        }

        $user->delete();

        return redirect('/user')->with('success', __('messages.deleted'));
    }
}
