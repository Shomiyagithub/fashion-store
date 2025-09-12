<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; 
class NotificationController extends Controller
{
    public function index()
    {
        return Auth::user()->notifications()->latest()->get();
    }

    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        return response()->json(['status' => 'success']);
    }

    public function unreadCount()
    {
        return response()->json(['unread_count' => Auth::user()->unreadNotifications()->count()]);
    }
}
