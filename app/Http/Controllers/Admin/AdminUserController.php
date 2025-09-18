<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserController extends Controller
{

    public function index()
    {
        $admins = User::role(['admin', 'super admin'])->with('roles')->get();
        return response()->json($admins);
    }

  // app/Http/Controllers/Admin/AdminUserController.php

public function store(Request $request)
{
    $validated = $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
        // Update validation to accept an array of roles.
        'roles'    => 'required|array',
        'roles.*'  => 'required|string|in:admin,super admin', // Validates each item in the array
    ]);

    $user = User::create([
        'name'     => $validated['name'],
        'email'    => $validated['email'],
        'password' => Hash::make($validated['password']),
    ]);


    $user->assignRole($validated['roles']);

    return response()->json([
        'message' => 'Admin created successfully',
        'user'    => $user->load('roles'),
    ], 201);
}
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->hasRole('customer')) {
            return response()->json(['error' => 'Cannot delete customer'], 403);
        }

        $user->delete();

        return response()->json(['message' => 'Admin deleted successfully']);
    }
}
