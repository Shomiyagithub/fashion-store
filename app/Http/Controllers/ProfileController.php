<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user()->load('customer');
        return response()->json(['user' => $user]);
    }


    public function update(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'name'        => 'required|string|max:255',
        'email'       => 'required|email|max:255|unique:users,email,' . $user->id,
        'profile_pic' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp',
        'contact_no'  => 'nullable|string|max:255',
        'address'     => 'nullable|string|max:255',
        'language'    => 'nullable|string|in:en,de',
    ]);

    $user->update([
        'name'  => $request->name,
        'email' => $request->email,
    ]);

    if ($request->hasFile('profile_pic')) {
        if ($user->profile_pic && Storage::disk('public')->exists('uploads/' . $user->profile_pic)) {
            Storage::disk('public')->delete('uploads/' . $user->profile_pic);
        }
        $filename = time() . '.' . $request->file('profile_pic')->getClientOriginalExtension();
        $request->file('profile_pic')->storeAs('uploads', $filename, 'public');
        $user->profile_pic = $filename;
        $user->save();
    }

       $user->customer()->updateOrCreate(
         ['user_id' => $user->id],
         [
        'contact_no' => $request->contact_no,
          'address'    => $request->address,
          'language'   => $request->language ?? 'en',
         ]
  );


    return response()->json([
        'user' => $user->load('customer'),
        'message' => 'Profile updated successfully'
    ]);
}

}
