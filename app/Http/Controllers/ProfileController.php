<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'profile_name' => 'required|string|max:100',
            'profile_email' => 'required|email|max:100|unique:users,email,'.$user->id,
            'profile_phone' => 'nullable|numeric|digits_between:9,15',
            'profile_address' => 'required|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $avatar = $user->avatar;
        if ($request->hasFile('profile_photo')) {
            $this->deleteAvatar($user->avatar);
            $avatar = $request->file('profile_photo')->hashName();
            $request->file('profile_photo')->move(public_path('uploads/avatar'), $avatar);
        }

        $user->update([
            'name' => $request->profile_name,
            'email' => $request->profile_email,
            'phone' => $request->profile_phone,
            'address' => $request->profile_address,
            'avatar' => $avatar,
        ]);

        return redirect('/profile')->with('success', __('messages.profile_updated'));
    }

    public function deletePhoto()
    {
        $user = Auth::user();

        $this->deleteAvatar($user->avatar);
        $user->update(['avatar' => null]);

        return redirect('/profile')->with('success', __('messages.profile_photo_removed'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|min:8|confirmed',
        ]);

        Auth::user()->update([
            'password' => $request->new_password,
        ]);

        return redirect('/profile')->with('success', __('messages.password_updated'));
    }

    private function deleteAvatar($avatar)
    {
        if ($avatar && file_exists(public_path('uploads/avatar/'.$avatar))) {
            unlink(public_path('uploads/avatar/'.$avatar));
        }
    }
}
