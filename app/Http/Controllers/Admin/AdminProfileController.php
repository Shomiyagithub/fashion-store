<?php

    namespace App\Http\Controllers\Admin;

    use App\Http\Controllers\Controller;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Storage;

    class AdminProfileController extends Controller
    {
        // Remove the constructor, middleware will be defined in api.php
        // public function __construct()
        // {
        //     $this->middleware(['auth:sanctum', 'role:admin']);
        // }

        public function show(Request $request)
        {
            $admin = $request->user();
            return response()->json(['admin' => $admin]);
        }

        public function update(Request $request)
        {
            $admin = $request->user();

            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $admin->id,
                'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);

            $admin->name = $request->name;
            $admin->email = $request->email;

            if ($request->hasFile('profile_pic')) {
                if ($admin->profile_pic && Storage::disk('public')->exists($admin->profile_pic)) {
                    Storage::disk('public')->delete($admin->profile_pic);
                }
                $admin->profile_pic = $request->file('profile_pic')->store('admin_profiles', 'public');
            }

            $admin->save();

            return response()->json([
                'admin' => $admin,
                'message' => 'Admin profile updated successfully'
            ]);
        }
    }
    