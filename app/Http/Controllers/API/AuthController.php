<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'language' => 'nullable|string|max:50',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        if (isset($data['language'])) {
            $user->customer()->create([
                'language' => $data['language'],
            ]);
        }

        // Assign default role
        $user->assignRole('customer');

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user->load('customer'),
            'roles' => $user->getRoleNames(),
            'token' => $token,
            'redirect' => 'login',
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        $roles = $user->getRoleNames()->toArray();

        $isAdmin = collect($roles)->contains(fn($role) => str_contains(strtolower($role), 'admin'));

        $redirect = $isAdmin ? '/admin' : '/';

        return response()->json([
          'user' => $user,
          'roles' => $roles,
          'token' => $token,
          'redirect' => $redirect,
]);

    }


    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }
}
