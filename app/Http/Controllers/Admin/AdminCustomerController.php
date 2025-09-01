<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminCustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::with('user')->get();

        $customers->each(function ($customer) {
            $customer->user->profile_pic_url = $customer->user->profile_pic
                ? asset('storage/uploads/' . $customer->user->profile_pic)
                : null;
        });

        return response()->json($customers);
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $user = $customer->user;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'contact_no' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'language' => 'nullable|string|in:en,de',

        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $customer->update([
            'contact_no' => $request->contact_no,
            'address' => $request->address,
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'language' => $request->language ?? 'en',
        ]);

        return response()->json(['message' => 'Customer updated successfully']);
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $user = $customer->user;

        $customer->delete();
        $user->delete();

        return response()->json(['message' => 'Customer deleted successfully']);
    }
}

