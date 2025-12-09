<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'profile_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Store photo in storage/app/public/profile_photos
        $path = $request->file('profile_photo')->store('profile_photos', 'public');

        $user = Auth::user();
        $user->profile_photo = $path;
        $user->save();

        return back()->with('success', 'Profile photo updated successfully!');
    }

    public function removePhoto()
    {
        $user = Auth::user();
        $user->profile_photo = null; // reset to default avatar
        $user->save();

        return back()->with('success', 'Profile photo removed, default avatar restored.');
    }
}
