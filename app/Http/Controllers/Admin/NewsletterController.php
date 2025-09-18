<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NewsletterSubscriber;

class NewsletterController extends Controller
{
    public function index()
    {
        $subscribers = NewsletterSubscriber::orderBy('created_at', 'desc')->get();
          $subscribers->transform(function ($subscriber) {
            $subscriber->formatted_created_at = $subscriber->created_at->format('d M Y');
            return $subscriber;
        });

        return response()->json($subscribers);
    }

    public function subscribe(Request $request)
{
    $request->validate([
        'email' => 'required|email|unique:newsletter_subscribers,email',
    ]);

    $subscriber = NewsletterSubscriber::create([
        'email' => $request->email
    ]);

    return response()->json([
        'message' => 'Subscribed successfully!',
        'subscriber' => $subscriber
    ]);
}

    public function destroy($id)
    {
        $subscriber = NewsletterSubscriber::find($id);
        if (!$subscriber) {
            return response()->json(['message' => 'Subscriber not found'], 404);
        }

        $subscriber->delete();
        return response()->json(['message' => 'Subscriber removed']);
    }
}
